<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Holiday;
use App\Models\LeaveCategory;
use App\Models\LeaveRequest;
use App\Models\Reservation;
use App\Services\FinanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PortalController extends Controller
{
    public function employeePortal(): View
    {
        $user = auth()->user();
        $employee = $user->employee;
        abort_if(! $employee, 404, 'No employee record linked to this account.');

        $employee->load(['department', 'position', 'loans', 'performanceReviews', 'salaryRecords.payrollPeriod']);
        $todayAttendance = Attendance::where('employee_id', $employee->id)->whereDate('attendance_date', today())->first();
        $attendances = Attendance::where('employee_id', $employee->id)->latest('attendance_date')->take(10)->get();
        $leaves = LeaveRequest::with('category')->where('employee_id', $employee->id)->latest()->get();
        $leaveCategories = LeaveCategory::all();
        $holidays = Holiday::orderBy('holiday_date')->get();

        return view('portals.employee', compact('employee', 'todayAttendance', 'attendances', 'leaves', 'leaveCategories', 'holidays'));
    }

    public function guestPortal(): View
    {
        $user = auth()->user();
        $guest = $user->guest;
        $reservations = $guest
            ? Reservation::with(['room.building', 'payments'])->where('guest_id', $guest->id)->latest()->get()
            : collect();

        return view('portals.guest', compact('guest', 'reservations'));
    }

    public function guestPayDemo(Request $request, Reservation $reservation, FinanceService $financeService): RedirectResponse
    {
        $guest = auth()->user()->guest;
        if (! $guest || $reservation->guest_id !== $guest->id) {
            abort(403);
        }

        $balance = max(0, (float) $reservation->total_amount - (float) $reservation->paid_amount);
        if ($balance <= 0) {
            return back()->with('info', 'This reservation is already fully paid.');
        }

        $data = $request->validate([
            'payment_method' => ['required', 'in:telebirr_demo,chapa_demo,cbe_birr_demo,card_demo'],
        ]);

        try {
            $financeService->recordPayment([
                'reservation_id' => $reservation->id,
                'payer_name' => $guest->full_name,
                'amount' => $balance,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'successful',
            ], auth()->user());

            return back()->with('success', 'Sandbox demonstration payment recorded for '.$reservation->booking_reference.'.');
        } catch (Throwable $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
