@extends('layouts.app')
@section('title', 'QR Guest Check-In Scanner — IOMS')
@section('page-title', 'QR Guest Check-In Scanner')
@section('breadcrumbs', 'IOMS / Reservations / QR Check-In')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-[#142B4A]">Scan Guest QR or Enter Reference</h2>
        <div id="qr-reader" class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50"></div>
        <button type="button" onclick="startCameraScanner()" class="w-full py-2.5 bg-[#142B4A] text-white font-semibold rounded-xl text-xs">
            Start Camera QR Scanner
        </button>

        <form method="GET" action="{{ route('reservations.qr-scanner') }}" class="pt-3 border-t border-slate-100 space-y-2">
            <label class="block text-xs font-semibold text-slate-600">Manual QR Token / Booking Reference</label>
            <div class="flex gap-2">
                <input id="qr-token-input" type="text" name="token" value="{{ $token }}" placeholder="RES-2026-102 or QR token..."
                       class="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <button type="submit" class="px-4 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-xs">Verify</button>
            </div>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-base font-bold text-[#142B4A] mb-4">Reservation Verification</h2>
        @if($reservation)
            <div class="space-y-4">
                <div class="p-4 rounded-xl bg-[#F5F7FA] border border-slate-200 grid grid-cols-2 gap-3 text-sm">
                    <div><span class="text-xs text-slate-500 block">Reference</span><strong class="font-mono">{{ $reservation->booking_reference }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Status</span><strong class="capitalize text-[#2563EB]">{{ str_replace('_', ' ', $reservation->status) }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Guest Name</span><strong>{{ $reservation->guest->full_name }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">ID / Phone</span><strong>{{ $reservation->guest->id_number ?? 'N/A' }} • {{ $reservation->guest->phone }}</strong></div>
                    <div><span class="text-xs text-slate-500 block">Room</span><strong>Room {{ $reservation->room->room_number }} ({{ $reservation->room->name }})</strong></div>
                    <div><span class="text-xs text-slate-500 block">Stay Dates</span><strong>{{ $reservation->check_in_date->format('M d') }} &rarr; {{ $reservation->check_out_date->format('M d, Y') }}</strong></div>
                </div>

                @if(in_array($reservation->status, ['pending', 'confirmed']))
                    <form method="POST" action="{{ route('reservations.check-in', $reservation) }}">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm">
                            Confirm Identity &amp; Complete Check-In
                        </button>
                    </form>
                @else
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-medium">
                        Duplicate-scan / status guard: Reservation is currently <strong>{{ $reservation->status }}</strong>.
                    </div>
                @endif
            </div>
        @else
            <div class="py-16 text-center text-sm text-slate-400">
                Scan a guest's QR code or enter a booking reference (e.g. <code class="bg-slate-100 px-1.5 py-0.5 rounded">RES-2026-102</code>) to verify details.
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function startCameraScanner() {
    const html5QrCode = new Html5Qrcode("qr-reader");
    html5QrCode.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 220 },
        (decodedText) => {
            html5QrCode.stop();
            document.getElementById('qr-token-input').value = decodedText;
            window.location.href = "{{ route('reservations.qr-scanner') }}?token=" + encodeURIComponent(decodedText);
        }
    ).catch(err => alert("Camera unavailable: " + err));
}
</script>
@endpush
