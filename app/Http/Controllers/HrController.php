<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\PerformanceReview;
use App\Models\Position;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class HrController extends Controller
{
    public function index(Request $request): View
    {
        $employees = Employee::with(['department', 'position', 'user'])
            ->when($request->filled('department_id'), fn ($q) => $q->where('department_id', $request->department_id))
            ->when($request->filled('status'), fn ($q) => $q->where('employment_status', $request->status))
            ->when($request->filled('search'), function ($q) use ($request) {
                $s = $request->search;
                $q->where('first_name', 'like', "%{$s}%")
                  ->orWhere('last_name', 'like', "%{$s}%")
                  ->orWhere('employee_code', 'like', "%{$s}%");
            })
            ->latest()
            ->paginate(15);

        $departments = Department::withCount('employees')->get();
        $positions = Position::with('department')->get();
        $reviews = PerformanceReview::with(['employee', 'reviewer'])->latest()->take(10)->get();

        return view('hr.index', compact('employees', 'departments', 'positions', 'reviews'));
    }

    public function storeEmployee(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:120'],
            'last_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:employees,email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'department_id' => ['required', 'exists:departments,id'],
            'position_id' => ['required', 'exists:positions,id'],
            'employment_type' => ['required', 'in:full_time,part_time,contract,intern'],
            'joining_date' => ['required', 'date'],
            'basic_salary' => ['required', 'numeric', 'min:0'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => "{$data['first_name']} {$data['last_name']}",
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'status' => 'active',
                'password' => Hash::make('Demo@2026!'),
            ]);
            if ($role = Role::where('slug', 'employee')->first()) {
                $user->roles()->sync([$role->id]);
            }

            $emp = Employee::create([
                'user_id' => $user->id,
                'employee_code' => 'EMP-'.strtoupper(Str::random(5)),
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'department_id' => $data['department_id'],
                'position_id' => $data['position_id'],
                'employment_type' => $data['employment_type'],
                'employment_status' => 'active',
                'joining_date' => $data['joining_date'],
                'basic_salary' => $data['basic_salary'],
            ]);

            AuditService::log('employee.created', $emp, null, $emp->toArray());
        });

        return back()->with('success', 'Employee and portal account created.');
    }

    public function showEmployee(Employee $employee): View
    {
        $employee->load(['department', 'position', 'attendances', 'leaveRequests.category', 'salaryRecords.payrollPeriod', 'loans', 'performanceReviews', 'assignedAssets']);

        return view('hr.show', compact('employee'));
    }

    public function storeReview(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'review_period' => ['required', 'string', 'max:60'],
            'objectives' => ['required', 'string'],
            'rating' => ['required', 'numeric', 'min:1', 'max:5'],
            'strengths' => ['nullable', 'string'],
            'improvements' => ['nullable', 'string'],
        ]);

        $review = PerformanceReview::create([
            ...$data,
            'reviewer_id' => auth()->id(),
            'review_date' => now()->toDateString(),
            'status' => 'submitted',
        ]);

        AuditService::log('performance.reviewed', $review);

        return back()->with('success', 'Performance review recorded.');
    }
}
