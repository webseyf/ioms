@extends('layouts.app')
@section('title', 'Accommodation & Kanban — IOMS')
@section('page-title', 'Accommodation & Room Status Board')
@section('breadcrumbs', 'IOMS / Accommodation / Rooms & Kanban')

@section('content')
<div x-data="{ tab: 'kanban', showRoomModal: false, showBuildingModal: false }" class="space-y-6">
    <!-- Top Actions & Filters -->
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap items-center justify-between gap-4 shadow-sm">
        <div class="flex items-center gap-2">
            <button @click="tab = 'kanban'" :class="tab === 'kanban' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Kanban Board</button>
            <button @click="tab = 'list'" :class="tab === 'list' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Rooms &amp; Beds List</button>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button @click="showBuildingModal = true" class="px-3.5 py-2 border border-slate-300 text-slate-700 rounded-xl text-xs font-semibold hover:bg-slate-50">+ New Building</button>
            <button @click="showRoomModal = true" class="px-3.5 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold hover:bg-blue-700">+ New Room</button>
        </div>
    </div>

    <!-- Kanban Board -->
    <div x-show="tab === 'kanban'" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-6 gap-4">
        @foreach($kanbanColumns as $colKey => $colLabel)
            @php $colRooms = $rooms->where('status', $colKey); @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-3 flex flex-col min-h-[340px]"
                 @dragover.prevent
                 @drop.prevent="const id = $event.dataTransfer.getData('room_id'); if(id) { document.getElementById('move-room-'+id).value='{{ $colKey }}'; document.getElementById('form-room-'+id).submit(); }">
                <div class="flex items-center justify-between pb-2 mb-3 border-b border-slate-100">
                    <span class="text-xs font-bold text-[#142B4A] uppercase">{{ $colLabel }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700">{{ $colRooms->count() }}</span>
                </div>
                <div class="space-y-2.5 flex-1">
                    @foreach($colRooms as $rm)
                        <div draggable="true" @dragstart="$event.dataTransfer.setData('room_id', '{{ $rm->id }}')"
                             class="p-3 rounded-xl bg-[#F5F7FA] border border-slate-200 cursor-move hover:border-[#2563EB] transition">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-xs text-[#142B4A]">Room {{ $rm->room_number }}</span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-white border border-slate-200 capitalize">{{ $rm->room_type }}</span>
                            </div>
                            <div class="text-xs text-slate-600 mt-1 truncate">{{ $rm->name }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">{{ $rm->beds->count() }} beds • {{ number_format($rm->price_per_night) }} ETB</div>
                            <form id="form-room-{{ $rm->id }}" method="POST" action="{{ route('accommodation.rooms.status', $rm) }}" class="mt-2">
                                @csrf
                                <select id="move-room-{{ $rm->id }}" name="status" onchange="this.form.submit()" class="w-full text-[11px] px-2 py-1 rounded-lg border border-slate-300 bg-white">
                                    @foreach($kanbanColumns as $k => $lbl)
                                        <option value="{{ $k }}" @selected($rm->status === $k)>Move &rarr; {{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>

    <!-- Rooms Table -->
    <div x-show="tab === 'list'" style="display:none" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">Room</th>
                        <th class="px-4 py-3">Building / Floor</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Capacity / Beds</th>
                        <th class="px-4 py-3">Rate (ETB)</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($rooms as $rm)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold text-[#142B4A]">{{ $rm->room_number }} — {{ $rm->name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $rm->building->name }} ({{ $rm->floor->name }})</td>
                            <td class="px-4 py-3 capitalize">{{ $rm->room_type }}</td>
                            <td class="px-4 py-3">{{ $rm->capacity }} guests ({{ $rm->beds->count() }} beds)</td>
                            <td class="px-4 py-3 font-semibold">{{ number_format($rm->price_per_night, 2) }}</td>
                            <td class="px-4 py-3"><span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB] capitalize">{{ $rm->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- New Room Modal -->
    <div x-show="showRoomModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showRoomModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Create Room &amp; Beds</h3>
            <form method="POST" action="{{ route('accommodation.rooms.store') }}" class="space-y-3">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <select name="building_id" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        @foreach($buildings as $b) <option value="{{ $b->id }}">{{ $b->name }}</option> @endforeach
                    </select>
                    <select name="floor_id" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        @foreach($floors as $f) <option value="{{ $f->id }}">{{ $f->building->code }} — {{ $f->name }}</option> @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="room_number" required placeholder="Room No (e.g. 305)" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="text" name="name" required placeholder="Room Name" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <select name="room_type" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        <option value="single">Single</option>
                        <option value="double">Double</option>
                        <option value="twin">Twin</option>
                        <option value="dormitory">Dormitory</option>
                        <option value="suite">Suite</option>
                        <option value="executive">Executive</option>
                    </select>
                    <input type="number" name="capacity" value="2" min="1" required placeholder="Capacity" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="price_per_night" value="2500" min="0" required placeholder="Price ETB" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <input type="text" name="amenities" placeholder="Amenities (comma-separated: Wi-Fi, AC, Desk)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showRoomModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Save Room</button>
                </div>
            </form>
        </div>
    </div>

    <!-- New Building Modal -->
    <div x-show="showBuildingModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showBuildingModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Add Building</h3>
            <form method="POST" action="{{ route('accommodation.buildings.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" required placeholder="Building Name" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="code" required placeholder="Code (BLD-C)" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="total_floors" value="2" min="1" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <input type="text" name="address" placeholder="Campus Wing / Address" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showBuildingModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#142B4A] text-white font-semibold rounded-xl text-sm">Save Building</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
