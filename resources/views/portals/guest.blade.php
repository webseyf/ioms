@extends('layouts.app')
@section('title', 'Guest Portal — IOMS')
@section('page-title', 'Guest Self-Service Portal')
@section('breadcrumbs', 'IOMS / Guest Portal')

@section('content')
<div class="flex justify-between items-center bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
    <div>
        <h2 class="font-bold text-[#142B4A]">Welcome, {{ $guest?->full_name ?? auth()->user()->name }}</h2>
        <p class="text-xs text-slate-500">View your bookings, QR check-in passes, and sandbox payment options.</p>
    </div>
    <a href="{{ route('public.rooms') }}" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ Book New Room</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    @forelse($reservations as $res)
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex justify-between items-start">
                <div>
                    <div class="font-mono font-bold text-[#142B4A]">{{ $res->booking_reference }}</div>
                    <div class="text-xs text-slate-500">Room {{ $res->room->room_number }} — {{ $res->room->name }}</div>
                </div>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] capitalize">{{ str_replace('_', ' ', $res->status) }}</span>
            </div>
            <div class="text-xs text-slate-600">
                {{ $res->check_in_date->format('M d, Y') }} &rarr; {{ $res->check_out_date->format('M d, Y') }} • Total: <strong>{{ number_format($res->total_amount, 2) }} ETB</strong> • Paid: <strong class="text-emerald-700">{{ number_format($res->paid_amount, 2) }} ETB</strong>
            </div>
            <div class="flex items-center gap-4 pt-2 border-t">
                <div id="guest-qr-{{ $res->id }}" class="p-2 border rounded-xl bg-white"></div>
                <div class="flex-1 space-y-2">
                    @php $due = max(0, (float)$res->total_amount - (float)$res->paid_amount); @endphp
                    @if($due > 0)
                        <form method="POST" action="{{ route('guest-portal.pay-demo', $res) }}" class="space-y-2">
                            @csrf
                            <select name="payment_method" class="w-full px-2.5 py-1.5 rounded-lg border border-slate-300 text-xs">
                                <option value="telebirr_demo">Telebirr (Sandbox Demo)</option>
                                <option value="chapa_demo">Chapa (Sandbox Demo)</option>
                                <option value="cbe_birr_demo">CBE Birr (Sandbox Demo)</option>
                            </select>
                            <button type="submit" class="w-full py-2 bg-emerald-600 text-white rounded-lg text-xs font-semibold">
                                Pay Balance ({{ number_format($due, 2) }} ETB) [Demo]
                            </button>
                        </form>
                    @else
                        <span class="inline-block px-3 py-1 bg-emerald-50 text-emerald-700 rounded-lg text-xs font-semibold">Fully Paid</span>
                    @endif
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl p-10 text-center text-sm text-slate-400">You have no reservations yet.</div>
    @endforelse
</div>
@endsection

@push('scripts')
<script>
@foreach($reservations as $res)
    new QRCode(document.getElementById("guest-qr-{{ $res->id }}"), { text: "{{ $res->qr_token }}", width: 96, height: 96 });
@endforeach
</script>
@endpush
