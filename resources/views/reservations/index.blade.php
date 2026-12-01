@extends('layouts.app')
@section('title', 'Reservations & Check-In — IOMS')
@section('page-title', 'Reservations & QR Check-In')
@section('breadcrumbs', 'IOMS / Accommodation / Reservations')

@section('content')
<div x-data="{ showModal: false, qrModal: null }" class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Reference or guest name..." class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <select name="status" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">All Statuses</option>
                @foreach(['pending','confirmed','checked_in','checked_out','cancelled'] as $st)
                    <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst(str_replace('_', ' ', $st)) }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 rounded-xl text-xs font-semibold text-slate-700">Filter</button>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('reservations.qr-scanner') }}" class="px-4 py-2 bg-[#142B4A] text-white rounded-xl text-xs font-semibold flex items-center gap-1.5">
                <i data-lucide="qr-code" class="w-4 h-4"></i> QR Check-In Scanner
            </a>
            <button @click="showModal = true" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ New Reservation</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Reference</th>
                        <th class="px-4 py-3">Guest</th>
                        <th class="px-4 py-3">Room</th>
                        <th class="px-4 py-3">Dates</th>
                        <th class="px-4 py-3">Total (ETB)</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($reservations as $r)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono font-semibold text-[#142B4A]">{{ $r->booking_reference }}</td>
                            <td class="px-4 py-3">{{ $r->guest?->full_name }}</td>
                            <td class="px-4 py-3">Room {{ $r->room?->room_number }}</td>
                            <td class="px-4 py-3 text-xs">{{ $r->check_in_date->format('M d') }} &rarr; {{ $r->check_out_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3 font-semibold">{{ number_format($r->total_amount, 2) }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] capitalize">{{ str_replace('_', ' ', $r->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-right space-x-1">
                                <button @click="qrModal = {{ Js::from(['ref' => $r->booking_reference, 'token' => $r->qr_token, 'guest' => $r->guest?->full_name]) }}; $nextTick(() => { document.getElementById('modal-qr-box').innerHTML = ''; new QRCode(document.getElementById('modal-qr-box'), { text: '{{ $r->qr_token }}', width: 160, height: 160 }); })"
                                        class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 rounded-lg text-xs font-medium">QR</button>
                                @if(in_array($r->status, ['pending', 'confirmed']))
                                    <form method="POST" action="{{ route('reservations.check-in', $r) }}" class="inline">
                                        @csrf
                                        <button class="px-2.5 py-1 bg-emerald-600 text-white rounded-lg text-xs font-semibold">Check In</button>
                                    </form>
                                @elseif($r->status === 'checked_in')
                                    <form method="POST" action="{{ route('reservations.check-out', $r) }}" class="inline">
                                        @csrf
                                        <button class="px-2.5 py-1 bg-amber-600 text-white rounded-lg text-xs font-semibold">Check Out</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $reservations->links() }}</div>
    </div>

    <!-- New Reservation Modal -->
    <div x-show="showModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Create Staff / Walk-In Reservation</h3>
            <form method="POST" action="{{ route('reservations.store') }}" class="space-y-3">
                @csrf
                <select name="guest_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach($guests as $g) <option value="{{ $g->id }}">{{ $g->full_name }} ({{ $g->guest_code }})</option> @endforeach
                </select>
                <select name="room_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach($rooms as $rm) <option value="{{ $rm->id }}">Room {{ $rm->room_number }} — {{ $rm->name }} ({{ number_format($rm->price_per_night) }} ETB)</option> @endforeach
                </select>
                <div class="grid grid-cols-2 gap-3">
                    <input type="date" name="check_in_date" value="{{ now()->toDateString() }}" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="date" name="check_out_date" value="{{ now()->addDays(2)->toDateString() }}" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <select name="booking_type" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="staff">Staff Reservation</option>
                        <option value="walk_in">Walk-in</option>
                        <option value="group">Group Booking</option>
                        <option value="individual">Individual</option>
                    </select>
                    <input type="number" name="guests_count" value="1" min="1" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <textarea name="special_requests" rows="2" placeholder="Notes..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Create Reservation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- QR Modal -->
    <div x-show="qrModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="qrModal = null" class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl">
            <h3 class="font-bold text-[#142B4A]" x-text="qrModal?.ref"></h3>
            <p class="text-xs text-slate-500 mb-4" x-text="qrModal?.guest"></p>
            <div id="modal-qr-box" class="inline-block p-3 border border-slate-200 rounded-xl mb-4"></div>
            <div class="text-[11px] font-mono text-slate-400 break-all mb-4" x-text="qrModal?.token"></div>
            <button @click="qrModal = null" class="px-4 py-2 bg-[#142B4A] text-white rounded-xl text-xs font-semibold">Close</button>
        </div>
    </div>
</div>
@endsection
