@extends('layouts.app')
@section('title', 'Payroll & Loans — IOMS')
@section('page-title', 'Payroll, Configurable Rules & Employee Loans')
@section('breadcrumbs', 'IOMS / HR / Payroll & Loans')

@section('content')
<div x-data="{ tab: 'payroll', showPeriodModal: false, showLoanModal: false }" class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap justify-between gap-4 shadow-sm">
        <div class="flex gap-2">
            <button @click="tab = 'payroll'" :class="tab === 'payroll' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Salary Register</button>
            <button @click="tab = 'loans'" :class="tab === 'loans' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Employee Loans ({{ $loans->count() }})</button>
            <button @click="tab = 'rules'" :class="tab === 'rules' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Configurable Tax &amp; Rules</button>
        </div>
        <div class="flex gap-2">
            <button @click="showLoanModal = true" class="px-3.5 py-2 border border-slate-300 rounded-xl text-xs font-semibold">+ New Loan</button>
            <button @click="showPeriodModal = true" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ Run Payroll Period</button>
        </div>
    </div>

    <!-- Salary Register -->
    <div x-show="tab === 'payroll'" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        @if($selectedPeriod)
            <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap justify-between items-center gap-2">
                <div>
                    <div class="font-bold text-[#142B4A]">{{ $selectedPeriod->name }} ({{ $selectedPeriod->code }})</div>
                    <div class="text-xs text-slate-500">Gross: {{ number_format($selectedPeriod->total_gross, 2) }} ETB • Deductions: {{ number_format($selectedPeriod->total_deductions, 2) }} ETB • Net: <strong class="text-emerald-700">{{ number_format($selectedPeriod->total_net, 2) }} ETB</strong></div>
                </div>
                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 uppercase">{{ $selectedPeriod->status }}</span>
            </div>
        @endif
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Employee</th>
                        <th class="px-4 py-3">Basic</th>
                        <th class="px-4 py-3">Allowances</th>
                        <th class="px-4 py-3">Gross</th>
                        <th class="px-4 py-3">Income Tax</th>
                        <th class="px-4 py-3">Pension (7%)</th>
                        <th class="px-4 py-3">Loan</th>
                        <th class="px-4 py-3">Net Pay (ETB)</th>
                        <th class="px-4 py-3 text-right">Payslip</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($records as $rec)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-[#142B4A]">{{ $rec->employee->full_name }}</td>
                            <td class="px-4 py-3">{{ number_format($rec->basic_salary, 2) }}</td>
                            <td class="px-4 py-3">{{ number_format($rec->total_allowances, 2) }}</td>
                            <td class="px-4 py-3 font-semibold">{{ number_format($rec->gross_salary, 2) }}</td>
                            <td class="px-4 py-3 text-rose-600">{{ number_format($rec->income_tax, 2) }}</td>
                            <td class="px-4 py-3 text-rose-600">{{ number_format($rec->pension_employee, 2) }}</td>
                            <td class="px-4 py-3 text-amber-600">{{ number_format($rec->loan_deduction, 2) }}</td>
                            <td class="px-4 py-3 font-bold text-emerald-700">{{ number_format($rec->net_salary, 2) }}</td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('payroll.payslip', $rec) }}" class="text-xs font-semibold text-[#2563EB] hover:underline">View / Print</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Loans Tab -->
    <div x-show="tab === 'loans'" style="display:none" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Loan #</th>
                    <th class="px-4 py-3">Employee</th>
                    <th class="px-4 py-3">Principal</th>
                    <th class="px-4 py-3">Monthly EMI</th>
                    <th class="px-4 py-3">Paid</th>
                    <th class="px-4 py-3">Outstanding</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($loans as $ln)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $ln->loan_number }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $ln->employee->full_name }}</td>
                        <td class="px-4 py-3">{{ number_format($ln->amount, 2) }} ETB</td>
                        <td class="px-4 py-3 font-semibold">{{ number_format($ln->monthly_installment, 2) }} ETB</td>
                        <td class="px-4 py-3 text-emerald-700">{{ number_format($ln->amount_paid, 2) }}</td>
                        <td class="px-4 py-3 font-bold text-rose-600">{{ number_format($ln->outstanding_balance, 2) }}</td>
                        <td class="px-4 py-3 capitalize">{{ $ln->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Configurable Rules Tab -->
    <div x-show="tab === 'rules'" style="display:none" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <p class="text-xs text-slate-500 mb-4">Configurable Ethiopian payroll rules (subject to client verification). Tax brackets, pension rates, and allowances are stored in <code>payroll_rules</code> and never hardcoded in views.</p>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
            @foreach($rules as $rule)
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex justify-between">
                    <div>
                        <div class="font-bold text-[#142B4A]">{{ $rule->name }}</div>
                        <div class="text-slate-500 uppercase">{{ $rule->type }} • {{ $rule->calculation_type }}</div>
                    </div>
                    <div class="font-bold text-[#2563EB]">{{ $rule->value }}{{ $rule->calculation_type !== 'fixed' ? '%' : ' ETB' }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Run Payroll Modal -->
    <div x-show="showPeriodModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showPeriodModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Run New Payroll Period</h3>
            <form method="POST" action="{{ route('payroll.periods.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" value="{{ now()->format('F Y') }} Payroll" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <input type="date" name="start_date" value="{{ now()->startOfMonth()->toDateString() }}" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="date" name="end_date" value="{{ now()->endOfMonth()->toDateString() }}" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showPeriodModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Process Payroll</button>
                </div>
            </form>
        </div>
    </div>

    <!-- New Loan Modal -->
    <div x-show="showLoanModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showLoanModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Approve Employee Loan</h3>
            <form method="POST" action="{{ route('payroll.loans.store') }}" class="space-y-3">
                @csrf
                <select name="employee_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach($employees as $emp) <option value="{{ $emp->id }}">{{ $emp->full_name }}</option> @endforeach
                </select>
                <div class="grid grid-cols-3 gap-2">
                    <input type="number" name="amount" value="15000" required placeholder="Amount" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="interest_rate" value="5" step="0.1" required placeholder="Int %" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="tenure_months" value="12" required placeholder="Months" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <input type="text" name="purpose" placeholder="Loan Purpose" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showLoanModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#142B4A] text-white font-semibold rounded-xl text-sm">Approve Loan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
