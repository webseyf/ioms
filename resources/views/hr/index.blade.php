@extends('layouts.app')
@section('title', 'Human Resources — IOMS')
@section('page-title', 'Human Resource Management')
@section('breadcrumbs', 'IOMS / HR / Employees & Performance')

@section('content')
<div x-data="{ showEmpModal: false, showRevModal: false }" class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
        <form method="GET" class="flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Name or EMP code..." class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <select name="department_id" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <option value="">All Departments</option>
                @foreach($departments as $d) <option value="{{ $d->id }}" @selected(request('department_id') == $d->id)>{{ $d->name }}</option> @endforeach
            </select>
            <button class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-semibold">Filter</button>
        </form>
        <div class="flex gap-2">
            <button @click="showRevModal = true" class="px-3.5 py-2 border border-slate-300 rounded-xl text-xs font-semibold">+ Performance Review</button>
            <button @click="showEmpModal = true" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ Add Employee</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Code</th>
                        <th class="px-4 py-3">Employee</th>
                        <th class="px-4 py-3">Department &amp; Position</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Basic Salary</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Profile</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($employees as $emp)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono text-xs">{{ $emp->employee_code }}</td>
                            <td class="px-4 py-3 font-semibold text-[#142B4A]">{{ $emp->full_name }}<div class="text-xs font-normal text-slate-500">{{ $emp->email }}</div></td>
                            <td class="px-4 py-3 text-xs">{{ $emp->department->name }}<br><span class="text-slate-500">{{ $emp->position->title }}</span></td>
                            <td class="px-4 py-3 text-xs capitalize">{{ str_replace('_', ' ', $emp->employment_type) }}</td>
                            <td class="px-4 py-3 font-semibold">{{ number_format($emp->basic_salary, 2) }} ETB</td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 capitalize">{{ $emp->employment_status }}</span></td>
                            <td class="px-4 py-3 text-right"><a href="{{ route('hr.employees.show', $emp) }}" class="text-xs font-semibold text-[#2563EB] hover:underline">View 360&deg;</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $employees->links() }}</div>
    </div>

    <!-- Add Employee Modal -->
    <div x-show="showEmpModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showEmpModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Add Employee</h3>
            <form method="POST" action="{{ route('hr.employees.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="first_name" required placeholder="First Name" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="text" name="last_name" required placeholder="Last Name" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="email" name="email" required placeholder="Email" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="text" name="phone" placeholder="Phone" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <select name="department_id" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        @foreach($departments as $d) <option value="{{ $d->id }}">{{ $d->name }}</option> @endforeach
                    </select>
                    <select name="position_id" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        @foreach($positions as $p) <option value="{{ $p->id }}">{{ $p->title }}</option> @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <select name="employment_type" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="full_time">Full Time</option>
                        <option value="part_time">Part Time</option>
                        <option value="contract">Contract</option>
                    </select>
                    <input type="date" name="joining_date" value="{{ now()->toDateString() }}" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="basic_salary" value="18000" required placeholder="Basic Salary" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showEmpModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Create Employee</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Performance Review Modal -->
    <div x-show="showRevModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showRevModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Record Performance Evaluation</h3>
            <form method="POST" action="{{ route('hr.reviews.store') }}" class="space-y-3">
                @csrf
                <select name="employee_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach($employees as $emp) <option value="{{ $emp->id }}">{{ $emp->full_name }}</option> @endforeach
                </select>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="review_period" value="Q4 2026" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="rating" step="0.1" min="1" max="5" value="4.5" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <textarea name="objectives" rows="2" required placeholder="Key Objectives..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                <textarea name="strengths" rows="2" placeholder="Strengths..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showRevModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#142B4A] text-white font-semibold rounded-xl text-sm">Submit Review</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
