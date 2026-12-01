<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\FacilityBooking;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(): View
    {
        $facilities = Facility::withCount('bookings')->get();
        $bookings = FacilityBooking::with('facility')->orderBy('start_datetime')->get();

        return view('facilities.index', compact('facilities', 'bookings'));
    }

    public function storeBooking(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'facility_id' => ['required', 'exists:facilities,id'],
            'title' => ['required', 'string', 'max:255'],
            'purpose' => ['nullable', 'string'],
            'organizer_name' => ['required', 'string', 'max:255'],
            'start_datetime' => ['required', 'date'],
            'end_datetime' => ['required', 'date', 'after:start_datetime'],
            'participants_count' => ['required', 'integer', 'min:1'],
            'setup_type' => ['nullable', 'string', 'max:60'],
            'agenda' => ['nullable', 'string'],
        ]);

        $facility = Facility::findOrFail($data['facility_id']);

        if ($data['participants_count'] > $facility->capacity) {
            return back()->withInput()->with('error', "Participants ({$data['participants_count']}) exceed {$facility->name} capacity ({$facility->capacity}).");
        }

        if ($facility->hasConflict($data['start_datetime'], $data['end_datetime'])) {
            return back()->withInput()->with('error', "Schedule conflict detected: {$facility->name} is already booked during that time window.");
        }

        $booking = FacilityBooking::create([
            ...$data,
            'booking_reference' => 'FB-'.strtoupper(Str::random(6)),
            'organizer_user_id' => auth()->id(),
            'status' => 'approved',
            'approved_by' => auth()->id(),
        ]);

        AuditService::log('facility_booking.created', $booking);

        return back()->with('success', "Facility booking {$booking->booking_reference} confirmed.");
    }
}
