@extends('layouts.app')
@section('title', 'Finance & Billing — IOMS')
@section('page-title', 'Quotations, Invoices & Payment Ledger')
@section('breadcrumbs', 'IOMS / Finance / Overview')

@section('content')
<div x-data="{ tab: 'invoices', showQuoteModal: false, showPayModal: false, payInvoiceId: '' }" class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-2xl border border-slate-200"><div class="text-xs text-slate-500">Total Invoiced</div><div class="text-xl font-bold text-[#142B4A]">{{ number_format($summary['total_invoiced'], 2) }} ETB</div></div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200"><div class="text-xs text-slate-500">Collected</div><div class="text-xl font-bold text-emerald-600">{{ number_format($summary['total_collected'], 2) }} ETB</div></div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200"><div class="text-xs text-slate-500">Outstanding</div><div class="text-xl font-bold text-rose-600">{{ number_format($summary['outstanding'], 2) }} ETB</div></div>
        <div class="bg-white p-4 rounded-2xl border border-slate-200"><div class="text-xs text-slate-500">Active Quotes</div><div class="text-xl font-bold text-[#2563EB]">{{ $summary['pending_quotes'] }}</div></div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap justify-between gap-4 shadow-sm">
        <div class="flex gap-2">
            <button @click="tab = 'invoices'" :class="tab === 'invoices' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Invoices</button>
            <button @click="tab = 'quotes'" :class="tab === 'quotes' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Quotations</button>
            <button @click="tab = 'payments'" :class="tab === 'payments' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Payments &amp; Ledger</button>
        </div>
        <div class="flex gap-2">
            <button @click="showQuoteModal = true" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ New Quotation</button>
        </div>
    </div>

    <!-- Invoices -->
    <div x-show="tab === 'invoices'" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Invoice #</th>
                        <th class="px-4 py-3">Customer</th>
                        <th class="px-4 py-3">Total (ETB)</th>
                        <th class="px-4 py-3">Paid</th>
                        <th class="px-4 py-3">Balance</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($invoices as $inv)
                        <tr>
                            <td class="px-4 py-3 font-mono font-semibold text-[#142B4A]">{{ $inv->invoice_number }}</td>
                            <td class="px-4 py-3">{{ $inv->customer_name }}</td>
                            <td class="px-4 py-3 font-semibold">{{ number_format($inv->total_amount, 2) }}</td>
                            <td class="px-4 py-3 text-emerald-700">{{ number_format($inv->paid_amount, 2) }}</td>
                            <td class="px-4 py-3 font-bold text-rose-600">{{ number_format($inv->outstanding_balance, 2) }}</td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] capitalize">{{ str_replace('_', ' ', $inv->status) }}</span></td>
                            <td class="px-4 py-3 text-right space-x-1">
                                <a href="{{ route('finance.invoices.print', $inv) }}" class="px-2.5 py-1 bg-slate-100 rounded-lg text-xs font-semibold">Print / PDF</a>
                                @if($inv->outstanding_balance > 0)
                                    <button @click="payInvoiceId = '{{ $inv->id }}'; showPayModal = true" class="px-2.5 py-1 bg-emerald-600 text-white rounded-lg text-xs font-semibold">Record Payment</button>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quotations -->
    <div x-show="tab === 'quotes'" style="display:none" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Quote #</th>
                    <th class="px-4 py-3">Customer</th>
                    <th class="px-4 py-3">Total (ETB)</th>
                    <th class="px-4 py-3">Expiry</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($quotations as $q)
                    <tr>
                        <td class="px-4 py-3 font-mono font-semibold text-[#142B4A]">{{ $q->quotation_number }}</td>
                        <td class="px-4 py-3">{{ $q->customer_name }}</td>
                        <td class="px-4 py-3 font-semibold">{{ number_format($q->total_amount, 2) }}</td>
                        <td class="px-4 py-3 text-xs">{{ $q->expiry_date->format('M d, Y') }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 capitalize">{{ $q->status }}</span></td>
                        <td class="px-4 py-3 text-right space-x-1">
                            <a href="{{ route('finance.quotations.print', $q) }}" class="px-2.5 py-1 bg-slate-100 rounded-lg text-xs font-semibold">Print</a>
                            @if($q->status === 'approved')
                                <form method="POST" action="{{ route('finance.quotations.convert', $q) }}" class="inline">
                                    @csrf
                                    <button class="px-2.5 py-1 bg-[#2563EB] text-white rounded-lg text-xs font-semibold">Convert to Invoice</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Payments & Ledger -->
    <div x-show="tab === 'payments'" style="display:none" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Reference</th>
                    <th class="px-4 py-3">Payer</th>
                    <th class="px-4 py-3">Method</th>
                    <th class="px-4 py-3">Amount (ETB)</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($payments as $p)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $p->payment_reference }}</td>
                        <td class="px-4 py-3">{{ $p->payer_name }}</td>
                        <td class="px-4 py-3 text-xs uppercase">{{ str_replace('_', ' ', $p->payment_method) }} @if($p->is_demo_gateway)<span class="px-1.5 py-0.5 rounded bg-amber-100 text-amber-800 text-[10px]">SANDBOX</span>@endif</td>
                        <td class="px-4 py-3 font-bold text-emerald-700">{{ number_format($p->amount, 2) }}</td>
                        <td class="px-4 py-3 capitalize">{{ $p->payment_status }}</td>
                        <td class="px-4 py-3 text-xs">{{ $p->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- New Quote Modal -->
    <div x-show="showQuoteModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showQuoteModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Create Quotation</h3>
            <form method="POST" action="{{ route('finance.quotations.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="customer_name" required placeholder="Customer Name" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="text" name="customer_organization" placeholder="Organization" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="email" name="customer_email" placeholder="Email" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="text" name="customer_phone" placeholder="Phone" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <input type="text" name="item_description" required placeholder="Service / Package Description" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="grid grid-cols-3 gap-2">
                    <input type="number" name="quantity" value="1" step="0.01" required placeholder="Qty" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="unit_price" value="10000" step="0.01" required placeholder="Unit Price" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="tax_rate" value="15" step="0.01" required placeholder="VAT %" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showQuoteModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Save Quotation</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Record Payment Modal -->
    <div x-show="showPayModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showPayModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-2">Record Invoice Payment</h3>
            <p class="text-xs text-amber-700 bg-amber-50 p-2 rounded-lg mb-3">Note: Ethiopian online gateways (Telebirr, Chapa, CBE Birr) operate in clearly labeled Sandbox Demonstration mode until live credentials are configured.</p>
            <form method="POST" action="{{ route('finance.payments.store') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="invoice_id" :value="payInvoiceId">
                <input type="number" name="amount" step="0.01" required placeholder="Amount (ETB)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <select name="payment_method" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <option value="cash">Cash</option>
                    <option value="bank_transfer">Bank Transfer</option>
                    <option value="telebirr_demo">Telebirr (Sandbox Demo)</option>
                    <option value="chapa_demo">Chapa (Sandbox Demo)</option>
                    <option value="cbe_birr_demo">CBE Birr (Sandbox Demo)</option>
                </select>
                <input type="text" name="notes" placeholder="Payment reference / notes" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showPayModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-emerald-600 text-white font-semibold rounded-xl text-sm">Record Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
