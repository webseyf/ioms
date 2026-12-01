@extends('layouts.public')
@section('title', 'Book Accommodation — IOMS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ bookingRoom: null }">
    <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-sm">
        <h1 class="text-2xl font-bold text-[#142B4A]">Accommodation &amp; Availability Search</h1>
        <form action="{{ route('public.rooms') }}" method="GET" class="mt-4 grid grid-cols-1 sm:grid-cols-5 gap-3 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Check-in</label>
                <input type="date" name="check_in" value="{{ $checkIn }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Check-out</label>
                <input type="date" name="check_out" value="{{ $checkOut }}" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Room Type</label>
                <select name="room_type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <option value="">All Types</option>
                    @foreach(['executive','suite','double','single','twin','dormitory'] as $t)
                        <option value="{{ $t }}" @selected($type === $t)>{{ ucfirst($t) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Guests</label>
                <input type="number" name="guests" value="{{ $guests }}" min="1" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            </div>
            <button type="submit" class="px-4 py-2.5 bg-[#142B4A] text-white font-semibold rounded-xl text-sm">Check Availability</button>
        </form>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($rooms as $room)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm flex flex-col">
                <img src="{{ $room->image_path }}" alt="{{ $room->name }}" class="h-44 w-full object-cover">
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>Room {{ $room->room_number }} • {{ $room->building->name }}</span>
                            <span class="px-2 py-0.5 rounded font-semibold {{ $room->is_available_for_dates ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                {{ $room->is_available_for_dates ? 'Available' : 'Booked / Unavailable' }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-[#142B4A] mt-1">{{ $room->name }}</h3>
                        <p class="text-xs text-slate-600 mt-1">Capacity: {{ $room->capacity }} guests • {{ ucfirst($room->room_type) }}</p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div class="font-bold text-[#142B4A]">{{ number_format($room->price_per_night) }} ETB <span class="text-xs font-normal text-slate-500">/ night</span></div>
                        @if($room->is_available_for_dates)
                            <button @click="bookingRoom = {{ Js::from(['id' => $room->id, 'name' => $room->name, 'price' => $room->price_per_night, 'capacity' => $room->capacity]) }}"
                                    class="px-4 py-2 bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-semibold rounded-lg">
                                Book Now
                            </button>
                        @else
                            <button disabled class="px-4 py-2 bg-slate-200 text-slate-500 text-xs font-semibold rounded-lg cursor-not-allowed">Unavailable</button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl p-10 text-center text-slate-500 border border-slate-200">
                No rooms match your filter criteria.
            </div>
        @endforelse
    </div>

    <!-- Booking Modal -->
    <div x-show="bookingRoom" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="bookingRoom = null" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-bold text-[#142B4A]" x-text="'Reserve: ' + (bookingRoom?.name || '')"></h3>
                <button @click="bookingRoom = null" class="text-slate-400 hover:text-slate-600">&times;</button>
            </div>
            <form method="POST" action="{{ route('public.book') }}" class="space-y-3">
                @csrf
                <input type="hidden" name="room_id" :value="bookingRoom?.id">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Check-in</label>
                        <input type="date" name="check_in_date" value="{{ $checkIn }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Check-out</label>
                        <input type="date" name="check_out_date" value="{{ $checkOut }}" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="full_name" value="{{ auth()->user()?->name }}" required placeholder="Guest Full Name" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="email" name="email" value="{{ auth()->user()?->email }}" required placeholder="Email Address" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="phone" value="{{ auth()->user()?->phone }}" required placeholder="Phone (+251...)" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="guests_count" value="{{ $guests }}" min="1" :max="bookingRoom?.capacity" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <input type="text" name="organization" placeholder="Organization (Optional)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <textarea name="special_requests" rows="2" placeholder="Special requests..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="bookingRoom = null" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-xl">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Confirm Reservation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
