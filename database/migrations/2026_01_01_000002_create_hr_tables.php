<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 20)->unique();
                $table->text('description')->nullable();
                $table->unsignedBigInteger('head_employee_id')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('positions')) {
            Schema::create('positions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('department_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->string('grade', 30)->nullable();
                $table->decimal('base_salary_min', 12, 2)->default(0);
                $table->decimal('base_salary_max', 12, 2)->default(0);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('employees')) {
            Schema::create('employees', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
                $table->string('employee_code', 30)->unique();
                $table->string('first_name');
                $table->string('last_name');
                $table->string('email')->unique();
                $table->string('phone', 30)->nullable();
                $table->enum('gender', ['male', 'female', 'other'])->nullable();
                $table->date('date_of_birth')->nullable();
                $table->string('national_id', 60)->nullable();
                $table->string('address')->nullable();
                $table->string('emergency_contact_name')->nullable();
                $table->string('emergency_contact_phone', 30)->nullable();
                $table->foreignId('department_id')->constrained()->restrictOnDelete();
                $table->foreignId('position_id')->constrained()->restrictOnDelete();
                $table->foreignId('supervisor_id')->nullable()->constrained('employees')->nullOnDelete();
                $table->enum('employment_type', ['full_time', 'part_time', 'contract', 'intern'])->default('full_time');
                $table->enum('employment_status', ['active', 'on_leave', 'suspended', 'terminated'])->default('active')->index();
                $table->date('joining_date');
                $table->date('contract_end_date')->nullable();
                $table->decimal('basic_salary', 12, 2)->default(0);
                $table->string('photo')->nullable();
                $table->text('qualifications')->nullable();
                $table->text('experience')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('attendance_locations')) {
            Schema::create('attendance_locations', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->decimal('latitude', 10, 7);
                $table->decimal('longitude', 10, 7);
                $table->unsignedInteger('radius_meters')->default(250);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('attendances')) {
            Schema::create('attendances', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->date('attendance_date')->index();
                $table->dateTime('clock_in')->nullable();
                $table->dateTime('clock_out')->nullable();
                $table->decimal('clock_in_lat', 10, 7)->nullable();
                $table->decimal('clock_in_lng', 10, 7)->nullable();
                $table->decimal('clock_out_lat', 10, 7)->nullable();
                $table->decimal('clock_out_lng', 10, 7)->nullable();
                $table->foreignId('attendance_location_id')->nullable()->constrained()->nullOnDelete();
                $table->enum('verification_status', ['verified_gps', 'outside_radius', 'manual', 'unverified'])->default('unverified');
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->enum('status', ['present', 'late', 'half_day', 'absent', 'on_leave'])->default('present')->index();
                $table->decimal('working_hours', 5, 2)->default(0);
                $table->unsignedInteger('late_minutes')->default(0);
                $table->unsignedInteger('early_leave_minutes')->default(0);
                $table->text('notes')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->unique(['employee_id', 'attendance_date']);
            });
        }

        if (! Schema::hasTable('leave_categories')) {
            Schema::create('leave_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 20)->unique();
                $table->unsignedInteger('days_per_year')->default(20);
                $table->boolean('is_paid')->default(true);
                $table->boolean('requires_approval')->default(true);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('leave_requests')) {
            Schema::create('leave_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->foreignId('leave_category_id')->constrained()->restrictOnDelete();
                $table->date('start_date');
                $table->date('end_date');
                $table->unsignedInteger('days_count');
                $table->text('reason');
                $table->string('attachment_path')->nullable();
                $table->enum('status', ['pending', 'supervisor_approved', 'approved', 'rejected', 'cancelled'])->default('pending')->index();
                $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('supervisor_action_at')->nullable();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->text('rejection_reason')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('holidays')) {
            Schema::create('holidays', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->date('holiday_date')->index();
                $table->enum('type', ['organizational', 'national', 'regional'])->default('national');
                $table->text('description')->nullable();
                $table->boolean('is_recurring')->default(false);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('payroll_rules')) {
            Schema::create('payroll_rules', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 40)->unique();
                $table->enum('type', ['allowance', 'deduction', 'tax_bracket'])->index();
                $table->enum('calculation_type', ['fixed', 'percentage', 'bracket'])->default('fixed');
                $table->decimal('value', 12, 4)->default(0);
                $table->decimal('min_amount', 12, 2)->nullable();
                $table->decimal('max_amount', 12, 2)->nullable();
                $table->boolean('is_active')->default(true);
                $table->text('notes')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('payroll_periods')) {
            Schema::create('payroll_periods', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code', 30)->unique();
                $table->date('start_date');
                $table->date('end_date');
                $table->enum('status', ['draft', 'processing', 'approved', 'paid'])->default('draft')->index();
                $table->decimal('total_gross', 14, 2)->default(0);
                $table->decimal('total_deductions', 14, 2)->default(0);
                $table->decimal('total_net', 14, 2)->default(0);
                $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('salary_records')) {
            Schema::create('salary_records', function (Blueprint $table) {
                $table->id();
                $table->foreignId('payroll_period_id')->constrained()->cascadeOnDelete();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->decimal('basic_salary', 12, 2)->default(0);
                $table->decimal('total_allowances', 12, 2)->default(0);
                $table->decimal('overtime_amount', 12, 2)->default(0);
                $table->decimal('bonus', 12, 2)->default(0);
                $table->decimal('gross_salary', 12, 2)->default(0);
                $table->decimal('income_tax', 12, 2)->default(0);
                $table->decimal('pension_employee', 12, 2)->default(0);
                $table->decimal('pension_employer', 12, 2)->default(0);
                $table->decimal('loan_deduction', 12, 2)->default(0);
                $table->decimal('other_deductions', 12, 2)->default(0);
                $table->decimal('net_salary', 12, 2)->default(0);
                $table->unsignedInteger('days_worked')->default(0);
                $table->unsignedInteger('absent_days')->default(0);
                $table->unsignedInteger('leave_days')->default(0);
                $table->enum('status', ['draft', 'approved', 'paid'])->default('draft');
                $table->json('breakdown')->nullable();
                $table->timestamps();
                $table->unique(['payroll_period_id', 'employee_id']);
            });
        }

        if (! Schema::hasTable('employee_loans')) {
            Schema::create('employee_loans', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->string('loan_number', 30)->unique();
                $table->decimal('amount', 12, 2);
                $table->decimal('interest_rate', 5, 2)->default(0);
                $table->unsignedInteger('tenure_months');
                $table->decimal('monthly_installment', 12, 2);
                $table->decimal('total_payable', 12, 2);
                $table->decimal('amount_paid', 12, 2)->default(0);
                $table->decimal('outstanding_balance', 12, 2);
                $table->text('purpose')->nullable();
                $table->enum('status', ['pending', 'approved', 'active', 'completed', 'rejected'])->default('pending')->index();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->date('start_date')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('loan_repayments')) {
            Schema::create('loan_repayments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_loan_id')->constrained()->cascadeOnDelete();
                $table->foreignId('salary_record_id')->nullable()->constrained()->nullOnDelete();
                $table->unsignedInteger('installment_number');
                $table->date('due_date');
                $table->decimal('amount', 12, 2);
                $table->decimal('paid_amount', 12, 2)->default(0);
                $table->timestamp('paid_at')->nullable();
                $table->enum('status', ['pending', 'paid', 'partial'])->default('pending');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('performance_reviews')) {
            Schema::create('performance_reviews', function (Blueprint $table) {
                $table->id();
                $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
                $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
                $table->string('review_period', 60);
                $table->date('review_date');
                $table->text('objectives');
                $table->decimal('rating', 3, 2)->default(0);
                $table->text('strengths')->nullable();
                $table->text('improvements')->nullable();
                $table->text('comments')->nullable();
                $table->enum('status', ['draft', 'submitted', 'acknowledged'])->default('draft');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
        Schema::dropIfExists('loan_repayments');
        Schema::dropIfExists('employee_loans');
        Schema::dropIfExists('salary_records');
        Schema::dropIfExists('payroll_periods');
        Schema::dropIfExists('payroll_rules');
        Schema::dropIfExists('holidays');
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('leave_categories');
        Schema::dropIfExists('attendances');
        Schema::dropIfExists('attendance_locations');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('positions');
        Schema::dropIfExists('departments');
    }
};
