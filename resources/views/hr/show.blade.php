@extends('layouts.app')
@section('title', $employee->full_name . ' — Employee 360')
@section('page-title', $employee->full_name . ' (' . $employee->employee_code . ')')
@section('breadcrumbs', 'IOMS / HR / Employee Profile')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-3 text-sm">
        <h3 class="font-bold text-[#142B4A]">Employment Overview</h3>
        <div><span class="text-slate-500">Department:</span> <strong>{{ $employee->department->name }}</strong></div>
        <div><span class="text-slate-500">Position:</span> <strong>{{ $employee->position->title }}</strong></div>
        <div><span class="text-slate-500">Email:</span> {{ $employee->email }}</div>
        <div><span class="text-slate-500">Phone:</span> {{ $employee->phone }}</div>
        <div><span class="text-slate-500">Joining Date:</span> {{ $employee->joining_date->format('M d, Y') }}</div>
        <div><span class="text-slate-500">Basic Salary:</span> <strong class="text-[#2563EB]">{{ number_format($employee->basic_salary, 2) }} ETB</strong></div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="font-bold text-[#142B4A] mb-3">Recent Payslips</h3>
            @forelse($employee->salaryRecords as $sr)
                <div class="flex items-center justify-between py-2 border-b border-slate-100 text-sm">
                    <span>{{ $sr->payrollPeriod->name }}</span>
                    <div class="flex items-center gap-3">
                        <strong>Net: {{ number_format($sr->net_salary, 2) }} ETB</strong>
                        <a href="{{ route('payroll.payslip', $sr) }}" class="text-xs text-[#2563EB] font-semibold hover:underline">Payslip</a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No salary records yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6">
            <h3 class="font-bold text-[#142B4A] mb-3">Assigned Assets &amp; Loans</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <div class="font-semibold text-slate-600 mb-2">Assets ({{ $employee->assignedAssets->count() }})</div>
                    @foreach($employee->assignedAssets as $a)
                        <div class="p-2 rounded bg-slate-50 mb-1">{{ $a->asset_code }} — {{ $a->name }}</div>
                    @endforeach
                </div>
                <div>
                    <div class="font-semibold text-slate-600 mb-2">Loans ({{ $employee->loans->count() }})</div>
                    @foreach($employee->loans as $l)
                        <div class="p-2 rounded bg-slate-50 mb-1">{{ $l->loan_number }} — Bal: {{ number_format($l->outstanding_balance, 2) }} ETB</div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
