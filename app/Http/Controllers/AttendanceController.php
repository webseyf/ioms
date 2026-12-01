<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(Request $request): View
    {
        $attendances = Attendance::with(['employee.department', 'location'])
            ->when($request->filled('date'), fn ($q) => $q->whereDate('attendance_date', $request->date))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByDesc('attendance_date')
            ->paginate(20);

        $locations = AttendanceLocation::all();
        $myEmployee = auth()->user()->employee;
        $todayRecord = $myEmployee
            ? Attendance::where('employee_id', $myEmployee->id)->whereDate('attendance_date', today())->first()
            : null;

        return view('attendance.index', compact('attendances', 'locations', 'myEmployee', 'todayRecord'));
    }

    public function clockIn(Request $request): RedirectResponse
    {
        $employee = auth()->user()->employee;
        if (! $employee) {
            return back()->with('error', 'No employee profile is linked to your user account.');
        }

        $existing = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())
            ->first();

        if ($existing && $existing->clock_in) {
            return back()->with('error', 'Duplicate clock-in prevented: you have already clocked in today at '.$existing->clock_in->format('H:i').'.');
        }

        $lat = $request->filled('latitude') ? (float) $request->latitude : null;
        $lng = $request->filled('longitude') ? (float) $request->longitude : null;

        $matchedLocation = null;
        $verification = 'unverified';
        if ($lat !== null && $lng !== null) {
            $locations = AttendanceLocation::where('is_active', true)->get();
            foreach ($locations as $loc) {
                if ($loc->distanceMetersTo($lat, $lng) <= $loc->radius_meters) {
                    $matchedLocation = $loc;
                    $verification = 'verified_gps';
                    break;
                }
            }
            if (! $matchedLocation && $locations->isNotEmpty()) {
                $verification = 'outside_radius';
            }
        }

        $now = now();
        $lateMinutes = $now->gt(today()->setTime(9, 0)) ? $now->diffInMinutes(today()->setTime(9, 0)) : 0;

        $attendance = Attendance::create([
            'employee_id' => $employee->id,
            'attendance_date' => today()->toDateString(),
            'clock_in' => $now,
            'clock_in_lat' => $lat,
            'clock_in_lng' => $lng,
            'attendance_location_id' => $matchedLocation?->id,
            'verification_status' => $verification,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'status' => $lateMinutes > 0 ? 'late' : 'present',
            'late_minutes' => $lateMinutes,
        ]);

        AuditService::log('attendance.clock_in', $attendance, null, $attendance->toArray(), "Clock-in ({$verification})");

        return back()->with('success', 'Clocked in at '.$now->format('H:i')." (Verification: {$verification}).");
    }

    public function clockOut(Request $request): RedirectResponse
    {
        $employee = auth()->user()->employee;
        if (! $employee) {
            return back()->with('error', 'No employee profile linked.');
        }

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', today())
            ->first();

        if (! $attendance || ! $attendance->clock_in) {
            return back()->with('error', 'You must clock in before clocking out.');
        }

        if ($attendance->clock_out) {
            return back()->with('error', 'You have already clocked out today.');
        }

        $now = now();
        $hours = round($attendance->clock_in->diffInMinutes($now) / 60, 2);

        $attendance->update([
            'clock_out' => $now,
            'clock_out_lat' => $request->filled('latitude') ? (float) $request->latitude : null,
            'clock_out_lng' => $request->filled('longitude') ? (float) $request->longitude : null,
            'working_hours' => $hours,
        ]);

        AuditService::log('attendance.clock_out', $attendance);

        return back()->with('success', "Clocked out at {$now->format('H:i')}. Total working hours: {$hours} hrs.");
    }

    public function storeLocation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'radius_meters' => ['required', 'integer', 'min:50', 'max:10000'],
        ]);

        $loc = AttendanceLocation::create($data + ['is_active' => true]);
        AuditService::log('attendance_location.created', $loc);

        return back()->with('success', "Authorized attendance zone {$loc->name} saved.");
    }
}
