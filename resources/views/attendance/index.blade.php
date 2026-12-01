@extends('layouts.app')
@section('title', 'GPS Attendance — IOMS')
@section('page-title', 'Attendance & GPS Verification')
@section('breadcrumbs', 'IOMS / HR / GPS Attendance')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 space-y-6">
        <!-- GPS Clock-in Widget -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-[#142B4A]">My Attendance Clock</h2>
            <p class="text-xs text-slate-500">Uses browser Geolocation API to verify proximity to authorized Addis Ababa campus zones (treated as a verification signal, not absolute proof).</p>

            <div id="gps-status" class="p-3 rounded-xl bg-slate-50 text-xs text-slate-600">
                Click below to capture GPS coordinates before clocking in/out.
            </div>

            <form method="POST" action="{{ route('attendance.clock-in') }}" id="clock-in-form">
                @csrf
                <input type="hidden" name="latitude" id="ci-lat">
                <input type="hidden" name="longitude" id="ci-lng">
                <button type="button" onclick="captureAndSubmit('clock-in-form', 'ci-lat', 'ci-lng')"
                        @disabled($todayRecord && $todayRecord->clock_in)
                        class="w-full py-2.5 bg-emerald-600 disabled:bg-slate-200 disabled:text-slate-500 text-white font-semibold rounded-xl text-sm">
                    {{ ($todayRecord && $todayRecord->clock_in) ? 'Clocked In at ' . $todayRecord->clock_in->format('H:i') : 'Clock In with GPS' }}
                </button>
            </form>

            <form method="POST" action="{{ route('attendance.clock-out') }}" id="clock-out-form">
                @csrf
                <input type="hidden" name="latitude" id="co-lat">
                <input type="hidden" name="longitude" id="co-lng">
                <button type="button" onclick="captureAndSubmit('clock-out-form', 'co-lat', 'co-lng')"
                        @disabled(!$todayRecord || !$todayRecord->clock_in || $todayRecord->clock_out)
                        class="w-full py-2.5 bg-[#142B4A] disabled:bg-slate-200 disabled:text-slate-500 text-white font-semibold rounded-xl text-sm">
                    {{ ($todayRecord && $todayRecord->clock_out) ? 'Clocked Out at ' . $todayRecord->clock_out->format('H:i') : 'Clock Out with GPS' }}
                </button>
            </form>
        </div>

        <!-- Authorized Zones -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-3">
            <h3 class="font-bold text-sm text-[#142B4A]">Authorized Attendance Zones</h3>
            @foreach($locations as $loc)
                <div class="p-3 rounded-xl bg-slate-50 text-xs">
                    <div class="font-semibold text-[#142B4A]">{{ $loc->name }}</div>
                    <div class="text-slate-500">Lat: {{ $loc->latitude }}, Lng: {{ $loc->longitude }} • Radius: {{ $loc->radius_meters }}m</div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 font-bold text-sm text-[#142B4A]">Attendance Logs</div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Employee</th>
                        <th class="px-4 py-3">In / Out</th>
                        <th class="px-4 py-3">Hours</th>
                        <th class="px-4 py-3">GPS / IP</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($attendances as $att)
                        <tr>
                            <td class="px-4 py-3 text-xs">{{ $att->attendance_date->format('M d, Y') }}</td>
                            <td class="px-4 py-3 font-semibold text-[#142B4A]">{{ $att->employee->full_name }}</td>
                            <td class="px-4 py-3 text-xs">{{ $att->clock_in?->format('H:i') ?? '—' }} / {{ $att->clock_out?->format('H:i') ?? '—' }}</td>
                            <td class="px-4 py-3 text-xs font-semibold">{{ $att->working_hours }}h</td>
                            <td class="px-4 py-3 text-xs">
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700">{{ $att->verification_status }}</span>
                                <div class="text-[11px] text-slate-400">{{ $att->ip_address }}</div>
                            </td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 capitalize">{{ $att->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-slate-100">{{ $attendances->links() }}</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function captureAndSubmit(formId, latId, lngId) {
    const status = document.getElementById('gps-status');
    if (!navigator.geolocation) {
        status.textContent = "Geolocation not supported by browser; submitting without GPS.";
        document.getElementById(formId).submit();
        return;
    }
    status.textContent = "Capturing GPS location...";
    navigator.geolocation.getCurrentPosition(
        (pos) => {
            document.getElementById(latId).value = pos.coords.latitude;
            document.getElementById(lngId).value = pos.coords.longitude;
            document.getElementById(formId).submit();
        },
        (err) => {
            status.textContent = "GPS permission denied/unavailable (" + err.message + "). Submitting as unverified.";
            document.getElementById(formId).submit();
        },
        { timeout: 6000 }
    );
}
</script>
@endpush
