<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Reservation;
use App\Models\Room;
use App\Services\AuditService;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = Reservation::with(['guest', 'room.building', 'checkedInByUser'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where('booking_reference', 'like', "%{$s}%")
                  ->orWhereHas('guest', fn ($gq) => $gq->where('full_name', 'like', "%{$s}%"));
            })
            ->latest()
            ->paginate(15);

        $rooms = Room::whereNotIn('status', ['maintenance', 'out_of_service'])->orderBy('room_number')->get();
        $guests = Guest::orderBy('full_name')->get();

        return view('reservations.index', compact('reservations', 'rooms', 'guests'));
    }

    public function store(Request $request, ReservationService $service): RedirectResponse
    {
        $data = $request->validate([
            'guest_id' => ['required', 'exists:guests,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'booking_type' => ['required', 'in:online,individual,group,walk_in,staff'],
            'check_in_date' => ['required', 'date'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'guests_count' => ['required', 'integer', 'min:1'],
            'special_requests' => ['nullable', 'string'],
        ]);

        try {
            $res = $service->createReservation($data, auth()->user());

            return back()->with('success', "Reservation {$res->booking_reference} created.");
        } catch (Throwable $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function qrLookup(Request $request): View|RedirectResponse
    {
        $token = trim((string) $request->input('token', ''));
        $reservation = null;

        if ($token !== '') {
            $reservation = Reservation::with(['guest', 'room.building'])
                ->where('qr_token', $token)
                ->orWhere('booking_reference', $token)
                ->first();

            if (! $reservation) {
                return back()->with('error', 'No reservation found for the scanned QR token or reference.');
            }
        }

        return view('reservations.qr-scanner', compact('reservation', 'token'));
    }

    public function checkIn(Reservation $reservation, ReservationService $service): RedirectResponse
    {
        try {
            $service->checkIn($reservation, auth()->user());

            return redirect()->route('reservations.index')->with('success', "Guest checked in for {$reservation->booking_reference}.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function checkOut(Reservation $reservation, ReservationService $service): RedirectResponse
    {
        try {
            $service->checkOut($reservation, auth()->user());

            return back()->with('success', "Guest checked out for {$reservation->booking_reference}. Room moved to Cleaning.");
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cancel(Reservation $reservation): RedirectResponse
    {
        if (in_array($reservation->status, ['checked_in', 'checked_out'], true)) {
            return back()->with('error', 'Cannot cancel a reservation that is already checked in or out.');
        }

        $reservation->update(['status' => 'cancelled']);
        if ($reservation->room->status === 'reserved') {
            $reservation->room->update(['status' => 'available']);
        }
        AuditService::log('reservation.cancelled', $reservation);

        return back()->with('success', "Reservation {$reservation->booking_reference} cancelled.");
    }

    public function guests(Request $request): View
    {
        $guests = Guest::withCount('reservations')
            ->when($request->filled('search'), fn ($q) => $q->where('full_name', 'like', "%{$request->search}%")->orWhere('email', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15);

        return view('reservations.guests', compact('guests'));
    }

    public function storeGuest(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'organization' => ['nullable', 'string', 'max:255'],
            'id_type' => ['nullable', 'string', 'max:40'],
            'id_number' => ['nullable', 'string', 'max:60'],
            'status' => ['required', 'in:active,vip,blacklisted'],
        ]);

        $data['guest_code'] = 'GST-'.strtoupper(Str::random(6));
        $guest = Guest::create($data);
        AuditService::log('guest.created', $guest, null, $guest->toArray());

        return back()->with('success', "Guest {$guest->full_name} registered.");
    }
}
