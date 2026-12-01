@extends('layouts.app')
@section('title', 'Global Search — IOMS')
@section('page-title', 'Global Search')
@section('breadcrumbs', 'IOMS / Search Results')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
    <form action="{{ route('search.global') }}" method="GET" class="flex gap-3">
        <input type="text" name="q" value="{{ $q }}" placeholder="Search across rooms, guests, reservations, employees, assets, invoices..."
               class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm">
        <button type="submit" class="px-5 py-2.5 bg-[#142B4A] text-white font-semibold rounded-xl text-sm">Search</button>
    </form>
</div>

@if($q !== '')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($results as $group => $items)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm">
                <h3 class="text-sm font-bold text-[#142B4A] uppercase tracking-wider mb-3">{{ $group }} ({{ $items->count() }})</h3>
                <ul class="space-y-2 text-sm">
                    @forelse($items as $item)
                        <li class="p-2 rounded-lg bg-slate-50 text-slate-700">
                            {{ $item->name ?? $item->full_name ?? $item->title ?? $item->booking_reference ?? $item->invoice_number ?? $item->employee_code }}
                        </li>
                    @empty
                        <li class="text-xs text-slate-400">No matches in {{ $group }}.</li>
                    @endforelse
                </ul>
            </div>
        @endforeach
    </div>
@endif
@endsection
