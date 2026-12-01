<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Facility;
use App\Models\Guest;
use App\Models\Lead;
use App\Models\Room;
use App\Models\TrainingProgram;
use App\Models\WebsiteContent;
use App\Services\ReservationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PublicController extends Controller
{
    public function home(): View
    {
        $contents = WebsiteContent::where('is_active', true)->get()->keyBy('key');
        $rooms = Room::with('building')->where('is_published', true)->take(6)->get();
        $facilities = Facility::where('status', 'available')->take(4)->get();
        $events = Event::whereIn('status', ['planned', 'active'])->orderBy('start_datetime')->take(3)->get();
        $trainings = TrainingProgram::whereIn('status', ['upcoming', 'active'])->orderBy('start_date')->take(3)->get();

        return view('public.home', compact('contents', 'rooms', 'facilities', 'events', 'trainings'));
    }

    public function rooms(Request $request): View
    {
        $checkIn = $request->input('check_in', now()->addDay()->toDateString());
        $checkOut = $request->input('check_out', now()->addDays(3)->toDateString());
        $type = $request->input('room_type');
        $guests = (int) $request->input('guests', 1);

        $rooms = Room::with(['building', 'floor'])
            ->where('is_published', true)
            ->when($type, fn ($q) => $q->where('room_type', $type))
            ->where('capacity', '>=', $guests)
            ->get()
            ->map(function (Room $room) use ($checkIn, $checkOut) {
                $room->is_available_for_dates = $room->isAvailableForDates($checkIn, $checkOut);

                return $room;
            });

        return view('public.rooms', compact('rooms', 'checkIn', 'checkOut', 'type', 'guests'));
    }

    public function bookRoom(Request $request, ReservationService $reservationService): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'check_in_date' => ['required', 'date', 'after_or_equal:today'],
            'check_out_date' => ['required', 'date', 'after:check_in_date'],
            'guests_count' => ['required', 'integer', 'min:1'],
            'full_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'organization' => ['nullable', 'string', 'max:255'],
            'special_requests' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $guest = auth()->user()?->guest;
            if (! $guest) {
                $guest = Guest::firstOrCreate(
                    ['email' => $data['email']],
                    [
                        'user_id' => auth()->id(),
                        'guest_code' => 'GST-'.strtoupper(Str::random(6)),
                        'full_name' => $data['full_name'],
                        'phone' => $data['phone'],
                        'organization' => $data['organization'] ?? null,
                    ]
                );
            }

            $reservation = $reservationService->createReservation([
                'guest_id' => $guest->id,
                'room_id' => $data['room_id'],
                'booking_type' => 'online',
                'check_in_date' => $data['check_in_date'],
                'check_out_date' => $data['check_out_date'],
                'guests_count' => $data['guests_count'],
                'status' => 'confirmed',
                'special_requests' => $data['special_requests'] ?? null,
            ], auth()->user());

            return redirect()->route('public.booking.confirmation', $reservation->booking_reference)
                ->with('success', "Reservation {$reservation->booking_reference} confirmed!");
        } catch (Throwable $e) {
            return back()->withInput()->withErrors(['booking' => $e->getMessage()]);
        }
    }

    public function bookingConfirmation(string $reference): View
    {
        $reservation = \App\Models\Reservation::with(['guest', 'room.building'])
            ->where('booking_reference', $reference)
            ->firstOrFail();

        return view('public.booking-confirmation', compact('reservation'));
    }

    public function submitInquiry(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'organization' => ['nullable', 'string', 'max:255'],
            'interest' => ['required', 'in:accommodation,training,meeting_room,event,general'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Lead::create([
            'reference_code' => 'LD-'.strtoupper(Str::random(6)),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'organization' => $data['organization'] ?? null,
            'source' => 'website',
            'interest' => $data['interest'],
            'status' => 'new',
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Thank you for your inquiry. Our team will contact you shortly.');
    }
}
