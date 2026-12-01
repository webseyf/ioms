@extends('layouts.app')
@section('title', 'Leave & Holidays — IOMS')
@section('page-title', 'Leave & Holiday Management')
@section('breadcrumbs', 'IOMS / HR / Leave & Holidays')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 font-bold text-sm text-[#142B4A]">Leave Applications</div>
        <div class="divide-y divide-slate-100">
            @foreach($leaves as $lv)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="font-bold text-sm text-[#142B4A]">{{ $lv->employee->full_name }} <span class="text-xs font-normal text-slate-500">({{ $lv->category->name }})</span></div>
                        <div class="text-xs text-slate-500">{{ $lv->start_date->format('M d') }} &rarr; {{ $lv->end_date->format('M d, Y') }} ({{ $lv->days_count }} days) • {{ $lv->reason }}</div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] capitalize">{{ $lv->status }}</span>
                        @if($lv->status === 'pending' && auth()->user()->hasPermission('leave.approve'))
                            <form method="POST" action="{{ route('leave.approve', $lv) }}">@csrf<button class="px-2.5 py-1 bg-emerald-600 text-white rounded-lg text-xs font-semibold">Approve</button></form>
                            <form method="POST" action="{{ route('leave.reject', $lv) }}">@csrf<button class="px-2.5 py-1 bg-rose-600 text-white rounded-lg text-xs font-semibold">Reject</button></form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        <div class="p-4 border-t border-slate-100">{{ $leaves->links() }}</div>
    </div>

    <div class="lg:col-span-4 space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
            <h3 class="font-bold text-sm text-[#142B4A] mb-3">Apply for Leave</h3>
            <form method="POST" action="{{ route('leave.store') }}" class="space-y-3">
                @csrf
                <select name="leave_category_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach($categories as $c) <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->days_per_year }}d/yr)</option> @endforeach
                </select>
                <div class="grid grid-cols-2 gap-2">
                    <input type="date" name="start_date" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="date" name="end_date" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <textarea name="reason" rows="2" required placeholder="Reason..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                <button type="submit" class="w-full py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-xs">Submit Leave Request</button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-2">
            <h3 class="font-bold text-sm text-[#142B4A]">Organizational &amp; National Holidays</h3>
            @foreach($holidays as $h)
                <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between text-xs">
                    <span class="font-semibold text-[#142B4A]">{{ $h->name }}</span>
                    <span class="text-slate-500">{{ $h->holiday_date->format('M d, Y') }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
