@extends('layouts.app')
@section('title', 'Leads Pipeline — IOMS')
@section('page-title', 'Leads & Inquiry Pipeline')
@section('breadcrumbs', 'IOMS / Growth / Leads')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 xl:grid-cols-6 gap-4">
    @foreach($statuses as $st)
        <div class="bg-white rounded-2xl border border-slate-200 p-3 min-h-[300px]">
            <div class="flex justify-between items-center pb-2 mb-3 border-b border-slate-100">
                <span class="text-xs font-bold uppercase text-[#142B4A]">{{ str_replace('_', ' ', $st) }}</span>
                <span class="px-2 py-0.5 rounded-full text-[11px] bg-slate-100 font-bold">{{ $leads->where('status', $st)->count() }}</span>
            </div>
            <div class="space-y-2.5">
                @foreach($leads->where('status', $st) as $ld)
                    <div class="p-3 rounded-xl bg-[#F5F7FA] border border-slate-200 text-xs space-y-1.5">
                        <div class="font-bold text-[#142B4A]">{{ $ld->name }}</div>
                        <div class="text-slate-500">{{ $ld->organization ?? $ld->email }}</div>
                        <div class="text-[11px] text-[#2563EB] uppercase font-semibold">{{ $ld->interest }}</div>
                        <form method="POST" action="{{ route('leads.status', $ld) }}">
                            @csrf
                            <select name="status" onchange="this.form.submit()" class="w-full text-[11px] px-2 py-1 rounded border border-slate-300 bg-white">
                                @foreach($statuses as $opt) <option value="{{ $opt }}" @selected($ld->status === $opt)>{{ ucfirst(str_replace('_', ' ', $opt)) }}</option> @endforeach
                            </select>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
@endsection
