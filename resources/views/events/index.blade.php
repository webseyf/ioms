@extends('layouts.app')
@section('title', 'Events Management — IOMS')
@section('page-title', 'Event Management Portal')
@section('breadcrumbs', 'IOMS / Operations / Events')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-4">
        @foreach($events as $ev)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-mono text-slate-400">{{ $ev->code }} • {{ $ev->category ?? 'Event' }}</span>
                        <h3 class="text-lg font-bold text-[#142B4A]">{{ $ev->title }}</h3>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] capitalize">{{ $ev->status }}</span>
                </div>
                <p class="text-xs text-slate-600 mt-2">{{ $ev->description }}</p>
                <div class="mt-3 text-xs text-slate-500">
                    Venue: <strong>{{ $ev->venue_name ?? $ev->facility?->name }}</strong> • {{ $ev->start_datetime->format('M d, Y H:i') }} &rarr; {{ $ev->end_datetime->format('M d, H:i') }} • Expected: {{ $ev->expected_participants }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
        <h3 class="font-bold text-sm text-[#142B4A] mb-3">Create Event</h3>
        <form method="POST" action="{{ route('events.store') }}" class="space-y-3">
            @csrf
            <input type="text" name="title" required placeholder="Event Title" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <input type="text" name="category" placeholder="Category (Conference, Workshop)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <input type="text" name="organizer_name" value="Abyssinia ODC" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <select name="facility_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">Select Facility...</option>
                @foreach($facilities as $f) <option value="{{ $f->id }}">{{ $f->name }}</option> @endforeach
            </select>
            <input type="datetime-local" name="start_datetime" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <input type="datetime-local" name="end_datetime" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <input type="number" name="expected_participants" value="40" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <textarea name="description" rows="2" placeholder="Description..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
            <button type="submit" class="w-full py-2.5 bg-[#142B4A] text-white font-semibold rounded-xl text-xs">Create Event</button>
        </form>
    </div>
</div>
@endsection
