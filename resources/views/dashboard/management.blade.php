@extends('layouts.app')
@section('title', 'Management Dashboard — IOMS')
@section('page-title', 'Executive Management Dashboard')
@section('breadcrumbs', 'IOMS / Overview & Live Analytics')

@section('content')
<!-- KPI Grid -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Accommodation</span>
            <span class="p-2 rounded-lg bg-blue-50 text-[#2563EB]"><i data-lucide="bed-double" class="w-4 h-4"></i></span>
        </div>
        <div class="text-2xl font-bold text-[#142B4A] mt-2">{{ $roomStats['occupied'] }} / {{ $roomStats['total'] }} Rooms</div>
        <div class="text-xs text-slate-500 mt-1">Occupancy: <strong class="text-emerald-600">{{ $roomStats['occupancy_rate'] }}%</strong> • {{ $roomStats['available'] }} Available • {{ $roomStats['cleaning'] }} Cleaning</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">HR &amp; Workforce</span>
            <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600"><i data-lucide="users" class="w-4 h-4"></i></span>
        </div>
        <div class="text-2xl font-bold text-[#142B4A] mt-2">{{ $hrStats['total_employees'] }} Staff</div>
        <div class="text-xs text-slate-500 mt-1">{{ $hrStats['present_today'] }} Present Today • {{ $hrStats['on_leave'] }} On Leave • {{ $hrStats['pending_leaves'] }} Pending</div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Finance (ETB)</span>
            <span class="p-2 rounded-lg bg-amber-50 text-amber-600"><i data-lucide="wallet" class="w-4 h-4"></i></span>
        </div>
        <div class="text-2xl font-bold text-[#142B4A] mt-2">{{ number_format($financeStats['payments_total'], 0) }} ETB</div>
        <div class="text-xs text-slate-500 mt-1">Invoiced: {{ number_format($financeStats['invoices_total'], 0) }} • Outstanding: <strong class="text-rose-600">{{ number_format($financeStats['outstanding'], 0) }}</strong></div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold text-slate-500 uppercase">Training, Events &amp; Assets</span>
            <span class="p-2 rounded-lg bg-indigo-50 text-indigo-600"><i data-lucide="layers" class="w-4 h-4"></i></span>
        </div>
        <div class="text-2xl font-bold text-[#142B4A] mt-2">{{ $opsStats['active_trainings'] + $opsStats['upcoming_trainings'] }} Programs</div>
        <div class="text-xs text-slate-500 mt-1">{{ $opsStats['upcoming_events'] }} Events • {{ $opsStats['assigned_assets'] }}/{{ $opsStats['total_assets'] }} Assets Assigned • {{ $opsStats['open_leads'] }} Leads</div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-sm font-bold text-[#142B4A] mb-4">Room Status Distribution</h2>
        <div id="roomStatusChart" class="h-64"></div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <h2 class="text-sm font-bold text-[#142B4A] mb-4">Staff Distribution by Department</h2>
        <div id="deptChart" class="h-64"></div>
    </div>
</div>

<!-- Recent Operational Activity -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-[#142B4A]">Recent Reservations</h2>
            <a href="{{ route('reservations.index') }}" class="text-xs text-[#2563EB] font-semibold hover:underline">View All</a>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @foreach($recentReservations as $r)
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-[#142B4A]">{{ $r->guest?->full_name }} <span class="text-xs font-mono text-slate-400">({{ $r->booking_reference }})</span></div>
                        <div class="text-xs text-slate-500">Room {{ $r->room?->room_number }} • {{ $r->check_in_date->format('M d') }} - {{ $r->check_out_date->format('M d') }}</div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] capitalize">{{ str_replace('_', ' ', $r->status) }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-bold text-[#142B4A]">Recent Payments</h2>
            <a href="{{ route('finance.index') }}" class="text-xs text-[#2563EB] font-semibold hover:underline">Open Finance</a>
        </div>
        <div class="divide-y divide-slate-100 text-sm">
            @foreach($recentPayments as $p)
                <div class="py-2.5 flex items-center justify-between">
                    <div>
                        <div class="font-semibold text-[#142B4A]">{{ $p->payer_name }} <span class="text-xs font-mono text-slate-400">({{ $p->payment_reference }})</span></div>
                        <div class="text-xs text-slate-500">{{ str_replace('_', ' ', strtoupper($p->payment_method)) }} • {{ $p->created_at->format('M d, H:i') }}</div>
                    </div>
                    <div class="font-bold text-emerald-700">+{{ number_format($p->amount, 2) }} ETB</div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
new ApexCharts(document.querySelector("#roomStatusChart"), {
    chart: { type: 'donut', height: 260 },
    series: [{{ $roomStats['available'] }}, {{ $roomStats['reserved'] }}, {{ $roomStats['occupied'] }}, {{ $roomStats['cleaning'] }}, {{ $roomStats['maintenance'] }}],
    labels: ['Available', 'Reserved', 'Occupied', 'Cleaning', 'Maintenance'],
    colors: ['#10B981', '#F59E0B', '#2563EB', '#06B6D4', '#EF4444'],
    legend: { position: 'bottom' }
}).render();

new ApexCharts(document.querySelector("#deptChart"), {
    chart: { type: 'bar', height: 260, toolbar: { show: false } },
    series: [{ name: 'Employees', data: @json($deptBreakdown->pluck('employees_count')) }],
    xaxis: { categories: @json($deptBreakdown->pluck('code')) },
    colors: ['#142B4A'],
    plotOptions: { bar: { borderRadius: 6, columnWidth: '45%' } }
}).render();
</script>
@endpush
