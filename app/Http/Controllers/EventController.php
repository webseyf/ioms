<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Facility;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with(['facility', 'participants'])->orderBy('start_datetime')->get();
        $facilities = Facility::all();

        return view('events.index', compact('events', 'facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:80'],
            'organizer_name' => ['required', 'string', 'max:255'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'venue_name' => ['nullable', 'string', 'max:255'],
            'start_datetime' => ['required', 'date'],
            'end_datetime' => ['required', 'date', 'after:start_datetime'],
            'expected_participants' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
        ]);

        $event = Event::create([
            ...$data,
            'code' => 'EVT-'.date('Y').'-'.strtoupper(Str::random(4)),
            'organizer_id' => auth()->id(),
            'status' => 'planned',
        ]);

        AuditService::log('event.created', $event);

        return back()->with('success', "Event {$event->title} created.");
    }
}
