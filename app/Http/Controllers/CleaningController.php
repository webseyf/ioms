<?php

namespace App\Http\Controllers;

use App\Models\CleaningTask;
use App\Models\Room;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CleaningController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $isCleanerOnly = $user->hasRole('cleaner') && ! $user->hasAnyRole(['super_admin', 'admin', 'accommodation_manager', 'receptionist']);

        $tasks = CleaningTask::with(['room.building', 'assignee'])
            ->when($isCleanerOnly, fn ($q) => $q->where(fn ($sq) => $sq->where('assigned_to', $user->id)->orWhereNull('assigned_to')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'normal', 'low')")
            ->latest()
            ->paginate(15);

        $rooms = Room::orderBy('room_number')->get();
        $cleaners = User::whereHas('roles', fn ($q) => $q->where('slug', 'cleaner'))->get();

        $counts = [
            'pending' => CleaningTask::where('status', 'pending')->count(),
            'in_progress' => CleaningTask::where('status', 'in_progress')->count(),
            'high_priority' => CleaningTask::whereIn('priority', ['high', 'urgent'])->where('status', '!=', 'completed')->count(),
            'completed' => CleaningTask::where('status', 'completed')->count(),
        ];

        return view('cleaning.index', compact('tasks', 'rooms', 'cleaners', 'counts'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'priority' => ['required', 'in:low,normal,high,urgent'],
            'notes' => ['nullable', 'string'],
        ]);

        $task = CleaningTask::create([
            'room_id' => $data['room_id'],
            'assigned_to' => $data['assigned_to'] ?? null,
            'requested_by' => auth()->id(),
            'priority' => $data['priority'],
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        $task->room->update(['status' => 'cleaning']);
        AuditService::log('cleaning.requested', $task);

        return back()->with('success', "Cleaning task created for Room {$task->room->room_number}.");
    }

    public function updateStatus(Request $request, CleaningTask $task): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,in_progress,completed,verified'],
        ]);

        $updates = ['status' => $data['status']];
        if ($data['status'] === 'in_progress') {
            $updates['started_at'] = now();
            $updates['assigned_to'] = $task->assigned_to ?? auth()->id();
        }
        if (in_array($data['status'], ['completed', 'verified'], true)) {
            $updates['completed_at'] = now();
            if ($task->room->status === 'cleaning') {
                $task->room->update(['status' => 'available']);
            }
        }

        $task->update($updates);
        AuditService::log('cleaning.updated', $task, null, $updates);

        return back()->with('success', "Cleaning task for Room {$task->room->room_number} updated to {$data['status']}.");
    }
}
