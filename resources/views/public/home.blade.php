@extends('layouts.public')
@section('title', 'IOMS — Integrated Organization Management System | Abyssinia ODC')

@section('content')
<!-- Hero Section -->
<section class="relative bg-[#142B4A] text-white overflow-hidden">
    <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_top_right,_#2563EB,_transparent_60%)]"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-medium text-blue-200">
                <i data-lucide="layers" class="w-3.5 h-3.5"></i>
                Abyssinia Organizational Development Center • Addis Ababa
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                {{ $contents['hero_main']->title ?? 'Integrated Organization Management System' }}
            </h1>
            <p class="text-base sm:text-lg text-blue-100 font-medium">
                Accommodation. Booking. Training. HR. Attendance. Payroll. Assets. Events. Finance.
            </p>
            <p class="text-sm sm:text-base text-slate-300 max-w-2xl">
                <strong class="text-white">{{ $contents['hero_main']->subtitle ?? 'One Platform. Complete Operational Control.' }}</strong>
                {{ $contents['hero_main']->body ?? '' }}
            </p>
            <div class="flex flex-wrap gap-3 pt-2">
                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-[#2563EB] hover:bg-blue-500 text-white font-semibold rounded-xl shadow-lg transition">
                    <span>Explore System</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('public.rooms') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white/10 hover:bg-white/20 border border-white/20 text-white font-semibold rounded-xl transition">
                    <i data-lucide="calendar-search" class="w-4 h-4"></i>
                    <span>Search &amp; Book Rooms</span>
                </a>
            </div>
        </div>

        <!-- Quick Availability Search Card -->
        <div class="lg:col-span-5 bg-white text-slate-900 rounded-2xl p-6 shadow-2xl border border-slate-200">
            <h2 class="text-lg font-bold text-[#142B4A]">Check Room Availability</h2>
            <p class="text-xs text-slate-500 mt-0.5 mb-4">Real-time availability backed by our double-booking prevention engine.</p>
            <form action="{{ route('public.rooms') }}" method="GET" class="space-y-3.5">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Check-in</label>
                        <input type="date" name="check_in" value="{{ now()->addDay()->toDateString() }}" min="{{ now()->toDateString() }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Check-out</label>
                        <input type="date" name="check_out" value="{{ now()->addDays(3)->toDateString() }}" min="{{ now()->addDay()->toDateString() }}"
                               class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Room Type</label>
                        <select name="room_type" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                            <option value="">All Types</option>
                            <option value="executive">Executive Suite</option>
                            <option value="suite">Suite</option>
                            <option value="double">Deluxe Double</option>
                            <option value="single">Standard Single</option>
                            <option value="twin">Twin Room</option>
                            <option value="dormitory">Dormitory</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Guests</label>
                        <input type="number" name="guests" value="1" min="1" max="6" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    </div>
                </div>
                <button type="submit" class="w-full py-2.5 bg-[#142B4A] hover:bg-[#1c3b64] text-white font-semibold rounded-xl text-sm">
                    Search Available Rooms
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Accommodation Showcase -->
<section id="accommodation" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8 gap-4">
        <div>
            <span class="text-xs font-bold uppercase tracking-wider text-[#2563EB]">Accommodation &amp; Dormitories</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#142B4A] mt-1">Executive Suites &amp; Training Dormitories</h2>
        </div>
        <a href="{{ route('public.rooms') }}" class="text-sm font-semibold text-[#2563EB] hover:underline">View all rooms &amp; book &rarr;</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($rooms as $room)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                <div class="h-48 bg-slate-200 relative overflow-hidden">
                    <img src="{{ $room->image_path }}" alt="{{ $room->name }}" class="w-full h-full object-cover">
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-lg text-xs font-semibold bg-white/95 text-[#142B4A] capitalize">
                        {{ $room->room_type }}
                    </span>
                    <span class="absolute top-3 right-3 px-2.5 py-1 rounded-lg text-xs font-semibold {{ $room->status === 'available' ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white' }} capitalize">
                        {{ str_replace('_', ' ', $room->status) }}
                    </span>
                </div>
                <div class="p-5 flex-1 flex flex-col justify-between">
                    <div>
                        <div class="text-xs text-slate-500">{{ $room->building->name }} • Room {{ $room->room_number }}</div>
                        <h3 class="text-lg font-bold text-[#142B4A] mt-0.5">{{ $room->name }}</h3>
                        <p class="text-xs text-slate-600 mt-2 line-clamp-2">{{ $room->description }}</p>
                        <div class="flex flex-wrap gap-1.5 mt-3">
                            @foreach(array_slice($room->amenities ?? [], 0, 4) as $am)
                                <span class="px-2 py-0.5 bg-slate-100 text-slate-600 rounded text-[11px]">{{ $am }}</span>
                            @endforeach
                        </div>
                    </div>
                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <span class="text-lg font-bold text-[#142B4A]">{{ number_format($room->price_per_night) }} ETB</span>
                            <span class="text-xs text-slate-500">/ night</span>
                        </div>
                        <a href="{{ route('public.rooms', ['room_type' => $room->room_type]) }}" class="px-3.5 py-2 bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-semibold rounded-lg">
                            Reserve
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<!-- Interactive Campus Lookbook -->
<section id="lookbook" class="bg-white border-y border-slate-200 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ selected: 'suite' }">
        <div class="mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-[#2563EB]">Interactive Lookbook</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-[#142B4A] mt-1">Explore Campus Facilities &amp; Packages</h2>
            <p class="text-sm text-slate-500 mt-1">Click any hotspot on the campus preview to inspect pricing, equipment, and instant booking options.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-7 relative rounded-2xl overflow-hidden border border-slate-200 shadow-sm h-80 sm:h-96">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80" alt="Campus Lookbook" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-slate-900/20"></div>

                <button @click="selected = 'suite'" style="top: 28%; left: 24%;"
                        :class="selected === 'suite' ? 'bg-[#2563EB] scale-110' : 'bg-[#142B4A]'"
                        class="absolute w-9 h-9 rounded-full text-white font-bold text-xs shadow-lg border-2 border-white flex items-center justify-center transition">1</button>
                <button @click="selected = 'training'" style="top: 52%; left: 55%;"
                        :class="selected === 'training' ? 'bg-[#2563EB] scale-110' : 'bg-[#142B4A]'"
                        class="absolute w-9 h-9 rounded-full text-white font-bold text-xs shadow-lg border-2 border-white flex items-center justify-center transition">2</button>
                <button @click="selected = 'boardroom'" style="top: 68%; left: 78%;"
                        :class="selected === 'boardroom' ? 'bg-[#2563EB] scale-110' : 'bg-[#142B4A]'"
                        class="absolute w-9 h-9 rounded-full text-white font-bold text-xs shadow-lg border-2 border-white flex items-center justify-center transition">3</button>
            </div>

            <div class="lg:col-span-5 space-y-4">
                <div x-show="selected === 'suite'" class="p-6 rounded-2xl bg-[#F5F7FA] border border-slate-200">
                    <span class="text-xs font-semibold text-[#2563EB]">Hotspot 1 • Residence</span>
                    <h3 class="text-xl font-bold text-[#142B4A] mt-1">Entoto Executive Suite</h3>
                    <p class="text-sm text-slate-600 mt-2">Designed for visiting executives and keynote speakers with high-speed Wi-Fi, ergonomic workspace, and complimentary breakfast.</p>
                    <div class="mt-4 text-lg font-bold text-[#142B4A]">4,800 ETB <span class="text-xs font-normal text-slate-500">/ night</span></div>
                    <a href="{{ route('public.rooms', ['room_type' => 'executive']) }}" class="mt-4 inline-block px-4 py-2 bg-[#2563EB] text-white text-xs font-semibold rounded-lg">Book This Suite</a>
                </div>
                <div x-show="selected === 'training'" style="display:none" class="p-6 rounded-2xl bg-[#F5F7FA] border border-slate-200">
                    <span class="text-xs font-semibold text-[#2563EB]">Hotspot 2 • Capacity Building</span>
                    <h3 class="text-xl font-bold text-[#142B4A] mt-1">Aksum Executive Training Hall</h3>
                    <p class="text-sm text-slate-600 mt-2">45-seat auditorium with 4K projection, dual wireless mics, interactive whiteboards, and full catering support.</p>
                    <div class="mt-4 text-lg font-bold text-[#142B4A]">12,000 ETB <span class="text-xs font-normal text-slate-500">/ day</span></div>
                    <a href="#contact" class="mt-4 inline-block px-4 py-2 bg-[#2563EB] text-white text-xs font-semibold rounded-lg">Request Training Quote</a>
                </div>
                <div x-show="selected === 'boardroom'" style="display:none" class="p-6 rounded-2xl bg-[#F5F7FA] border border-slate-200">
                    <span class="text-xs font-semibold text-[#2563EB]">Hotspot 3 • Governance</span>
                    <h3 class="text-xl font-bold text-[#142B4A] mt-1">Lalibela Executive Boardroom</h3>
                    <p class="text-sm text-slate-600 mt-2">18-person soundproof boardroom with hybrid video conferencing and 75-inch smart display.</p>
                    <div class="mt-4 text-lg font-bold text-[#142B4A]">950 ETB <span class="text-xs font-normal text-slate-500">/ hour</span></div>
                    <a href="#contact" class="mt-4 inline-block px-4 py-2 bg-[#2563EB] text-white text-xs font-semibold rounded-lg">Inquire Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Training, Facilities & Events -->
<section id="facilities" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid grid-cols-1 lg:grid-cols-2 gap-10">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-[#2563EB]">Training &amp; Meeting Rooms</span>
        <h2 class="text-2xl font-bold text-[#142B4A] mt-1 mb-6">Modern Facilities &amp; Active Programs</h2>
        <div class="space-y-4">
            @foreach($facilities as $fac)
                <div class="bg-white p-5 rounded-2xl border border-slate-200 flex items-center justify-between gap-4">
                    <div>
                        <div class="text-xs font-semibold text-[#2563EB] uppercase">{{ str_replace('_', ' ', $fac->type) }} • Cap: {{ $fac->capacity }}</div>
                        <h3 class="font-bold text-[#142B4A]">{{ $fac->name }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $fac->description }}</p>
                    </div>
                    <div class="text-right shrink-0">
                        <div class="font-bold text-[#142B4A] text-sm">{{ number_format($fac->daily_rate) }} ETB</div>
                        <div class="text-[11px] text-slate-400">per day</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div id="events">
        <span class="text-xs font-bold uppercase tracking-wider text-[#2563EB]">Upcoming Events &amp; Cohorts</span>
        <h2 class="text-2xl font-bold text-[#142B4A] mt-1 mb-6">Conferences &amp; Executive Workshops</h2>
        <div class="space-y-4">
            @foreach($events as $ev)
                <div class="bg-white p-5 rounded-2xl border border-slate-200">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $ev->start_datetime->format('M d, Y • H:i') }}</span>
                        <span class="px-2 py-0.5 rounded bg-blue-50 text-[#2563EB] font-semibold">{{ $ev->category ?? 'Event' }}</span>
                    </div>
                    <h3 class="font-bold text-[#142B4A] mt-1">{{ $ev->title }}</h3>
                    <p class="text-xs text-slate-600 mt-1">{{ $ev->description }}</p>
                </div>
            @endforeach
            @foreach($trainings as $tr)
                <div class="bg-white p-5 rounded-2xl border border-slate-200">
                    <div class="flex items-center justify-between text-xs text-slate-500">
                        <span>{{ $tr->start_date->format('M d') }} – {{ $tr->end_date->format('M d, Y') }}</span>
                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold">Training • {{ number_format($tr->fee) }} ETB</span>
                    </div>
                    <h3 class="font-bold text-[#142B4A] mt-1">{{ $tr->title }}</h3>
                    <p class="text-xs text-slate-600 mt-1">{{ $tr->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Contact & Inquiry Form -->
<section id="contact" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-5 space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-[#2563EB]">Inquiries &amp; Group Bookings</span>
            <h2 class="text-2xl font-bold text-[#142B4A]">{{ $contents['contact_main']->title ?? 'Contact Abyssinia ODC' }}</h2>
            <p class="text-sm text-slate-600">Submit an inquiry for group accommodation, training hall reservations, corporate events, or custom quotations. Every inquiry flows directly into our Leads Pipeline.</p>
            <div class="text-sm text-slate-700 space-y-2 pt-2">
                <div><strong>Address:</strong> Bole Sub-City, Woreda 03, Addis Ababa</div>
                <div><strong>Phone:</strong> +251 11 667 8900</div>
                <div><strong>Email:</strong> info@abyssinia-odc.demo</div>
            </div>
        </div>
        <div class="lg:col-span-7">
            <form method="POST" action="{{ route('public.inquiry') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                @csrf
                <input type="text" name="name" required placeholder="Your Full Name" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <input type="email" name="email" required placeholder="Email Address" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <input type="text" name="phone" placeholder="Phone (+251...)" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <input type="text" name="organization" placeholder="Organization / Institution" class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                <select name="interest" class="sm:col-span-2 px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                    <option value="accommodation">Accommodation / Group Dormitory</option>
                    <option value="training">Training Program / Hall</option>
                    <option value="meeting_room">Meeting / Boardroom</option>
                    <option value="event">Conference / Event</option>
                    <option value="general">General Inquiry</option>
                </select>
                <textarea name="message" rows="3" required placeholder="Describe your dates, group size, or requirements..." class="sm:col-span-2 px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm"></textarea>
                <div class="sm:col-span-2">
                    <button type="submit" class="px-6 py-2.5 bg-[#142B4A] hover:bg-[#1e3d68] text-white font-semibold rounded-xl text-sm">
                        Submit Inquiry
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection
