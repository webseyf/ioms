<?php

namespace App\Services;

use App\Models\CleaningTask;
use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class ReservationService
{
    public function createReservation(array $data, ?User $actor = null): Reservation
    {
        return DB::transaction(function () use ($data, $actor) {
            /** @var Room $room */
            $room = Room::lockForUpdate()->findOrFail($data['room_id']);

            $checkIn = Carbon::parse($data['check_in_date'])->toDateString();
            $checkOut = Carbon::parse($data['check_out_date'])->toDateString();

            if ($checkOut <= $checkIn) {
                throw new RuntimeException('Check-out date must be after check-in date.');
            }

            if ((int) ($data['guests_count'] ?? 1) > $room->capacity) {
                throw new RuntimeException("Room {$room->room_number} has a maximum capacity of {$room->capacity} guests.");
            }

            if (! $room->isAvailableForDates($checkIn, $checkOut)) {
                throw new RuntimeException("Room {$room->room_number} is not available for the selected dates ({$checkIn} to {$checkOut}).");
            }

            $nights = max(1, Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut)));
            $totalAmount = (float) $room->price_per_night * $nights;

            $status = $data['status'] ?? 'confirmed';

            $reservation = Reservation::create([
                'booking_reference' => 'RES-'.strtoupper(Str::random(8)),
                'qr_token' => hash('sha256', Str::uuid()->toString().'|'.microtime(true)),
                'guest_id' => $data['guest_id'],
                'room_id' => $room->id,
                'bed_id' => $data['bed_id'] ?? null,
                'booking_type' => $data['booking_type'] ?? 'online',
                'check_in_date' => $checkIn,
                'check_out_date' => $checkOut,
                'guests_count' => $data['guests_count'] ?? 1,
                'total_amount' => $totalAmount,
                'paid_amount' => $data['paid_amount'] ?? 0,
                'status' => $status,
                'special_requests' => $data['special_requests'] ?? null,
                'created_by' => $actor?->id,
                'approved_by' => $status === 'confirmed' ? $actor?->id : null,
            ]);

            if ($status === 'confirmed' && $room->status === 'available' && $checkIn <= now()->toDateString()) {
                $room->update(['status' => 'reserved']);
            }

            $guest = Guest::find($data['guest_id']);
            if ($guest?->user_id) {
                NotificationService::notify(
                    $guest->user_id,
                    'Reservation Created',
                    "Your reservation {$reservation->booking_reference} for Room {$room->room_number} ({$checkIn} to {$checkOut}) is {$status}.",
                    'success',
                    route('guest-portal.index')
                );
            }

            AuditService::log('reservation.created', $reservation, null, $reservation->toArray(), "Created reservation {$reservation->booking_reference}");

            return $reservation;
        });
    }

    public function checkIn(Reservation $reservation, User $staff): Reservation
    {
        return DB::transaction(function () use ($reservation, $staff) {
            $reservation = Reservation::lockForUpdate()->findOrFail($reservation->id);

            if ($reservation->status === 'checked_in') {
                throw new RuntimeException("Reservation {$reservation->booking_reference} is already checked in (duplicate scan prevented).");
            }

            if (! in_array($reservation->status, ['pending', 'confirmed'], true)) {
                throw new RuntimeException("Cannot check in reservation with status: {$reservation->status}.");
            }

            $room = Room::lockForUpdate()->findOrFail($reservation->room_id);
            if (in_array($room->status, ['maintenance', 'out_of_service'], true)) {
                throw new RuntimeException("Room {$room->room_number} is currently under {$room->status}.");
            }

            $old = $reservation->toArray();
            $reservation->update([
                'status' => 'checked_in',
                'checked_in_at' => now(),
                'checked_in_by' => $staff->id,
                'qr_scanned_at' => $reservation->qr_scanned_at ?? now(),
            ]);

            $room->update(['status' => 'occupied']);
            if ($reservation->bed) {
                $reservation->bed->update(['status' => 'occupied']);
            }

            if ($reservation->guest?->user_id) {
                NotificationService::notify(
                    $reservation->guest->user_id,
                    'Checked In',
                    "You have been checked in to Room {$room->room_number} ({$reservation->booking_reference}).",
                    'success'
                );
            }

            AuditService::log('reservation.checked_in', $reservation, $old, $reservation->toArray(), "Checked in {$reservation->booking_reference} by {$staff->name}");

            return $reservation;
        });
    }

    public function checkOut(Reservation $reservation, User $staff): Reservation
    {
        return DB::transaction(function () use ($reservation, $staff) {
            $reservation = Reservation::lockForUpdate()->findOrFail($reservation->id);

            if ($reservation->status !== 'checked_in') {
                throw new RuntimeException("Only checked-in reservations can be checked out (current status: {$reservation->status}).");
            }

            $old = $reservation->toArray();
            $reservation->update([
                'status' => 'checked_out',
                'checked_out_at' => now(),
                'checked_out_by' => $staff->id,
            ]);

            $room = Room::lockForUpdate()->findOrFail($reservation->room_id);
            $room->update(['status' => 'cleaning']);

            if ($reservation->bed) {
                $reservation->bed->update(['status' => 'available']);
            }

            CleaningTask::create([
                'room_id' => $room->id,
                'requested_by' => $staff->id,
                'priority' => 'high',
                'status' => 'pending',
                'notes' => "Post-checkout cleaning for {$reservation->booking_reference}",
            ]);

            AuditService::log('reservation.checked_out', $reservation, $old, $reservation->toArray(), "Checked out {$reservation->booking_reference}; cleaning task created");

            return $reservation;
        });
    }
}
