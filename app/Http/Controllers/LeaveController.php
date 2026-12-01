<?php

namespace App\Http\Controllers;

use App\Models\Holiday;
use App\Models\LeaveCategory;
use App\Models\LeaveRequest;
use App\Services\AuditService;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveController extends Controller
{
    public function index(): View
    {
        $leaves = LeaveRequest::with(['employee.department', 'category'])->latest()->paginate(15);
        $categories = LeaveCategory::all();
        $holidays = Holiday::orderBy('holiday_date')->get();

        return view('leave.index', compact('leaves', 'categories', 'holidays'));
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = auth()->user()->employee;
        if (! $employee) {
            return back()->with('error', 'Only linked employees can submit leave requests.');
        }

        $data = $request->validate([
            'leave_category_id' => ['required', 'exists:leave_categories,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        $days = Carbon::parse($data['start_date'])->diffInDays(Carbon::parse($data['end_date'])) + 1;

        $leave = LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_category_id' => $data['leave_category_id'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'days_count' => $days,
            'reason' => $data['reason'],
            'status' => 'pending',
        ]);

        AuditService::log('leave.requested', $leave);

        return back()->with('success', "Leave request submitted for {$days} day(s).");
    }

    public function approve(LeaveRequest $leave): RedirectResponse
    {
        $leave->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        if ($leave->employee?->user_id) {
            NotificationService::notify($leave->employee->user_id, 'Leave Approved', "Your leave request ({$leave->start_date->format('M d')} - {$leave->end_date->format('M d')}) has been approved.", 'success');
        }
        AuditService::log('leave.approved', $leave);

        return back()->with('success', 'Leave request approved.');
    }

    public function reject(Request $request, LeaveRequest $leave): RedirectResponse
    {
        $leave->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'rejection_reason' => $request->input('rejection_reason', 'Operational requirements'),
        ]);

        if ($leave->employee?->user_id) {
            NotificationService::notify($leave->employee->user_id, 'Leave Rejected', "Your leave request ({$leave->start_date->format('M d')}) was rejected.", 'warning');
        }
        AuditService::log('leave.rejected', $leave);

        return back()->with('success', 'Leave request rejected.');
    }

    public function storeHoliday(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'holiday_date' => ['required', 'date'],
            'type' => ['required', 'in:organizational,national,regional'],
            'description' => ['nullable', 'string'],
        ]);

        Holiday::create($data);

        return back()->with('success', "Holiday {$data['name']} added.");
    }
}
