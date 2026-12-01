@extends('layouts.app')
@section('title', 'Employee Self-Service Portal — IOMS')
@section('page-title', 'Employee Workspace')
@section('breadcrumbs', 'IOMS / Employee Portal')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm text-sm space-y-2">
            <div class="font-bold text-lg text-[#142B4A]">{{ $employee->full_name }}</div>
            <div class="text-xs text-slate-500">{{ $employee->employee_code }} • {{ $employee->position->title }} ({{ $employee->department->name }})</div>
            <div class="pt-3 border-t space-y-2">
                <form method="POST" action="{{ route('attendance.clock-in') }}" id="emp-ci">
                    @csrf <input type="hidden" name="latitude" id="emp-ci-lat"><input type="hidden" name="longitude" id="emp-ci-lng">
                    <button type="button" onclick="empGps('emp-ci', 'emp-ci-lat', 'emp-ci-lng')" @disabled($todayAttendance && $todayAttendance->clock_in)
                            class="w-full py-2.5 bg-emerald-600 disabled:bg-slate-200 disabled:text-slate-500 text-white rounded-xl text-xs font-semibold">
                        {{ ($todayAttendance && $todayAttendance->clock_in) ? 'Clocked In: '.$todayAttendance->clock_in->format('H:i') : 'Clock In (GPS)' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('attendance.clock-out') }}" id="emp-co">
                    @csrf <input type="hidden" name="latitude" id="emp-co-lat"><input type="hidden" name="longitude" id="emp-co-lng">
                    <button type="button" onclick="empGps('emp-co', 'emp-co-lat', 'emp-co-lng')" @disabled(!$todayAttendance || !$todayAttendance->clock_in || $todayAttendance->clock_out)
                            class="w-full py-2.5 bg-[#142B4A] disabled:bg-slate-200 disabled:text-slate-500 text-white rounded-xl text-xs font-semibold">
                        {{ ($todayAttendance && $todayAttendance->clock_out) ? 'Clocked Out: '.$todayAttendance->clock_out->format('H:i') : 'Clock Out (GPS)' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-sm text-[#142B4A] mb-3">Apply for Leave</h3>
            <form method="POST" action="{{ route('leave.store') }}" class="space-y-2.5">
                @csrf
                <select name="leave_category_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    @foreach($leaveCategories as $lc) <option value="{{ $lc->id }}">{{ $lc->name }}</option> @endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" name="start_date" required class="px-2 py-2 rounded-xl border border-slate-300 text-xs">
                    <input type="date" name="end_date" required class="px-2 py-2 rounded-xl border border-slate-300 text-xs">
                </div>
                <textarea name="reason" rows="2" required placeholder="Reason..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"></textarea>
                <button type="submit" class="w-full py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">Submit Leave</button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-8 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-sm text-[#142B4A] mb-3">My Payslips</h3>
            @forelse($employee->salaryRecords as $sr)
                <div class="flex justify-between items-center py-2.5 border-b border-slate-100 text-sm">
                    <span>{{ $sr->payrollPeriod->name }}</span>
                    <div class="flex items-center gap-3">
                        <strong class="text-emerald-700">{{ number_format($sr->net_salary, 2) }} ETB</strong>
                        <a href="{{ route('payroll.payslip', $sr) }}" class="text-xs font-semibold text-[#2563EB] hover:underline">Download Payslip</a>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-400">No payslips generated yet.</p>
            @endforelse
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
            <h3 class="font-bold text-sm text-[#142B4A] mb-3">My Leave Requests &amp; Loans</h3>
            @foreach($leaves as $lv)
                <div class="flex justify-between py-2 border-b border-slate-100 text-xs">
                    <span>{{ $lv->category->name }} ({{ $lv->start_date->format('M d') }} - {{ $lv->end_date->format('M d') }})</span>
                    <span class="font-semibold capitalize text-[#2563EB]">{{ $lv->status }}</span>
                </div>
            @endforeach
            @foreach($employee->loans as $ln)
                <div class="mt-3 p-3 rounded-xl bg-slate-50 text-xs flex justify-between">
                    <span>Loan <strong>{{ $ln->loan_number }}</strong> (EMI: {{ number_format($ln->monthly_installment, 2) }} ETB)</span>
                    <span class="font-bold text-rose-600">Bal: {{ number_format($ln->outstanding_balance, 2) }} ETB</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function empGps(formId, latId, lngId) {
    if (!navigator.geolocation) { document.getElementById(formId).submit(); return; }
    navigator.geolocation.getCurrentPosition(
        p => { document.getElementById(latId).value = p.coords.latitude; document.getElementById(lngId).value = p.coords.longitude; document.getElementById(formId).submit(); },
        () => { document.getElementById(formId).submit(); },
        { timeout: 5000 }
    );
}
</script>
@endpush
