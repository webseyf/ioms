<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetMovement;
use App\Models\Attendance;
use App\Models\AttendanceLocation;
use App\Models\AuditLog;
use App\Models\Bed;
use App\Models\Building;
use App\Models\CleaningTask;
use App\Models\Conversation;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeLoan;
use App\Models\Event;
use App\Models\EventParticipant;
use App\Models\Facility;
use App\Models\FacilityBooking;
use App\Models\Floor;
use App\Models\Guest;
use App\Models\Holiday;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Lead;
use App\Models\LeaveCategory;
use App\Models\LeaveRequest;
use App\Models\Message;
use App\Models\PayrollPeriod;
use App\Models\PayrollRule;
use App\Models\PerformanceReview;
use App\Models\Permission;
use App\Models\Position;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\Reservation;
use App\Models\Role;
use App\Models\Room;
use App\Models\SystemNotification;
use App\Models\SystemSetting;
use App\Models\TrainingParticipant;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Models\WebsiteContent;
use App\Services\FinanceService;
use App\Services\PayrollService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. System Settings
        $settings = [
            ['group' => 'organization', 'key' => 'org_name', 'value' => 'Abyssinia Organizational Development Center'],
            ['group' => 'organization', 'key' => 'org_short', 'value' => 'AODC / IOMS'],
            ['group' => 'organization', 'key' => 'org_address', 'value' => 'Bole Sub-City, Woreda 03, Addis Ababa, Ethiopia'],
            ['group' => 'organization', 'key' => 'org_phone', 'value' => '+251 11 667 8900'],
            ['group' => 'organization', 'key' => 'org_email', 'value' => 'info@abyssinia-odc.demo'],
            ['group' => 'finance', 'key' => 'currency', 'value' => 'ETB'],
            ['group' => 'finance', 'key' => 'vat_rate', 'value' => '15'],
        ];
        foreach ($settings as $s) {
            SystemSetting::updateOrCreate(['key' => $s['key']], $s);
        }

        // 2. Roles & Permissions
        $modules = [
            'dashboard', 'accommodation', 'reservations', 'cleaning', 'facilities',
            'training', 'events', 'hr', 'attendance', 'leave', 'payroll', 'loans',
            'performance', 'assets', 'finance', 'documents', 'leads', 'cms',
            'reports', 'users', 'security',
        ];
        $actions = ['view', 'create', 'edit', 'delete', 'approve', 'export', 'manage'];
        $permissionIds = [];
        foreach ($modules as $mod) {
            foreach ($actions as $act) {
                $p = Permission::firstOrCreate(
                    ['slug' => "{$mod}.{$act}"],
                    ['name' => ucfirst($act).' '.ucfirst($mod), 'module' => $mod, 'action' => $act]
                );
                $permissionIds["{$mod}.{$act}"] = $p->id;
            }
        }

        $rolesSpec = [
            'super_admin' => 'Super Administrator',
            'admin' => 'Administrator',
            'management' => 'Management',
            'hr_manager' => 'HR Manager',
            'hr_officer' => 'HR Officer',
            'finance_officer' => 'Finance Officer',
            'accommodation_manager' => 'Accommodation Manager',
            'receptionist' => 'Receptionist',
            'training_manager' => 'Training Manager',
            'trainer' => 'Trainer',
            'event_manager' => 'Event Manager',
            'asset_manager' => 'Asset Manager',
            'cleaner' => 'Cleaner',
            'employee' => 'Employee',
            'guest' => 'Guest',
        ];

        $roles = [];
        foreach ($rolesSpec as $slug => $name) {
            $roles[$slug] = Role::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => "{$name} role", 'is_system' => true]
            );
        }

        // Assign permissions
        $allIds = array_values($permissionIds);
        $roles['super_admin']->permissions()->sync($allIds);
        $roles['admin']->permissions()->sync($allIds);
        $roles['management']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => str_ends_with($k, '.view') || str_ends_with($k, '.export') || str_ends_with($k, '.approve'))->values()
        );
        $roles['hr_manager']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(hr|attendance|leave|payroll|loans|performance|documents|reports)\./', $k))->values()
        );
        $roles['hr_officer']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(hr|attendance|leave|performance|documents)\./', $k))->values()
        );
        $roles['finance_officer']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(finance|payroll|loans|reports|documents)\./', $k))->values()
        );
        $roles['accommodation_manager']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(accommodation|reservations|cleaning|facilities|reports)\./', $k))->values()
        );
        $roles['receptionist']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(accommodation|reservations|cleaning|facilities|leads)\.(view|create|edit)/', $k))->values()
        );
        $roles['training_manager']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(training|facilities|reports)\./', $k))->values()
        );
        $roles['trainer']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(training|facilities)\.(view|edit)/', $k))->values()
        );
        $roles['event_manager']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(events|facilities|leads)\./', $k))->values()
        );
        $roles['asset_manager']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(assets|reports)\./', $k))->values()
        );
        $roles['cleaner']->permissions()->sync(
            collect($permissionIds)->filter(fn ($id, $k) => preg_match('/^(cleaning|accommodation\.view)/', $k))->values()
        );

        // 3. Demo Users
        $demoPassword = Hash::make('Demo@2026!');
        $usersData = [
            ['name' => 'Abebe Bikila', 'email' => 'admin@ioms.demo', 'role' => 'super_admin', 'phone' => '+251911000001'],
            ['name' => 'Selamawit Tadesse', 'email' => 'management@ioms.demo', 'role' => 'management', 'phone' => '+251911000002'],
            ['name' => 'Dawit Mekonnen', 'email' => 'hr@ioms.demo', 'role' => 'hr_manager', 'phone' => '+251911000003'],
            ['name' => 'Tigist Haile', 'email' => 'finance@ioms.demo', 'role' => 'finance_officer', 'phone' => '+251911000004'],
            ['name' => 'Yohannes Girma', 'email' => 'reception@ioms.demo', 'role' => 'receptionist', 'phone' => '+251911000005'],
            ['name' => 'Dr. Bereket Alemu', 'email' => 'trainer@ioms.demo', 'role' => 'trainer', 'phone' => '+251911000006'],
            ['name' => 'Meron Kebede', 'email' => 'cleaner@ioms.demo', 'role' => 'cleaner', 'phone' => '+251911000007'],
            ['name' => 'Samuel Tesfaye', 'email' => 'employee@ioms.demo', 'role' => 'employee', 'phone' => '+251911000008'],
            ['name' => 'Hanna Bekele', 'email' => 'guest@ioms.demo', 'role' => 'guest', 'phone' => '+251911000009'],
        ];

        $users = [];
        foreach ($usersData as $u) {
            $user = User::updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'phone' => $u['phone'],
                    'status' => 'active',
                    'password' => $demoPassword,
                    'email_verified_at' => now(),
                ]
            );
            $user->roles()->sync([$roles[$u['role']]->id]);
            $users[$u['role']] = $user;
        }

        // 4. Departments, Positions & Employees
        $depts = [
            ['name' => 'Executive & Administration', 'code' => 'EXEC', 'description' => 'Executive leadership and administration'],
            ['name' => 'Human Resources', 'code' => 'HR', 'description' => 'People operations, payroll, and compliance'],
            ['name' => 'Finance & Accounts', 'code' => 'FIN', 'description' => 'Invoicing, payments, and financial control'],
            ['name' => 'Accommodation & Hospitality', 'code' => 'ACC', 'description' => 'Dormitories, guest services, and housekeeping'],
            ['name' => 'Training & Capacity Building', 'code' => 'TRN', 'description' => 'Executive training and workshop delivery'],
        ];
        $deptModels = [];
        foreach ($depts as $d) {
            $deptModels[$d['code']] = Department::firstOrCreate(['code' => $d['code']], $d);
        }

        $positions = [
            ['dept' => 'EXEC', 'title' => 'System Administrator', 'grade' => 'G8', 'min' => 28000, 'max' => 45000],
            ['dept' => 'EXEC', 'title' => 'Managing Director', 'grade' => 'G10', 'min' => 45000, 'max' => 70000],
            ['dept' => 'HR', 'title' => 'HR Manager', 'grade' => 'G8', 'min' => 26000, 'max' => 40000],
            ['dept' => 'FIN', 'title' => 'Finance Officer', 'grade' => 'G7', 'min' => 22000, 'max' => 35000],
            ['dept' => 'ACC', 'title' => 'Front Desk & Receptionist', 'grade' => 'G5', 'min' => 12000, 'max' => 18000],
            ['dept' => 'TRN', 'title' => 'Senior Leadership Trainer', 'grade' => 'G8', 'min' => 28000, 'max' => 42000],
            ['dept' => 'ACC', 'title' => 'Housekeeping Specialist', 'grade' => 'G3', 'min' => 7500, 'max' => 11000],
            ['dept' => 'EXEC', 'title' => 'IT & Operations Officer', 'grade' => 'G6', 'min' => 18000, 'max' => 26000],
        ];
        $posModels = [];
        foreach ($positions as $p) {
            $posModels[$p['title']] = Position::firstOrCreate(
                ['department_id' => $deptModels[$p['dept']]->id, 'title' => $p['title']],
                ['grade' => $p['grade'], 'base_salary_min' => $p['min'], 'base_salary_max' => $p['max']]
            );
        }

        $empSpecs = [
            ['user' => 'super_admin', 'code' => 'EMP-001', 'first' => 'Abebe', 'last' => 'Bikila', 'dept' => 'EXEC', 'pos' => 'System Administrator', 'salary' => 36000],
            ['user' => 'management', 'code' => 'EMP-002', 'first' => 'Selamawit', 'last' => 'Tadesse', 'dept' => 'EXEC', 'pos' => 'Managing Director', 'salary' => 55000],
            ['user' => 'hr_manager', 'code' => 'EMP-003', 'first' => 'Dawit', 'last' => 'Mekonnen', 'dept' => 'HR', 'pos' => 'HR Manager', 'salary' => 32000],
            ['user' => 'finance_officer', 'code' => 'EMP-004', 'first' => 'Tigist', 'last' => 'Haile', 'dept' => 'FIN', 'pos' => 'Finance Officer', 'salary' => 28000],
            ['user' => 'receptionist', 'code' => 'EMP-005', 'first' => 'Yohannes', 'last' => 'Girma', 'dept' => 'ACC', 'pos' => 'Front Desk & Receptionist', 'salary' => 15000],
            ['user' => 'trainer', 'code' => 'EMP-006', 'first' => 'Bereket', 'last' => 'Alemu', 'dept' => 'TRN', 'pos' => 'Senior Leadership Trainer', 'salary' => 34000],
            ['user' => 'cleaner', 'code' => 'EMP-007', 'first' => 'Meron', 'last' => 'Kebede', 'dept' => 'ACC', 'pos' => 'Housekeeping Specialist', 'salary' => 9500],
            ['user' => 'employee', 'code' => 'EMP-008', 'first' => 'Samuel', 'last' => 'Tesfaye', 'dept' => 'EXEC', 'pos' => 'IT & Operations Officer', 'salary' => 21000],
        ];
        $employees = [];
        foreach ($empSpecs as $e) {
            $user = $users[$e['user']];
            $employees[$e['code']] = Employee::updateOrCreate(
                ['employee_code' => $e['code']],
                [
                    'user_id' => $user->id,
                    'first_name' => $e['first'],
                    'last_name' => $e['last'],
                    'email' => $user->email,
                    'phone' => $user->phone,
                    'gender' => in_array($e['first'], ['Selamawit', 'Tigist', 'Meron']) ? 'female' : 'male',
                    'department_id' => $deptModels[$e['dept']]->id,
                    'position_id' => $posModels[$e['pos']]->id,
                    'employment_type' => 'full_time',
                    'employment_status' => 'active',
                    'joining_date' => '2024-03-01',
                    'basic_salary' => $e['salary'],
                    'address' => 'Addis Ababa, Ethiopia',
                ]
            );
        }

        // 5. Attendance Locations & Sample Attendance
        $hqLoc = AttendanceLocation::firstOrCreate(
            ['name' => 'Addis Ababa Main Campus (Bole)'],
            ['latitude' => 9.0054010, 'longitude' => 38.7636110, 'radius_meters' => 500, 'is_active' => true]
        );

        foreach (array_slice($employees, 0, 6) as $emp) {
            for ($d = 3; $d >= 1; $d--) {
                $date = now()->subDays($d)->toDateString();
                Attendance::firstOrCreate(
                    ['employee_id' => $emp->id, 'attendance_date' => $date],
                    [
                        'clock_in' => "{$date} 08:25:00",
                        'clock_out' => "{$date} 17:15:00",
                        'clock_in_lat' => 9.00545,
                        'clock_in_lng' => 38.76359,
                        'attendance_location_id' => $hqLoc->id,
                        'verification_status' => 'verified_gps',
                        'ip_address' => '196.188.45.12',
                        'status' => 'present',
                        'working_hours' => 8.83,
                    ]
                );
            }
        }

        // 6. Leave Categories, Requests & Holidays
        $leaveCats = [
            ['name' => 'Annual Leave', 'code' => 'ANN', 'days_per_year' => 20, 'is_paid' => true],
            ['name' => 'Sick Leave', 'code' => 'SCK', 'days_per_year' => 15, 'is_paid' => true],
            ['name' => 'Maternity / Paternity Leave', 'code' => 'MAT', 'days_per_year' => 90, 'is_paid' => true],
            ['name' => 'Unpaid Leave', 'code' => 'UNP', 'days_per_year' => 30, 'is_paid' => false],
        ];
        $lcModels = [];
        foreach ($leaveCats as $lc) {
            $lcModels[$lc['code']] = LeaveCategory::firstOrCreate(['code' => $lc['code']], $lc);
        }

        LeaveRequest::firstOrCreate(
            ['employee_id' => $employees['EMP-008']->id, 'start_date' => now()->addDays(10)->toDateString()],
            [
                'leave_category_id' => $lcModels['ANN']->id,
                'end_date' => now()->addDays(13)->toDateString(),
                'days_count' => 4,
                'reason' => 'Family travel to Hawassa',
                'status' => 'pending',
            ]
        );

        $holidays = [
            ['name' => 'Ethiopian Christmas (Genna)', 'holiday_date' => '2027-01-07', 'type' => 'national'],
            ['name' => 'Timket (Epiphany)', 'holiday_date' => '2027-01-19', 'type' => 'national'],
            ['name' => 'Adwa Victory Day', 'holiday_date' => '2027-03-02', 'type' => 'national'],
            ['name' => 'AODC Annual Strategy Retreat', 'holiday_date' => '2026-12-15', 'type' => 'organizational'],
        ];
        foreach ($holidays as $h) {
            Holiday::firstOrCreate(['name' => $h['name'], 'holiday_date' => $h['holiday_date']], $h);
        }

        // 7. Configurable Payroll Rules (Ethiopian Tax Brackets + Pension + Allowances) & Sample Payroll
        $rules = [
            ['name' => 'Transport Allowance', 'code' => 'ALW_TRANSPORT', 'type' => 'allowance', 'calculation_type' => 'fixed', 'value' => 1200],
            ['name' => 'Housing Allowance', 'code' => 'ALW_HOUSING', 'type' => 'allowance', 'calculation_type' => 'percentage', 'value' => 10],
            ['name' => 'Employee Pension (7%)', 'code' => 'PENSION_EMP', 'type' => 'deduction', 'calculation_type' => 'percentage', 'value' => 7],
            ['name' => 'Employer Pension (11%)', 'code' => 'PENSION_ORG', 'type' => 'deduction', 'calculation_type' => 'percentage', 'value' => 11],
            ['name' => 'Tax Bracket 0% (0 - 600)', 'code' => 'TAX_B1', 'type' => 'tax_bracket', 'calculation_type' => 'bracket', 'value' => 0, 'min_amount' => 0, 'max_amount' => 600, 'notes' => '0'],
            ['name' => 'Tax Bracket 10% (601 - 1650)', 'code' => 'TAX_B2', 'type' => 'tax_bracket', 'calculation_type' => 'bracket', 'value' => 10, 'min_amount' => 600.01, 'max_amount' => 1650, 'notes' => '60'],
            ['name' => 'Tax Bracket 15% (1651 - 3200)', 'code' => 'TAX_B3', 'type' => 'tax_bracket', 'calculation_type' => 'bracket', 'value' => 15, 'min_amount' => 1650.01, 'max_amount' => 3200, 'notes' => '142.50'],
            ['name' => 'Tax Bracket 20% (3201 - 5250)', 'code' => 'TAX_B4', 'type' => 'tax_bracket', 'calculation_type' => 'bracket', 'value' => 20, 'min_amount' => 3200.01, 'max_amount' => 5250, 'notes' => '302.50'],
            ['name' => 'Tax Bracket 25% (5251 - 7800)', 'code' => 'TAX_B5', 'type' => 'tax_bracket', 'calculation_type' => 'bracket', 'value' => 25, 'min_amount' => 5250.01, 'max_amount' => 7800, 'notes' => '565'],
            ['name' => 'Tax Bracket 30% (7801 - 10900)', 'code' => 'TAX_B6', 'type' => 'tax_bracket', 'calculation_type' => 'bracket', 'value' => 30, 'min_amount' => 7800.01, 'max_amount' => 10900, 'notes' => '955'],
            ['name' => 'Tax Bracket 35% (10900+)', 'code' => 'TAX_B7', 'type' => 'tax_bracket', 'calculation_type' => 'bracket', 'value' => 35, 'min_amount' => 10900.01, 'max_amount' => null, 'notes' => '1500'],
        ];
        foreach ($rules as $r) {
            PayrollRule::firstOrCreate(['code' => $r['code']], $r);
        }

        // Employee Loan
        EmployeeLoan::firstOrCreate(
            ['loan_number' => 'LN-2026-001'],
            [
                'employee_id' => $employees['EMP-008']->id,
                'amount' => 24000,
                'interest_rate' => 5,
                'tenure_months' => 12,
                'monthly_installment' => 2100,
                'total_payable' => 25200,
                'amount_paid' => 0,
                'outstanding_balance' => 25200,
                'purpose' => 'Home solar backup system',
                'status' => 'active',
                'approved_by' => $users['hr_manager']->id,
                'approved_at' => now()->subDays(15),
                'start_date' => now()->startOfMonth()->toDateString(),
            ]
        );

        $period = PayrollPeriod::firstOrCreate(
            ['code' => 'PAY-2026-11'],
            [
                'name' => 'November 2026 Payroll',
                'start_date' => '2026-11-01',
                'end_date' => '2026-11-30',
                'status' => 'draft',
            ]
        );
        if ($period->status === 'draft') {
            app(PayrollService::class)->processPeriod($period, $users['hr_manager']);
        }

        PerformanceReview::firstOrCreate(
            ['employee_id' => $employees['EMP-008']->id, 'review_period' => 'Q4 2026'],
            [
                'reviewer_id' => $users['hr_manager']->id,
                'review_date' => now()->toDateString(),
                'objectives' => 'Maintain 99.9% campus IT uptime and support hybrid training events.',
                'rating' => 4.5,
                'strengths' => 'Proactive troubleshooting and rapid response during conferences.',
                'improvements' => 'Document network SOPs for junior staff.',
                'status' => 'submitted',
            ]
        );

        // 8. Buildings, Floors, Rooms, Beds
        $b1 = Building::firstOrCreate(['code' => 'BLD-A'], [
            'name' => 'Entoto Executive Residence',
            'address' => 'North Wing, Bole Campus',
            'description' => 'Executive suites and single/double guest rooms for conference delegates.',
            'total_floors' => 3,
        ]);
        $b2 = Building::firstOrCreate(['code' => 'BLD-B'], [
            'name' => 'Abay Training Dormitory',
            'address' => 'East Wing, Bole Campus',
            'description' => 'Modern shared and twin dormitories for multi-day training cohorts.',
            'total_floors' => 2,
        ]);

        $f1 = Floor::firstOrCreate(['building_id' => $b1->id, 'floor_number' => 1], ['name' => 'Ground Floor']);
        $f2 = Floor::firstOrCreate(['building_id' => $b1->id, 'floor_number' => 2], ['name' => 'Second Floor']);
        $f3 = Floor::firstOrCreate(['building_id' => $b2->id, 'floor_number' => 1], ['name' => 'Dormitory Floor 1']);

        $roomsSpec = [
            ['bld' => $b1, 'flr' => $f1, 'num' => '101', 'name' => 'Entoto Executive Suite', 'type' => 'executive', 'cap' => 2, 'price' => 4800, 'status' => 'occupied', 'img' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=900&q=80', 'amenities' => ['Wi-Fi', 'AC', 'Smart TV', 'Work Desk', 'Breakfast']],
            ['bld' => $b1, 'flr' => $f1, 'num' => '102', 'name' => 'Bole Deluxe Double', 'type' => 'double', 'cap' => 2, 'price' => 3200, 'status' => 'available', 'img' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=80', 'amenities' => ['Wi-Fi', 'AC', 'Private Bath', 'Coffee Maker']],
            ['bld' => $b1, 'flr' => $f2, 'num' => '201', 'name' => 'Addis Diplomatic Suite', 'type' => 'suite', 'cap' => 3, 'price' => 5500, 'status' => 'reserved', 'img' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=900&q=80', 'amenities' => ['Wi-Fi', 'AC', 'Lounge', 'Balcony', 'Breakfast']],
            ['bld' => $b1, 'flr' => $f2, 'num' => '202', 'name' => 'Sheger Standard Single', 'type' => 'single', 'cap' => 1, 'price' => 2200, 'status' => 'cleaning', 'img' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?auto=format&fit=crop&w=900&q=80', 'amenities' => ['Wi-Fi', 'Desk', 'Private Bath']],
            ['bld' => $b2, 'flr' => $f3, 'num' => 'D-101', 'name' => 'Abay Twin Room', 'type' => 'twin', 'cap' => 2, 'price' => 1800, 'status' => 'available', 'img' => 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?auto=format&fit=crop&w=900&q=80', 'amenities' => ['Wi-Fi', '2 Single Beds', 'Lockers', 'Study Desk']],
            ['bld' => $b2, 'flr' => $f3, 'num' => 'D-102', 'name' => 'Cohort Shared Dormitory', 'type' => 'dormitory', 'cap' => 4, 'price' => 950, 'status' => 'available', 'img' => 'https://images.unsplash.com/photo-1595526114035-0d45ed16cfbf?auto=format&fit=crop&w=900&q=80', 'amenities' => ['Wi-Fi', '4 Bunk Beds', 'Individual Lockers', 'Shared Lounge']],
        ];

        $rooms = [];
        foreach ($roomsSpec as $rm) {
            $room = Room::firstOrCreate(
                ['room_number' => $rm['num']],
                [
                    'building_id' => $rm['bld']->id,
                    'floor_id' => $rm['flr']->id,
                    'name' => $rm['name'],
                    'room_type' => $rm['type'],
                    'capacity' => $rm['cap'],
                    'price_per_night' => $rm['price'],
                    'status' => $rm['status'],
                    'amenities' => $rm['amenities'],
                    'description' => "Spacious {$rm['type']} accommodation in {$rm['bld']->name} equipped for organizational delegates and trainees.",
                    'image_path' => $rm['img'],
                    'is_published' => true,
                ]
            );
            $rooms[$rm['num']] = $room;
            for ($b = 1; $b <= $rm['cap']; $b++) {
                Bed::firstOrCreate(
                    ['room_id' => $room->id, 'bed_number' => "{$rm['num']}-B{$b}"],
                    ['status' => $rm['status'] === 'occupied' && $b === 1 ? 'occupied' : 'available']
                );
            }
        }

        // 9. Guests, Reservations & Cleaning Tasks
        $guest1 = Guest::firstOrCreate(
            ['guest_code' => 'GST-001'],
            [
                'user_id' => $users['guest']->id,
                'full_name' => 'Hanna Bekele',
                'email' => 'guest@ioms.demo',
                'phone' => '+251911000009',
                'organization' => 'Ethio Leadership Network',
                'nationality' => 'Ethiopian',
                'id_type' => 'National ID',
                'id_number' => 'ETH-AA-884920',
                'status' => 'vip',
            ]
        );
        $guest2 = Guest::firstOrCreate(
            ['guest_code' => 'GST-002'],
            [
                'full_name' => 'Dr. Solomon Desta',
                'email' => 'solomon.desta@example.org',
                'phone' => '+251911223344',
                'organization' => 'Horn Policy Institute',
                'nationality' => 'Ethiopian',
                'id_type' => 'Passport',
                'id_number' => 'EP9948210',
                'status' => 'active',
            ]
        );

        $res1 = Reservation::firstOrCreate(
            ['booking_reference' => 'RES-2026-101'],
            [
                'qr_token' => hash('sha256', 'RES-2026-101-DEMO-QR'),
                'guest_id' => $guest1->id,
                'room_id' => $rooms['101']->id,
                'booking_type' => 'online',
                'check_in_date' => now()->subDays(1)->toDateString(),
                'check_out_date' => now()->addDays(3)->toDateString(),
                'guests_count' => 1,
                'total_amount' => 19200,
                'paid_amount' => 19200,
                'status' => 'checked_in',
                'checked_in_at' => now()->subDay(),
                'checked_in_by' => $users['receptionist']->id,
            ]
        );

        $res2 = Reservation::firstOrCreate(
            ['booking_reference' => 'RES-2026-102'],
            [
                'qr_token' => hash('sha256', 'RES-2026-102-DEMO-QR'),
                'guest_id' => $guest2->id,
                'room_id' => $rooms['201']->id,
                'booking_type' => 'staff',
                'check_in_date' => now()->addDays(1)->toDateString(),
                'check_out_date' => now()->addDays(4)->toDateString(),
                'guests_count' => 2,
                'total_amount' => 16500,
                'paid_amount' => 5000,
                'status' => 'confirmed',
                'created_by' => $users['receptionist']->id,
                'approved_by' => $users['receptionist']->id,
            ]
        );

        CleaningTask::firstOrCreate(
            ['room_id' => $rooms['202']->id, 'status' => 'pending'],
            [
                'assigned_to' => $users['cleaner']->id,
                'requested_by' => $users['receptionist']->id,
                'priority' => 'high',
                'notes' => 'Full room turnover and linen sanitization after morning checkout.',
            ]
        );

        // 10. Facilities (Training & Meeting Rooms), Bookings, Training Programs & Events
        $fac1 = Facility::firstOrCreate(['code' => 'TR-01'], [
            'name' => 'Aksum Executive Training Hall',
            'type' => 'training_room',
            'building_id' => $b1->id,
            'capacity' => 45,
            'hourly_rate' => 1800,
            'daily_rate' => 12000,
            'equipment' => ['4K Projector', 'Dual Wireless Mics', 'Interactive Whiteboard', 'High-Speed Wi-Fi'],
            'status' => 'available',
            'description' => 'Flagship training auditorium for leadership workshops and executive seminars.',
        ]);
        $fac2 = Facility::firstOrCreate(['code' => 'MR-01'], [
            'name' => 'Lalibela Boardroom',
            'type' => 'meeting_room',
            'building_id' => $b1->id,
            'capacity' => 18,
            'hourly_rate' => 950,
            'daily_rate' => 6500,
            'equipment' => ['Video Conferencing', '75" Smart Display', 'Board Table'],
            'status' => 'available',
            'description' => 'Soundproof executive boardroom for strategic meetings and hybrid calls.',
        ]);
        $fac3 = Facility::firstOrCreate(['code' => 'MR-02'], [
            'name' => 'Gondar Syndicate Room',
            'type' => 'meeting_room',
            'building_id' => $b2->id,
            'capacity' => 12,
            'hourly_rate' => 650,
            'daily_rate' => 4500,
            'equipment' => ['Projector', 'Flipcharts', 'Wi-Fi'],
            'status' => 'available',
            'description' => 'Breakout and syndicate meeting room.',
        ]);

        FacilityBooking::firstOrCreate(
            ['booking_reference' => 'FB-2026-001'],
            [
                'facility_id' => $fac2->id,
                'title' => 'Q4 Executive Steering Committee',
                'purpose' => 'Quarterly operational review and budget alignment',
                'organizer_name' => 'Selamawit Tadesse',
                'organizer_user_id' => $users['management']->id,
                'start_datetime' => now()->addDays(1)->setTime(9, 0),
                'end_datetime' => now()->addDays(1)->setTime(12, 0),
                'participants_count' => 14,
                'setup_type' => 'Boardroom',
                'equipment_needed' => ['Video Conferencing', '75" Smart Display'],
                'agenda' => '1. Accommodation KPIs 2. Training Pipeline 3. Q1 Budget',
                'status' => 'approved',
                'approved_by' => $users['super_admin']->id,
            ]
        );

        $prog1 = TrainingProgram::firstOrCreate(
            ['code' => 'TRN-2026-01'],
            [
                'title' => 'Strategic Public Sector Leadership',
                'category' => 'Leadership & Governance',
                'description' => 'Intensive 5-day executive program on institutional transformation and service delivery.',
                'objectives' => 'Equip senior managers with modern governance, KPI, and change management tools.',
                'trainer_id' => $users['trainer']->id,
                'facility_id' => $fac1->id,
                'start_date' => now()->subDays(1)->toDateString(),
                'end_date' => now()->addDays(4)->toDateString(),
                'schedule_details' => '08:30 AM - 04:30 PM Daily',
                'max_participants' => 40,
                'fee' => 8500,
                'status' => 'active',
            ]
        );

        TrainingParticipant::firstOrCreate(
            ['training_program_id' => $prog1->id, 'participant_email' => 'guest@ioms.demo'],
            [
                'guest_id' => $guest1->id,
                'participant_name' => 'Hanna Bekele',
                'participant_phone' => '+251911000009',
                'organization' => 'Ethio Leadership Network',
                'attendance_status' => 'attended',
            ]
        );

        $event1 = Event::firstOrCreate(
            ['code' => 'EVT-2026-01'],
            [
                'title' => 'East Africa Organizational Excellence Summit',
                'category' => 'Conference',
                'description' => 'Annual summit bringing together HR, finance, and operations leaders across Ethiopia.',
                'organizer_name' => 'Abyssinia ODC',
                'organizer_id' => $users['management']->id,
                'facility_id' => $fac1->id,
                'venue_name' => 'Aksum Executive Training Hall',
                'start_datetime' => now()->addDays(7)->setTime(8, 30),
                'end_datetime' => now()->addDays(8)->setTime(17, 0),
                'expected_participants' => 45,
                'agenda' => 'Keynote, Panel Discussions, Networking Dinner',
                'status' => 'planned',
            ]
        );
        EventParticipant::firstOrCreate(
            ['event_id' => $event1->id, 'email' => 'solomon.desta@example.org'],
            ['name' => 'Dr. Solomon Desta', 'organization' => 'Horn Policy Institute', 'role' => 'Keynote Speaker', 'attendance_status' => 'confirmed']
        );

        // 11. Assets & QR Movements
        $catComp = AssetCategory::firstOrCreate(['code' => 'COMP'], ['name' => 'Computers & Laptops']);
        $catProj = AssetCategory::firstOrCreate(['code' => 'PROJ'], ['name' => 'Projectors & AV']);
        $catFurn = AssetCategory::firstOrCreate(['code' => 'FURN'], ['name' => 'Furniture & Chairs']);

        $asset1 = Asset::firstOrCreate(
            ['asset_code' => 'AST-COMP-001'],
            [
                'qr_token' => hash('sha256', 'AST-COMP-001-QR'),
                'name' => 'Dell Latitude 5540 Laptop',
                'asset_category_id' => $catComp->id,
                'serial_number' => 'DL5540-ET-9921',
                'quantity' => 1,
                'purchase_date' => '2025-06-15',
                'purchase_cost' => 92000,
                'condition' => 'good',
                'status' => 'assigned',
                'current_location' => 'IT & Operations Office',
                'assigned_employee_id' => $employees['EMP-008']->id,
            ]
        );
        $asset2 = Asset::firstOrCreate(
            ['asset_code' => 'AST-PROJ-001'],
            [
                'qr_token' => hash('sha256', 'AST-PROJ-001-QR'),
                'name' => 'Epson EB-L520U Laser Projector',
                'asset_category_id' => $catProj->id,
                'serial_number' => 'EP-L520-4410',
                'quantity' => 1,
                'purchase_date' => '2025-08-10',
                'purchase_cost' => 145000,
                'condition' => 'new',
                'status' => 'available',
                'current_location' => 'Aksum Executive Training Hall',
            ]
        );

        AssetMovement::firstOrCreate(
            ['asset_id' => $asset1->id, 'movement_type' => 'assign'],
            [
                'from_location' => 'Central Store',
                'to_location' => 'IT & Operations Office',
                'to_employee_id' => $employees['EMP-008']->id,
                'condition_at_movement' => 'good',
                'notes' => 'Initial assignment to IT & Operations Officer',
                'recorded_by' => $users['super_admin']->id,
                'moved_at' => now()->subMonths(2),
            ]
        );

        // 12. Finance: Quotations, Invoices, Payments, Transactions
        $quote = Quotation::firstOrCreate(
            ['quotation_number' => 'QT-2026-001'],
            [
                'customer_name' => 'Horn Policy Institute',
                'customer_email' => 'solomon.desta@example.org',
                'customer_phone' => '+251911223344',
                'customer_organization' => 'Horn Policy Institute',
                'guest_id' => $guest2->id,
                'issue_date' => now()->subDays(5)->toDateString(),
                'expiry_date' => now()->addDays(25)->toDateString(),
                'subtotal' => 45000,
                'discount_amount' => 0,
                'tax_rate' => 15,
                'tax_amount' => 6750,
                'total_amount' => 51750,
                'status' => 'approved',
                'notes' => '3-day executive workshop package including Aksum Hall and accommodation.',
                'created_by' => $users['finance_officer']->id,
                'approved_by' => $users['management']->id,
            ]
        );
        if ($quote->items()->count() === 0) {
            QuotationItem::create(['quotation_id' => $quote->id, 'description' => 'Aksum Executive Training Hall (3 Days)', 'quantity' => 3, 'unit_price' => 12000, 'total' => 36000]);
            QuotationItem::create(['quotation_id' => $quote->id, 'description' => 'Delegate Refreshment & Lunch Package', 'quantity' => 1, 'unit_price' => 9000, 'total' => 9000]);
        }

        if (! Invoice::where('invoice_number', 'INV-2026-001')->exists()) {
            $inv = Invoice::create([
                'invoice_number' => 'INV-2026-001',
                'reservation_id' => $res1->id,
                'guest_id' => $guest1->id,
                'customer_name' => 'Hanna Bekele',
                'customer_email' => 'guest@ioms.demo',
                'customer_phone' => '+251911000009',
                'customer_organization' => 'Ethio Leadership Network',
                'issue_date' => now()->subDay()->toDateString(),
                'due_date' => now()->addDays(7)->toDateString(),
                'subtotal' => 19200,
                'discount_amount' => 0,
                'tax_rate' => 0,
                'tax_amount' => 0,
                'total_amount' => 19200,
                'paid_amount' => 0,
                'outstanding_balance' => 19200,
                'status' => 'sent',
                'created_by' => $users['finance_officer']->id,
            ]);
            InvoiceItem::create(['invoice_id' => $inv->id, 'description' => 'Entoto Executive Suite (4 Nights)', 'quantity' => 4, 'unit_price' => 4800, 'total' => 19200]);

            app(FinanceService::class)->recordPayment([
                'invoice_id' => $inv->id,
                'reservation_id' => $res1->id,
                'payer_name' => 'Hanna Bekele',
                'amount' => 19200,
                'payment_method' => 'telebirr_demo',
                'payment_status' => 'successful',
            ], $users['finance_officer']);
        }

        // 13. Leads, Notifications, Messaging & Website Content
        Lead::firstOrCreate(
            ['reference_code' => 'LD-2026-001'],
            [
                'name' => 'Mekdes Yohannes',
                'email' => 'mekdes@globalngo.org',
                'phone' => '+251911556677',
                'organization' => 'Global Development NGO',
                'source' => 'website',
                'interest' => 'training',
                'status' => 'qualified',
                'assigned_to' => $users['receptionist']->id,
                'follow_up_date' => now()->addDays(2)->toDateString(),
                'message' => 'Looking to book Aksum Hall and 15 rooms for a 4-day NGO leadership retreat in December.',
            ]
        );

        SystemNotification::firstOrCreate(
            ['user_id' => $users['super_admin']->id, 'title' => 'IOMS Demo Environment Ready'],
            ['message' => 'All 12 operational modules are seeded and connected to MySQL.', 'type' => 'success', 'action_url' => '/dashboard']
        );

        if (Conversation::count() === 0) {
            $conv = Conversation::create(['subject' => 'Room 202 Turnover Coordination', 'type' => 'direct']);
            $conv->participants()->sync([$users['receptionist']->id, $users['cleaner']->id]);
            Message::create(['conversation_id' => $conv->id, 'sender_id' => $users['receptionist']->id, 'body' => 'Hi Meron, Room 202 just checked out. Please prioritize cleaning before 2:00 PM.']);
            Message::create(['conversation_id' => $conv->id, 'sender_id' => $users['cleaner']->id, 'body' => 'Received! I am starting on Room 202 now.']);
        }

        $cmsItems = [
            ['section' => 'hero', 'key' => 'hero_main', 'title' => 'Integrated Organization Management System', 'subtitle' => 'One Platform. Complete Operational Control.', 'body' => 'Accommodation. Booking. Training. HR. Attendance. Payroll. Assets. Events. Finance — unified for Abyssinia Organizational Development Center in Addis Ababa.'],
            ['section' => 'about', 'key' => 'about_main', 'title' => 'About Abyssinia Organizational Development Center', 'subtitle' => 'Excellence in Hospitality, Capacity Building & Operations', 'body' => 'Located in Bole, Addis Ababa, AODC provides executive accommodation, modern training halls, and institutional development programs powered by IOMS.'],
            ['section' => 'contact', 'key' => 'contact_main', 'title' => 'Get in Touch', 'subtitle' => 'Bole Sub-City, Addis Ababa, Ethiopia', 'body' => 'Phone: +251 11 667 8900 | Email: info@abyssinia-odc.demo'],
        ];
        foreach ($cmsItems as $c) {
            WebsiteContent::firstOrCreate(['key' => $c['key']], $c);
        }

        AuditLog::firstOrCreate(
            ['action' => 'system.seeded'],
            ['user_id' => $users['super_admin']->id, 'description' => 'Initial IOMS demonstration dataset seeded.', 'ip_address' => '127.0.0.1', 'created_at' => now()]
        );
    }
}
