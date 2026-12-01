<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetCategory;
use App\Models\AssetMovement;
use App\Models\Employee;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $assets = Asset::with(['category', 'assignedEmployee'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', "%{$request->search}%")->orWhere('asset_code', 'like', "%{$request->search}%"))
            ->latest()
            ->paginate(15);

        $categories = AssetCategory::all();
        $employees = Employee::where('employment_status', 'active')->orderBy('first_name')->get();

        return view('assets.index', compact('assets', 'categories', 'employees'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'asset_category_id' => ['required', 'exists:asset_categories,id'],
            'serial_number' => ['nullable', 'string', 'max:80'],
            'purchase_cost' => ['required', 'numeric', 'min:0'],
            'condition' => ['required', 'in:new,good,fair,poor,damaged'],
            'current_location' => ['required', 'string', 'max:255'],
        ]);

        $code = 'AST-'.strtoupper(Str::random(6));
        $asset = Asset::create([
            ...$data,
            'asset_code' => $code,
            'qr_token' => hash('sha256', $code.'|'.Str::uuid()->toString()),
            'quantity' => 1,
            'status' => 'available',
            'purchase_date' => now()->toDateString(),
        ]);

        AuditService::log('asset.created', $asset);

        return back()->with('success', "Asset {$asset->asset_code} registered with QR code.");
    }

    public function qrLookup(Request $request): View
    {
        $token = trim((string) $request->input('token', ''));
        $asset = $token !== ''
            ? Asset::with(['category', 'assignedEmployee', 'movements.toEmployee', 'movements.recorder'])
                ->where('qr_token', $token)
                ->orWhere('asset_code', $token)
                ->first()
            : null;
        $employees = Employee::where('employment_status', 'active')->orderBy('first_name')->get();

        return view('assets.qr-scanner', compact('asset', 'token', 'employees'));
    }

    public function recordMovement(Request $request, Asset $asset): RedirectResponse
    {
        $data = $request->validate([
            'movement_type' => ['required', 'in:assign,transfer,return,maintenance,audit'],
            'to_location' => ['required', 'string', 'max:255'],
            'to_employee_id' => ['nullable', 'exists:employees,id'],
            'condition_at_movement' => ['required', 'in:new,good,fair,poor,damaged'],
            'notes' => ['nullable', 'string'],
        ]);

        AssetMovement::create([
            'asset_id' => $asset->id,
            'movement_type' => $data['movement_type'],
            'from_location' => $asset->current_location,
            'to_location' => $data['to_location'],
            'from_employee_id' => $asset->assigned_employee_id,
            'to_employee_id' => $data['to_employee_id'] ?? null,
            'condition_at_movement' => $data['condition_at_movement'],
            'notes' => $data['notes'] ?? null,
            'recorded_by' => auth()->id(),
            'moved_at' => now(),
        ]);

        $newStatus = match ($data['movement_type']) {
            'assign', 'transfer' => 'assigned',
            'return' => 'available',
            'maintenance' => 'maintenance',
            default => $asset->status,
        };

        $asset->update([
            'current_location' => $data['to_location'],
            'assigned_employee_id' => $data['movement_type'] === 'return' ? null : ($data['to_employee_id'] ?? $asset->assigned_employee_id),
            'condition' => $data['condition_at_movement'],
            'status' => $newStatus,
        ]);

        AuditService::log('asset.movement', $asset, null, $data);

        return back()->with('success', "Asset movement ({$data['movement_type']}) recorded for {$asset->asset_code}.");
    }
}
