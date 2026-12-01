<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Event;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\SalaryRecord;
use App\Models\TrainingProgram;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());

        $accommodation = [
            'total_rooms' => Room::count(),
            'occupied' => Room::where('status', 'occupied')->count(),
            'reservations_count' => Reservation::whereBetween('check_in_date', [$from, $to])->count(),
            'reservations_revenue' => Reservation::whereBetween('check_in_date', [$from, $to])->sum('total_amount'),
        ];

        $hr = [
            'employees' => Employee::where('employment_status', 'active')->count(),
            'attendance_records' => Attendance::whereBetween('attendance_date', [$from, $to])->count(),
            'payroll_net' => SalaryRecord::sum('net_salary'),
        ];

        $finance = [
            'invoiced' => Invoice::whereBetween('issue_date', [$from, $to])->sum('total_amount'),
            'collected' => Payment::where('payment_status', 'successful')->sum('amount'),
            'outstanding' => Invoice::sum('outstanding_balance'),
        ];

        $operations = [
            'trainings' => TrainingProgram::count(),
            'events' => Event::count(),
            'assets' => Asset::count(),
            'asset_value' => Asset::sum('purchase_cost'),
        ];

        return view('reports.index', compact('from', 'to', 'accommodation', 'hr', 'finance', 'operations'));
    }

    public function exportCsv(Request $request): Response
    {
        $type = $request->input('type', 'reservations');
        $lines = [];

        if ($type === 'reservations') {
            $lines[] = 'Reference,Guest,Room,Check-In,Check-Out,Total (ETB),Status';
            foreach (Reservation::with(['guest', 'room'])->latest()->get() as $r) {
                $lines[] = implode(',', [
                    $r->booking_reference,
                    '"'.str_replace('"', '""', $r->guest?->full_name ?? '').'"',
                    $r->room?->room_number,
                    $r->check_in_date->toDateString(),
                    $r->check_out_date->toDateString(),
                    $r->total_amount,
                    $r->status,
                ]);
            }
        } elseif ($type === 'finance') {
            $lines[] = 'Invoice,Customer,Total (ETB),Paid (ETB),Outstanding (ETB),Status';
            foreach (Invoice::latest()->get() as $inv) {
                $lines[] = implode(',', [
                    $inv->invoice_number,
                    '"'.str_replace('"', '""', $inv->customer_name).'"',
                    $inv->total_amount,
                    $inv->paid_amount,
                    $inv->outstanding_balance,
                    $inv->status,
                ]);
            }
        } else {
            $lines[] = 'Code,Name,Department,Position,Basic Salary (ETB),Status';
            foreach (Employee::with(['department', 'position'])->get() as $e) {
                $lines[] = implode(',', [
                    $e->employee_code,
                    '"'.str_replace('"', '""', $e->full_name).'"',
                    '"'.str_replace('"', '""', $e->department?->name ?? '').'"',
                    '"'.str_replace('"', '""', $e->position?->title ?? '').'"',
                    $e->basic_salary,
                    $e->employment_status,
                ]);
            }
        }

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"ioms-{$type}-report.csv\"",
        ]);
    }
}
