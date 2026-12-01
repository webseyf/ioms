@extends('layouts.app')
@section('title', 'QR Asset Scanner — IOMS')
@section('page-title', 'QR Asset Tracking & Movement')
@section('breadcrumbs', 'IOMS / Assets / QR Scanner')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
        <h2 class="text-base font-bold text-[#142B4A]">Scan Asset QR or Enter Asset Code</h2>
        <div id="asset-qr-reader" class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50"></div>
        <button type="button" onclick="startAssetScanner()" class="w-full py-2.5 bg-[#142B4A] text-white font-semibold rounded-xl text-xs">Start Camera Scanner</button>
        <form method="GET" action="{{ route('assets.qr-scanner') }}" class="flex gap-2 pt-3 border-t border-slate-100">
            <input type="text" name="token" value="{{ $token }}" placeholder="AST-COMP-001 or QR token..." class="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <button type="submit" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">Lookup</button>
        </form>
    </div>

    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
        @if($asset)
            <h3 class="text-lg font-bold text-[#142B4A]">{{ $asset->name }} ({{ $asset->asset_code }})</h3>
            <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 p-4 rounded-xl my-4">
                <div><strong>Category:</strong> {{ $asset->category->name }}</div>
                <div><strong>Status:</strong> <span class="uppercase text-[#2563EB] font-bold">{{ $asset->status }}</span></div>
                <div><strong>Location:</strong> {{ $asset->current_location }}</div>
                <div><strong>Assigned To:</strong> {{ $asset->assignedEmployee?->full_name ?? 'Unassigned' }}</div>
            </div>
            <form method="POST" action="{{ route('assets.movement', $asset) }}" class="space-y-3 border-t pt-4">
                @csrf
                <h4 class="font-bold text-xs uppercase text-slate-500">Record Movement / Transfer / Return</h4>
                <div class="grid grid-cols-2 gap-3">
                    <select name="movement_type" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="transfer">Transfer</option>
                        <option value="assign">Assign</option>
                        <option value="return">Return to Store</option>
                        <option value="maintenance">Send to Maintenance</option>
                        <option value="audit">Audit Check</option>
                    </select>
                    <select name="condition_at_movement" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="good">Good</option><option value="new">New</option><option value="fair">Fair</option><option value="poor">Poor</option><option value="damaged">Damaged</option>
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="to_location" value="{{ $asset->current_location }}" required placeholder="Destination Location" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <select name="to_employee_id" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="">No Employee (Store)</option>
                        @foreach($employees as $e) <option value="{{ $e->id }}">{{ $e->full_name }}</option> @endforeach
                    </select>
                </div>
                <input type="text" name="notes" placeholder="Movement notes..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-xs">Record Movement</button>
            </form>
        @else
            <div class="py-16 text-center text-sm text-slate-400">Scan an asset QR code or enter <code class="bg-slate-100 px-1.5 py-0.5 rounded">AST-COMP-001</code> to inspect and record movements.</div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
function startAssetScanner() {
    const qr = new Html5Qrcode("asset-qr-reader");
    qr.start({ facingMode: "environment" }, { fps: 10, qrbox: 220 }, (txt) => {
        qr.stop();
        window.location.href = "{{ route('assets.qr-scanner') }}?token=" + encodeURIComponent(txt);
    }).catch(err => alert("Camera unavailable: " + err));
}
</script>
@endpush
