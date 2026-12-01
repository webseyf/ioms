<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeeLoan;
use App\Models\LeaveRequest;
use App\Models\LoanRepayment;
use App\Models\PayrollPeriod;
use App\Models\PayrollRule;
use App\Models\SalaryRecord;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PayrollService
{
    public function processPeriod(PayrollPeriod $period, User $processor): PayrollPeriod
    {
        return DB::transaction(function () use ($period, $processor) {
            $rules = PayrollRule::where('is_active', true)->get();
            $employees = Employee::where('employment_status', 'active')->get();

            $totalGross = 0;
            $totalDeductions = 0;
            $totalNet = 0;

            foreach ($employees as $employee) {
                $basic = (float) $employee->basic_salary;

                $daysWorked = Attendance::where('employee_id', $employee->id)
                    ->whereBetween('attendance_date', [$period->start_date, $period->end_date])
                    ->whereIn('status', ['present', 'late', 'half_day'])
                    ->count();

                $leaveDays = (int) LeaveRequest::where('employee_id', $employee->id)
                    ->where('status', 'approved')
                    ->where('start_date', '<=', $period->end_date)
                    ->where('end_date', '>=', $period->start_date)
                    ->sum('days_count');

                $allowances = 0;
                $allowanceBreakdown = [];
                foreach ($rules->where('type', 'allowance') as $rule) {
                    $amt = $rule->calculation_type === 'percentage'
                        ? round($basic * ((float) $rule->value / 100), 2)
                        : (float) $rule->value;
                    $allowances += $amt;
                    $allowanceBreakdown[$rule->name] = $amt;
                }

                $gross = round($basic + $allowances, 2);

                // Configurable progressive tax brackets
                $incomeTax = $this->calculateProgressiveTax($gross, $rules->where('type', 'tax_bracket'));

                // Configurable pension / deductions
                $pensionEmp = 0;
                $pensionEmployer = 0;
                $otherDeductions = 0;
                foreach ($rules->where('type', 'deduction') as $rule) {
                    $amt = $rule->calculation_type === 'percentage'
                        ? round($basic * ((float) $rule->value / 100), 2)
                        : (float) $rule->value;
                    if (str_contains(strtolower($rule->code), 'pension_emp')) {
                        $pensionEmp += $amt;
                    } elseif (str_contains(strtolower($rule->code), 'pension_org')) {
                        $pensionEmployer += $amt;
                    } else {
                        $otherDeductions += $amt;
                    }
                }

                // Active employee loan installment
                $loanDeduction = 0;
                $activeLoan = EmployeeLoan::where('employee_id', $employee->id)
                    ->whereIn('status', ['approved', 'active'])
                    ->where('outstanding_balance', '>', 0)
                    ->first();

                if ($activeLoan) {
                    $loanDeduction = min((float) $activeLoan->monthly_installment, (float) $activeLoan->outstanding_balance);
                }

                $deductionsTotal = round($incomeTax + $pensionEmp + $loanDeduction + $otherDeductions, 2);
                $net = max(0, round($gross - $deductionsTotal, 2));

                $record = SalaryRecord::updateOrCreate(
                    [
                        'payroll_period_id' => $period->id,
                        'employee_id' => $employee->id,
                    ],
                    [
                        'basic_salary' => $basic,
                        'total_allowances' => $allowances,
                        'overtime_amount' => 0,
                        'bonus' => 0,
                        'gross_salary' => $gross,
                        'income_tax' => $incomeTax,
                        'pension_employee' => $pensionEmp,
                        'pension_employer' => $pensionEmployer,
                        'loan_deduction' => $loanDeduction,
                        'other_deductions' => $otherDeductions,
                        'net_salary' => $net,
                        'days_worked' => $daysWorked,
                        'absent_days' => max(0, 22 - $daysWorked - $leaveDays),
                        'leave_days' => $leaveDays,
                        'status' => 'approved',
                        'breakdown' => $allowanceBreakdown,
                    ]
                );

                if ($activeLoan && $loanDeduction > 0 && $period->status !== 'approved') {
                    $newPaid = (float) $activeLoan->amount_paid + $loanDeduction;
                    $newBalance = max(0, (float) $activeLoan->total_payable - $newPaid);
                    $activeLoan->update([
                        'amount_paid' => $newPaid,
                        'outstanding_balance' => $newBalance,
                        'status' => $newBalance <= 0 ? 'completed' : 'active',
                    ]);

                    LoanRepayment::create([
                        'employee_loan_id' => $activeLoan->id,
                        'salary_record_id' => $record->id,
                        'installment_number' => $activeLoan->repayments()->count() + 1,
                        'due_date' => $period->end_date,
                        'amount' => $loanDeduction,
                        'paid_amount' => $loanDeduction,
                        'paid_at' => now(),
                        'status' => 'paid',
                    ]);
                }

                $totalGross += $gross;
                $totalDeductions += $deductionsTotal;
                $totalNet += $net;
            }

            $period->update([
                'status' => 'approved',
                'total_gross' => $totalGross,
                'total_deductions' => $totalDeductions,
                'total_net' => $totalNet,
                'processed_by' => $processor->id,
                'approved_by' => $processor->id,
                'approved_at' => now(),
            ]);

            Transaction::create([
                'transaction_reference' => 'TRX-PAY-'.strtoupper(Str::random(6)),
                'type' => 'payroll',
                'category' => 'Staff Payroll',
                'amount' => $totalNet,
                'currency' => 'ETB',
                'description' => "Payroll processed for {$period->name}",
                'transaction_date' => now()->toDateString(),
                'recorded_by' => $processor->id,
            ]);

            AuditService::log('payroll.processed', $period, null, $period->toArray(), "Processed payroll period {$period->name}");

            return $period;
        });
    }

    private function calculateProgressiveTax(float $gross, $taxBrackets): float
    {
        if ($taxBrackets->isEmpty()) {
            return 0;
        }

        // Standard bracket lookup: find matching bracket where min_amount <= gross <= max_amount
        $bracket = $taxBrackets->first(function ($b) use ($gross) {
            $min = (float) ($b->min_amount ?? 0);
            $max = $b->max_amount !== null ? (float) $b->max_amount : PHP_FLOAT_MAX;

            return $gross >= $min && $gross <= $max;
        });

        if (! $bracket) {
            return 0;
        }

        // value holds percentage rate; notes/min_amount deduction offset can be stored or computed simply
        $rate = (float) $bracket->value / 100;
        $deductible = (float) ($bracket->notes ?? 0);

        return max(0, round(($gross * $rate) - $deductible, 2));
    }
}
