<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function index(): View
    {
        $leads = Lead::with('assignee')->latest()->get();
        $staff = User::whereHas('roles', fn ($q) => $q->whereNotIn('slug', ['guest', 'cleaner']))->get();
        $statuses = ['new', 'contacted', 'qualified', 'proposal_sent', 'converted', 'lost'];

        return view('leads.index', compact('leads', 'staff', 'statuses'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'organization' => ['nullable', 'string', 'max:255'],
            'source' => ['required', 'in:website,walk_in,phone,email,vip'],
            'interest' => ['required', 'in:accommodation,training,meeting_room,event,general'],
            'message' => ['nullable', 'string'],
        ]);

        $lead = Lead::create([
            ...$data,
            'reference_code' => 'LD-'.strtoupper(Str::random(6)),
            'status' => 'new',
            'assigned_to' => auth()->id(),
        ]);

        AuditService::log('lead.created', $lead);

        return back()->with('success', "Lead {$lead->reference_code} added.");
    }

    public function updateStatus(Request $request, Lead $lead): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:new,contacted,qualified,proposal_sent,converted,lost'],
            'internal_notes' => ['nullable', 'string'],
        ]);

        $lead->update($data);
        AuditService::log('lead.updated', $lead);

        return back()->with('success', "Lead {$lead->reference_code} updated to {$data['status']}.");
    }
}
