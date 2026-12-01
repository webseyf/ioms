<?php

namespace App\Http\Controllers;

use App\Models\Bed;
use App\Models\Building;
use App\Models\CleaningTask;
use App\Models\Floor;
use App\Models\Room;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccommodationController extends Controller
{
    public function index(Request $request): View
    {
        $buildings = Building::with(['floors', 'rooms'])->get();
        $floors = Floor::with('building')->get();
        $rooms = Room::with(['building', 'floor', 'beds'])
            ->when($request->filled('building_id'), fn ($q) => $q->where('building_id', $request->building_id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('search'), fn ($q) => $q->where('room_number', 'like', "%{$request->search}%")->orWhere('name', 'like', "%{$request->search}%"))
            ->orderBy('room_number')
            ->get();

        $kanbanColumns = [
            'available' => 'Available',
            'reserved' => 'Reserved',
            'occupied' => 'Occupied',
            'checkout' => 'Checkout',
            'cleaning' => 'Cleaning',
            'maintenance' => 'Maintenance',
        ];

        return view('accommodation.index', compact('buildings', 'floors', 'rooms', 'kanbanColumns'));
    }

    public function storeBuilding(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:20', 'unique:buildings,code'],
            'address' => ['nullable', 'string', 'max:255'],
            'total_floors' => ['required', 'integer', 'min:1'],
        ]);

        $building = Building::create($data);
        Floor::create(['building_id' => $building->id, 'name' => 'Ground Floor', 'floor_number' => 1]);
        AuditService::log('building.created', $building, null, $building->toArray());

        return back()->with('success', "Building {$building->name} created.");
    }

    public function storeRoom(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'building_id' => ['required', 'exists:buildings,id'],
            'floor_id' => ['required', 'exists:floors,id'],
            'room_number' => ['required', 'string', 'max:30', 'unique:rooms,room_number'],
            'name' => ['required', 'string', 'max:255'],
            'room_type' => ['required', 'in:single,double,twin,dormitory,suite,executive'],
            'capacity' => ['required', 'integer', 'min:1', 'max:20'],
            'price_per_night' => ['required', 'numeric', 'min:0'],
            'amenities' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
        ]);

        $amenities = $data['amenities']
            ? array_values(array_filter(array_map('trim', explode(',', $data['amenities']))))
            : ['Wi-Fi'];

        $room = Room::create([
            'building_id' => $data['building_id'],
            'floor_id' => $data['floor_id'],
            'room_number' => $data['room_number'],
            'name' => $data['name'],
            'room_type' => $data['room_type'],
            'capacity' => $data['capacity'],
            'price_per_night' => $data['price_per_night'],
            'status' => 'available',
            'amenities' => $amenities,
            'description' => $data['description'] ?? null,
            'image_path' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?auto=format&fit=crop&w=900&q=80',
            'is_published' => true,
        ]);

        for ($i = 1; $i <= $room->capacity; $i++) {
            Bed::create(['room_id' => $room->id, 'bed_number' => "{$room->room_number}-B{$i}", 'status' => 'available']);
        }

        AuditService::log('room.created', $room, null, $room->toArray());

        return back()->with('success', "Room {$room->room_number} ({$room->name}) created with {$room->capacity} beds.");
    }

    public function updateStatus(Request $request, Room $room): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:available,reserved,occupied,checkout,cleaning,maintenance,out_of_service'],
        ]);

        $newStatus = $data['status'];

        // Business rule: prevent marking an actively occupied room as available without checkout/cleaning
        if ($room->status === 'occupied' && $newStatus === 'available') {
            $msg = 'Cannot mark an occupied room as available directly. Please check out the guest or move to cleaning first.';
            return $request->expectsJson()
                ? response()->json(['error' => $msg], 422)
                : back()->with('error', $msg);
        }

        $oldStatus = $room->status;
        $room->update(['status' => $newStatus]);

        if ($newStatus === 'cleaning') {
            CleaningTask::firstOrCreate(
                ['room_id' => $room->id, 'status' => 'pending'],
                ['requested_by' => auth()->id(), 'priority' => 'normal', 'notes' => 'Triggered from Room Status Board']
            );
        }

        AuditService::log('room.status_changed', $room, ['status' => $oldStatus], ['status' => $newStatus]);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'status' => $newStatus]);
        }

        return back()->with('success', "Room {$room->room_number} moved to {$newStatus}.");
    }
}
