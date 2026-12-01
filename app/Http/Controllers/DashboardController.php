<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Attendance;
use App\Models\CleaningTask;
use App\Models\Department;
use App\Models\Document;
use App\Models\Employee;
use App\Models\Event;
use App\Models\Facility;
use App\Models\FacilityBooking;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\LeaveRequest;
use App\Models\Payment;
use App\Models\Quotation;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\SystemNotification;
use App\Models\TrainingProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function management(Request $request): View
    {
        $roomStats = [
            'total' => Room::count(),
            'available' => Room::where('status', 'available')->count(),
            'reserved' => Room::where('status', 'reserved')->count(),
            'occupied' => Room::where('status', 'occupied')->count(),
            'cleaning' => Room::where('status', 'cleaning')->count(),
            'maintenance' => Room::whereIn('status', ['maintenance', 'out_of_service'])->count(),
        ];
        $roomStats['occupancy_rate'] = $roomStats['total'] > 0
            ? round(($roomStats['occupied'] / $roomStats['total']) * 100, 1)
            : 0;

        $hrStats = [
            'total_employees' => Employee::where('employment_status', 'active')->count(),
            'present_today' => Attendance::whereDate('attendance_date', today())->whereIn('status', ['present', 'late'])->count(),
            'on_leave' => LeaveRequest::where('status', 'approved')->whereDate('start_date', '<=', today())->whereDate('end_date', '>=', today())->count(),
            'pending_leaves' => LeaveRequest::where('status', 'pending')->count(),
        ];

        $financeStats = [
            'quotations' => Quotation::count(),
            'invoices_total' => Invoice::sum('total_amount'),
            'payments_total' => Payment::where('payment_status', 'successful')->sum('amount'),
            'outstanding' => Invoice::sum('outstanding_balance'),
        ];

        $opsStats = [
            'upcoming_trainings' => TrainingProgram::where('status', 'upcoming')->count(),
            'active_trainings' => TrainingProgram::where('status', 'active')->count(),
            'completed_trainings' => TrainingProgram::where('status', 'completed')->count(),
            'total_assets' => Asset::count(),
            'assigned_assets' => Asset::where('status', 'assigned')->count(),
            'upcoming_events' => Event::where('status', 'planned')->count(),
            'pending_cleaning' => CleaningTask::whereIn('status', ['pending', 'in_progress'])->count(),
            'open_leads' => Lead::whereNotIn('status', ['converted', 'lost'])->count(),
        ];

        $deptBreakdown = Department::withCount('employees')->get();
        $recentReservations = Reservation::with(['guest', 'room'])->latest()->take(5)->get();
        $recentPayments = Payment::latest()->take(5)->get();

        return view('dashboard.management', compact(
            'roomStats', 'hrStats', 'financeStats', 'opsStats',
            'deptBreakdown', 'recentReservations', 'recentPayments'
        ));
    }

    public function globalSearch(Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $results = [];

        if ($q !== '') {
            $results = [
                'rooms' => Room::where('room_number', 'like', "%{$q}%")->orWhere('name', 'like', "%{$q}%")->take(8)->get(),
                'guests' => Guest::where('full_name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")->take(8)->get(),
                'reservations' => Reservation::with(['guest', 'room'])->where('booking_reference', 'like', "%{$q}%")->take(8)->get(),
                'employees' => Employee::where('first_name', 'like', "%{$q}%")->orWhere('last_name', 'like', "%{$q}%")->orWhere('employee_code', 'like', "%{$q}%")->take(8)->get(),
                'assets' => Asset::where('name', 'like', "%{$q}%")->orWhere('asset_code', 'like', "%{$q}%")->take(8)->get(),
                'invoices' => Invoice::where('invoice_number', 'like', "%{$q}%")->orWhere('customer_name', 'like', "%{$q}%")->take(8)->get(),
                'trainings' => TrainingProgram::where('title', 'like', "%{$q}%")->orWhere('code', 'like', "%{$q}%")->take(8)->get(),
                'events' => Event::where('title', 'like', "%{$q}%")->take(8)->get(),
                'documents' => Document::where('title', 'like', "%{$q}%")->take(8)->get(),
            ];
        }

        return view('dashboard.search', compact('q', 'results'));
    }

    public function markNotificationsRead(): RedirectResponse
    {
        SystemNotification::where('user_id', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
