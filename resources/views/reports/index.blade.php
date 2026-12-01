@extends('layouts.app')
@section('title', 'Reports & Exports — IOMS')
@section('page-title', 'Operational Reports & CSV Exports')
@section('breadcrumbs', 'IOMS / Growth / Reports')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap justify-between items-center gap-4 shadow-sm no-print">
    <form method="GET" class="flex flex-wrap gap-2 items-center">
        <input type="date" name="from" value="{{ $from }}" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
        <span class="text-xs text-slate-500">to</span>
        <input type="date" name="to" value="{{ $to }}" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
        <button class="px-4 py-2 bg-[#142B4A] text-white rounded-xl text-xs font-semibold">Apply Range</button>
    </form>
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('reports.export-csv', ['type' => 'reservations']) }}" class="px-3 py-2 bg-slate-100 rounded-xl text-xs font-semibold">CSV: Reservations</a>
        <a href="{{ route('reports.export-csv', ['type' => 'finance']) }}" class="px-3 py-2 bg-slate-100 rounded-xl text-xs font-semibold">CSV: Invoices</a>
        <a href="{{ route('reports.export-csv', ['type' => 'employees']) }}" class="px-3 py-2 bg-slate-100 rounded-xl text-xs font-semibold">CSV: Employees</a>
        <button onclick="window.print()" class="px-3 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">Print / PDF</button>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2 text-sm">
        <h3 class="font-bold text-[#142B4A]">Accommodation Summary</h3>
        <div class="flex justify-between"><span>Total Rooms:</span><strong>{{ $accommodation['total_rooms'] }}</strong></div>
        <div class="flex justify-between"><span>Occupied Now:</span><strong>{{ $accommodation['occupied'] }}</strong></div>
        <div class="flex justify-between"><span>Reservations in Period:</span><strong>{{ $accommodation['reservations_count'] }}</strong></div>
        <div class="flex justify-between"><span>Booking Revenue:</span><strong>{{ number_format($accommodation['reservations_revenue'], 2) }} ETB</strong></div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2 text-sm">
        <h3 class="font-bold text-[#142B4A]">Finance Summary</h3>
        <div class="flex justify-between"><span>Invoiced in Period:</span><strong>{{ number_format($finance['invoiced'], 2) }} ETB</strong></div>
        <div class="flex justify-between"><span>Total Collected:</span><strong class="text-emerald-700">{{ number_format($finance['collected'], 2) }} ETB</strong></div>
        <div class="flex justify-between"><span>Total Outstanding:</span><strong class="text-rose-600">{{ number_format($finance['outstanding'], 2) }} ETB</strong></div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2 text-sm">
        <h3 class="font-bold text-[#142B4A]">HR &amp; Payroll Summary</h3>
        <div class="flex justify-between"><span>Active Employees:</span><strong>{{ $hr['employees'] }}</strong></div>
        <div class="flex justify-between"><span>Attendance Logs in Period:</span><strong>{{ $hr['attendance_records'] }}</strong></div>
        <div class="flex justify-between"><span>Total Net Payroll Disbursed:</span><strong>{{ number_format($hr['payroll_net'], 2) }} ETB</strong></div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-2 text-sm">
        <h3 class="font-bold text-[#142B4A]">Training, Events &amp; Assets</h3>
        <div class="flex justify-between"><span>Training Programs:</span><strong>{{ $operations['trainings'] }}</strong></div>
        <div class="flex justify-between"><span>Events:</span><strong>{{ $operations['events'] }}</strong></div>
        <div class="flex justify-between"><span>Registered Assets:</span><strong>{{ $operations['assets'] }} ({{ number_format($operations['asset_value'], 2) }} ETB)</strong></div>
    </div>
</div>
@endsection
