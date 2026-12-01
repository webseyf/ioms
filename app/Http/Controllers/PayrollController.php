<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeLoan;
use App\Models\PayrollPeriod;
use App\Models\PayrollRule;
use App\Models\SalaryRecord;
use App\Services\AuditService;
use App\Services\PayrollService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(): View
    {
        $periods = PayrollPeriod::withCount('salaryRecords')->latest()->get();
        $selectedPeriod = $periods->first();
        $records = $selectedPeriod
            ? SalaryRecord::with('employee.department')->where('payroll_period_id', $selectedPeriod->id)->get()
            : collect();
        $rules = PayrollRule::all();
        $loans = EmployeeLoan::with('employee')->latest()->get();
        $employees = Employee::where('employment_status', 'active')->orderBy('first_name')->get();

        return view('payroll.index', compact('periods', 'selectedPeriod', 'records', 'rules', 'loans', 'employees'));
    }

    public function storePeriod(Request $request, PayrollService $service): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after:start_date'],
        ]);

        $period = PayrollPeriod::create([
            'name' => $data['name'],
            'code' => 'PAY-'.date('Ym').'-'.strtoupper(Str::random(3)),
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => 'draft',
        ]);

        $service->processPeriod($period, auth()->user());

        return back()->with('success', "Payroll period {$period->name} created and processed.");
    }

    public function payslip(SalaryRecord $record): View
    {
        $record->load(['employee.department', 'employee.position', 'payrollPeriod']);
        $user = auth()->user();
        if (! $user->hasPermission('payroll.view') && $record->employee->user_id !== $user->id) {
            abort(403);
        }

        return view('payroll.payslip', compact('record'));
    }

    public function storeLoan(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id'],
            'amount' => ['required', 'numeric', 'min:500'],
            'interest_rate' => ['required', 'numeric', 'min:0', 'max:50'],
            'tenure_months' => ['required', 'integer', 'min:1', 'max:60'],
            'purpose' => ['nullable', 'string'],
        ]);

        $principal = (float) $data['amount'];
        $totalPayable = round($principal * (1 + ((float) $data['interest_rate'] / 100)), 2);
        $monthly = round($totalPayable / (int) $data['tenure_months'], 2);

        $loan = EmployeeLoan::create([
            'employee_id' => $data['employee_id'],
            'loan_number' => 'LN-'.date('Y').'-'.strtoupper(Str::random(5)),
            'amount' => $principal,
            'interest_rate' => $data['interest_rate'],
            'tenure_months' => $data['tenure_months'],
            'monthly_installment' => $monthly,
            'total_payable' => $totalPayable,
            'amount_paid' => 0,
            'outstanding_balance' => $totalPayable,
            'purpose' => $data['purpose'] ?? null,
            'status' => 'active',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'start_date' => now()->toDateString(),
        ]);

        AuditService::log('loan.created', $loan);

        return back()->with('success', "Employee loan {$loan->loan_number} approved (EMI: ".number_format($monthly, 2).' ETB/mo).');
    }
}
