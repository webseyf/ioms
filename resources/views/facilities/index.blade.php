@extends('layouts.app')
@section('title', 'Meeting & Training Rooms — IOMS')
@section('page-title', 'Meeting & Training Room Management')
@section('breadcrumbs', 'IOMS / Operations / Facilities')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 space-y-6">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            @foreach($facilities as $fac)
                <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
                    <span class="text-[11px] font-semibold uppercase text-[#2563EB]">{{ str_replace('_', ' ', $fac->type) }}</span>
                    <h3 class="font-bold text-[#142B4A] mt-0.5">{{ $fac->name }}</h3>
                    <div class="text-xs text-slate-500 mt-1">Cap: {{ $fac->capacity }} • {{ number_format($fac->hourly_rate) }} ETB/hr</div>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-slate-100 font-bold text-sm text-[#142B4A]">Facility &amp; Meeting Bookings (Conflict-Protected)</div>
            <div class="divide-y divide-slate-100">
                @foreach($bookings as $bk)
                    <div class="p-4 flex justify-between items-center text-sm">
                        <div>
                            <div class="font-bold text-[#142B4A]">{{ $bk->title }} <span class="text-xs font-mono text-slate-400">({{ $bk->booking_reference }})</span></div>
                            <div class="text-xs text-slate-500">{{ $bk->facility->name }} • {{ $bk->start_datetime->format('M d, H:i') }} - {{ $bk->end_datetime->format('H:i') }} • Organizer: {{ $bk->organizer_name }}</div>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 capitalize">{{ $bk->status }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
        <h3 class="font-bold text-sm text-[#142B4A] mb-3">Book Meeting / Training Room</h3>
        <form method="POST" action="{{ route('facilities.bookings.store') }}" class="space-y-3">
            @csrf
            <select name="facility_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                @foreach($facilities as $fac) <option value="{{ $fac->id }}">{{ $fac->name }} (Cap: {{ $fac->capacity }})</option> @endforeach
            </select>
            <input type="text" name="title" required placeholder="Meeting / Session Title" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <input type="text" name="organizer_name" value="{{ auth()->user()->name }}" required placeholder="Organizer" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <div><label class="text-xs text-slate-500">Start</label><input type="datetime-local" name="start_datetime" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></div>
            <div><label class="text-xs text-slate-500">End</label><input type="datetime-local" name="end_datetime" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></div>
            <input type="number" name="participants_count" value="10" min="1" required placeholder="Participants" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <textarea name="agenda" rows="2" placeholder="Meeting agenda..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
            <button type="submit" class="w-full py-2.5 bg-[#2563EB] text-white font-semibold rounded-xl text-xs">Book Facility</button>
        </form>
    </div>
</div>
@endsection
