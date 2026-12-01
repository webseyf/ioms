@extends('layouts.app')
@section('title', 'Assets & QR Tracking — IOMS')
@section('page-title', 'Asset & Resource Management')
@section('breadcrumbs', 'IOMS / Operations / Assets & QR')

@section('content')
<div x-data="{ showModal: false, qrAsset: null }" class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap justify-between gap-4 shadow-sm">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Asset name or code..." class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <button class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-semibold">Search</button>
        </form>
        <div class="flex gap-2">
            <a href="{{ route('assets.qr-scanner') }}" class="px-4 py-2 bg-[#142B4A] text-white rounded-xl text-xs font-semibold">QR Asset Scanner</a>
            <button @click="showModal = true" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ Register Asset</button>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Asset</th>
                    <th class="px-4 py-3">Location</th>
                    <th class="px-4 py-3">Assigned To</th>
                    <th class="px-4 py-3">Condition / Status</th>
                    <th class="px-4 py-3 text-right">QR Label</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($assets as $a)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $a->asset_code }}</td>
                        <td class="px-4 py-3 font-semibold text-[#142B4A]">{{ $a->name }}<div class="text-xs font-normal text-slate-500">{{ $a->category->name }}</div></td>
                        <td class="px-4 py-3 text-xs">{{ $a->current_location }}</td>
                        <td class="px-4 py-3 text-xs">{{ $a->assignedEmployee?->full_name ?? 'Unassigned' }}</td>
                        <td class="px-4 py-3 text-xs capitalize">{{ $a->condition }} • <span class="font-semibold text-[#2563EB]">{{ $a->status }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <button @click="qrAsset = {{ Js::from(['code' => $a->asset_code, 'name' => $a->name, 'token' => $a->qr_token]) }}; $nextTick(() => { document.getElementById('asset-qr-box').innerHTML = ''; new QRCode(document.getElementById('asset-qr-box'), { text: '{{ $a->qr_token }}', width: 150, height: 150 }); })"
                                    class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 rounded-lg text-xs font-semibold">Print QR</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-100">{{ $assets->links() }}</div>
    </div>

    <div x-show="showModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Register Organizational Asset</h3>
            <form method="POST" action="{{ route('assets.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" required placeholder="Asset Name" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <select name="asset_category_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach($categories as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
                </select>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="serial_number" placeholder="Serial No." class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="purchase_cost" value="25000" required placeholder="Cost ETB" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <select name="condition" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="new">New</option><option value="good">Good</option><option value="fair">Fair</option>
                    </select>
                    <input type="text" name="current_location" required placeholder="Location" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Register</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="qrAsset" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="qrAsset = null" class="bg-white rounded-2xl max-w-sm w-full p-6 text-center shadow-xl">
            <h3 class="font-bold text-[#142B4A]" x-text="qrAsset?.code"></h3>
            <p class="text-xs text-slate-500 mb-4" x-text="qrAsset?.name"></p>
            <div id="asset-qr-box" class="inline-block p-3 border border-slate-200 rounded-xl mb-4"></div>
            <div class="flex justify-center gap-2">
                <button onclick="window.print()" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">Print Label</button>
                <button @click="qrAsset = null" class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-semibold">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection
