@extends('layouts.app')
@section('title', $quotation->quotation_number)
@section('page-title', 'Quotation ' . $quotation->quotation_number)

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <div class="flex justify-between items-start border-b pb-4">
        <div>
            <h2 class="text-xl font-bold text-[#142B4A]">Abyssinia Organizational Development Center</h2>
            <p class="text-xs text-slate-500">Official Quotation • Valid until {{ $quotation->expiry_date->format('M d, Y') }}</p>
        </div>
        <div class="text-right">
            <div class="font-mono font-bold text-lg text-[#142B4A]">{{ $quotation->quotation_number }}</div>
            <button onclick="window.print()" class="no-print mt-2 px-3 py-1 bg-[#142B4A] text-white text-xs rounded-lg">Print / Save PDF</button>
        </div>
    </div>
    <div class="py-4 text-sm">
        <div class="font-bold text-[#142B4A]">Prepared For: {{ $quotation->customer_name }}</div>
        <div class="text-xs text-slate-600">{{ $quotation->customer_organization }} • {{ $quotation->customer_email }}</div>
    </div>
    <table class="w-full text-sm border-y border-slate-200 my-4">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr><th class="py-2 px-3 text-left">Description</th><th class="py-2 px-3 text-right">Qty</th><th class="py-2 px-3 text-right">Unit Price</th><th class="py-2 px-3 text-right">Total</th></tr>
        </thead>
        <tbody class="divide-y">
            @foreach($quotation->items as $it)
                <tr><td class="py-2.5 px-3">{{ $it->description }}</td><td class="py-2.5 px-3 text-right">{{ $it->quantity }}</td><td class="py-2.5 px-3 text-right">{{ number_format($it->unit_price, 2) }}</td><td class="py-2.5 px-3 text-right font-semibold">{{ number_format($it->total, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>
    <div class="flex justify-end text-sm">
        <div class="w-64 space-y-1.5">
            <div class="flex justify-between"><span>Subtotal:</span><span>{{ number_format($quotation->subtotal, 2) }} ETB</span></div>
            <div class="flex justify-between"><span>VAT ({{ $quotation->tax_rate }}%):</span><span>{{ number_format($quotation->tax_amount, 2) }} ETB</span></div>
            <div class="flex justify-between font-bold text-base border-t pt-1.5"><span>Total Quote:</span><span>{{ number_format($quotation->total_amount, 2) }} ETB</span></div>
        </div>
    </div>
</div>
@endsection
