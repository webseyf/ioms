@extends('layouts.app')
@section('title', $invoice->invoice_number)
@section('page-title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <div class="flex justify-between items-start border-b pb-4">
        <div>
            <h2 class="text-xl font-bold text-[#142B4A]">Abyssinia Organizational Development Center</h2>
            <p class="text-xs text-slate-500">Addis Ababa, Ethiopia • Tax Invoice</p>
        </div>
        <div class="text-right">
            <div class="font-mono font-bold text-lg text-[#142B4A]">{{ $invoice->invoice_number }}</div>
            <div class="text-xs text-slate-500">Issued: {{ $invoice->issue_date->format('M d, Y') }}</div>
            <button onclick="window.print()" class="no-print mt-2 px-3 py-1 bg-[#142B4A] text-white text-xs rounded-lg">Print / Save PDF</button>
        </div>
    </div>

    <div class="py-4 text-sm">
        <div class="text-xs text-slate-500 uppercase">Bill To:</div>
        <div class="font-bold text-[#142B4A]">{{ $invoice->customer_name }}</div>
        <div class="text-xs text-slate-600">{{ $invoice->customer_organization }} • {{ $invoice->customer_email }}</div>
    </div>

    <table class="w-full text-sm border-y border-slate-200 my-4">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr><th class="py-2 px-3 text-left">Description</th><th class="py-2 px-3 text-right">Qty</th><th class="py-2 px-3 text-right">Unit Price</th><th class="py-2 px-3 text-right">Total</th></tr>
        </thead>
        <tbody class="divide-y">
            @foreach($invoice->items as $it)
                <tr><td class="py-2.5 px-3">{{ $it->description }}</td><td class="py-2.5 px-3 text-right">{{ $it->quantity }}</td><td class="py-2.5 px-3 text-right">{{ number_format($it->unit_price, 2) }}</td><td class="py-2.5 px-3 text-right font-semibold">{{ number_format($it->total, 2) }}</td></tr>
            @endforeach
        </tbody>
    </table>

    <div class="flex justify-end text-sm">
        <div class="w-64 space-y-1.5">
            <div class="flex justify-between"><span>Subtotal:</span><span>{{ number_format($invoice->subtotal, 2) }} ETB</span></div>
            <div class="flex justify-between"><span>VAT ({{ $invoice->tax_rate }}%):</span><span>{{ number_format($invoice->tax_amount, 2) }} ETB</span></div>
            <div class="flex justify-between font-bold text-base border-t pt-1.5"><span>Total:</span><span>{{ number_format($invoice->total_amount, 2) }} ETB</span></div>
            <div class="flex justify-between text-emerald-700"><span>Paid:</span><span>{{ number_format($invoice->paid_amount, 2) }} ETB</span></div>
            <div class="flex justify-between font-bold text-rose-600"><span>Balance Due:</span><span>{{ number_format($invoice->outstanding_balance, 2) }} ETB</span></div>
        </div>
    </div>
</div>
@endsection
