@extends('layouts.app')
@section('title', 'Payslip — ' . $record->employee->full_name)
@section('page-title', 'Employee Payslip')
@section('breadcrumbs', 'IOMS / Payroll / Payslip')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-sm">
    <div class="flex justify-between items-start border-b border-slate-200 pb-4">
        <div>
            <h2 class="text-xl font-bold text-[#142B4A]">Abyssinia Organizational Development Center</h2>
            <p class="text-xs text-slate-500">Official Salary Statement • {{ $record->payrollPeriod->name }}</p>
        </div>
        <button onclick="window.print()" class="no-print px-3.5 py-1.5 bg-[#142B4A] text-white text-xs font-semibold rounded-lg">Print / Save PDF</button>
    </div>

    <div class="grid grid-cols-2 gap-4 py-4 text-sm border-b border-slate-200">
        <div><span class="text-slate-500">Employee:</span> <strong>{{ $record->employee->full_name }}</strong></div>
        <div><span class="text-slate-500">Employee ID:</span> <strong>{{ $record->employee->employee_code }}</strong></div>
        <div><span class="text-slate-500">Department:</span> {{ $record->employee->department->name }}</div>
        <div><span class="text-slate-500">Position:</span> {{ $record->employee->position->title }}</div>
    </div>

    <div class="grid grid-cols-2 gap-6 py-5 text-sm">
        <div class="space-y-2">
            <h4 class="font-bold text-[#142B4A] uppercase text-xs">Earnings</h4>
            <div class="flex justify-between"><span>Basic Salary</span><span>{{ number_format($record->basic_salary, 2) }} ETB</span></div>
            <div class="flex justify-between"><span>Total Allowances</span><span>{{ number_format($record->total_allowances, 2) }} ETB</span></div>
            <div class="flex justify-between font-bold border-t pt-2"><span>Gross Salary</span><span>{{ number_format($record->gross_salary, 2) }} ETB</span></div>
        </div>
        <div class="space-y-2">
            <h4 class="font-bold text-[#142B4A] uppercase text-xs">Deductions</h4>
            <div class="flex justify-between"><span>Income Tax</span><span>{{ number_format($record->income_tax, 2) }} ETB</span></div>
            <div class="flex justify-between"><span>Employee Pension (7%)</span><span>{{ number_format($record->pension_employee, 2) }} ETB</span></div>
            <div class="flex justify-between"><span>Loan Repayment</span><span>{{ number_format($record->loan_deduction, 2) }} ETB</span></div>
            <div class="flex justify-between font-bold border-t pt-2 text-emerald-700"><span>Net Pay</span><span>{{ number_format($record->net_salary, 2) }} ETB</span></div>
        </div>
    </div>
</div>
@endsection
