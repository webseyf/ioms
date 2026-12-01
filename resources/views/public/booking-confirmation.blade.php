@extends('layouts.public')
@section('title', 'Booking Confirmed — ' . $reservation->booking_reference)

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center">
        <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="check" class="w-6 h-6"></i>
        </div>
        <h1 class="text-2xl font-bold text-[#142B4A]">Reservation Confirmed</h1>
        <p class="text-sm text-slate-500 mt-1">Present this QR code at reception for instant check-in verification.</p>

        <div class="my-6 inline-block p-4 bg-white border-2 border-slate-200 rounded-2xl">
            <div id="booking-qr"></div>
        </div>

        <div class="bg-[#F5F7FA] rounded-xl p-5 text-left text-sm space-y-2">
            <div class="flex justify-between"><span class="text-slate-500">Booking Reference:</span><strong class="font-mono text-[#142B4A]">{{ $reservation->booking_reference }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Guest:</span><strong>{{ $reservation->guest->full_name }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Room:</span><strong>Room {{ $reservation->room->room_number }} — {{ $reservation->room->name }}</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Dates:</span><strong>{{ $reservation->check_in_date->format('M d, Y') }} &rarr; {{ $reservation->check_out_date->format('M d, Y') }} ({{ $reservation->nights() }} nights)</strong></div>
            <div class="flex justify-between"><span class="text-slate-500">Total Amount:</span><strong class="text-[#2563EB]">{{ number_format($reservation->total_amount, 2) }} ETB</strong></div>
        </div>

        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ route('public.rooms') }}" class="px-4 py-2 border border-slate-300 rounded-xl text-sm font-medium text-slate-700">Book Another Room</a>
            <a href="{{ route('login') }}" class="px-4 py-2 bg-[#142B4A] text-white rounded-xl text-sm font-semibold">Open Guest Portal</a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    new QRCode(document.getElementById("booking-qr"), {
        text: "{{ $reservation->qr_token }}",
        width: 180,
        height: 180,
        colorDark: "#142B4A",
        colorLight: "#ffffff"
    });
</script>
@endpush
