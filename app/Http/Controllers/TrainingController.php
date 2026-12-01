<?php

namespace App\Http\Controllers;

use App\Models\Facility;
use App\Models\TrainingParticipant;
use App\Models\TrainingProgram;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TrainingController extends Controller
{
    public function index(): View
    {
        $programs = TrainingProgram::with(['trainer', 'facility', 'participants'])->latest()->get();
        $trainers = User::whereHas('roles', fn ($q) => $q->whereIn('slug', ['trainer', 'training_manager']))->get();
        $facilities = Facility::where('type', 'training_room')->get();

        return view('training.index', compact('programs', 'trainers', 'facilities'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'trainer_id' => ['nullable', 'exists:users,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'max_participants' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        $program = TrainingProgram::create([
            ...$data,
            'code' => 'TRN-'.date('Y').'-'.strtoupper(Str::random(4)),
            'status' => $data['start_date'] <= now()->toDateString() ? 'active' : 'upcoming',
        ]);

        AuditService::log('training.created', $program);

        return back()->with('success', "Training program {$program->title} created.");
    }

    public function addParticipant(Request $request, TrainingProgram $program): RedirectResponse
    {
        $data = $request->validate([
            'participant_name' => ['required', 'string', 'max:255'],
            'participant_email' => ['nullable', 'email'],
            'participant_phone' => ['nullable', 'string', 'max:30'],
            'organization' => ['nullable', 'string', 'max:255'],
        ]);

        TrainingParticipant::create([
            'training_program_id' => $program->id,
            ...$data,
            'attendance_status' => 'registered',
        ]);

        return back()->with('success', "Participant {$data['participant_name']} enrolled.");
    }
}
