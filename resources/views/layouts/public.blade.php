<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IOMS — Abyssinia Organizational Development Center')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background-color: #F5F7FA; color: #0F172A; }
    </style>
</head>
<body class="antialiased">
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#142B4A] text-white flex items-center justify-center font-bold text-lg shadow-sm">
                    IO
                </div>
                <div>
                    <div class="font-bold text-[#142B4A] leading-tight">IOMS</div>
                    <div class="text-[11px] text-slate-500">Abyssinia ODC • Addis Ababa</div>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}#accommodation" class="hover:text-[#142B4A]">Accommodation</a>
                <a href="{{ route('home') }}#facilities" class="hover:text-[#142B4A]">Training &amp; Meetings</a>
                <a href="{{ route('home') }}#lookbook" class="hover:text-[#142B4A]">Interactive Lookbook</a>
                <a href="{{ route('home') }}#events" class="hover:text-[#142B4A]">Events</a>
                <a href="{{ route('home') }}#contact" class="hover:text-[#142B4A]">Contact</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="{{ route('public.rooms') }}" class="hidden sm:inline-flex px-3.5 py-2 text-sm font-medium text-[#142B4A] hover:bg-slate-100 rounded-lg">Book a Room</a>
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="px-4 py-2 text-sm font-semibold bg-[#2563EB] text-white rounded-lg hover:bg-blue-700 shadow-sm">
                        Open Portal
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold bg-[#142B4A] text-white rounded-lg hover:bg-[#1e3d68] shadow-sm">
                        Explore System
                    </a>
                @endauth
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#142B4A] text-slate-300 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-2.5 text-white font-bold text-lg mb-3">
                    <span class="w-8 h-8 rounded-lg bg-[#2563EB] flex items-center justify-center text-sm">IO</span>
                    Abyssinia Organizational Development Center
                </div>
                <p class="text-sm text-slate-400 max-w-md">
                    Integrated Organization Management System (IOMS) — One Platform. Complete Operational Control. Demonstration environment for Addis Ababa, Ethiopia.
                </p>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Quick Links</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('public.rooms') }}" class="hover:text-white">Online Room Booking</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white">Staff &amp; Demo Login</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-white">Guest Registration</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold text-sm mb-3">Contact (Demo)</h4>
                <p class="text-sm text-slate-400">Bole Sub-City, Woreda 03<br>Addis Ababa, Ethiopia<br>+251 11 667 8900<br>info@abyssinia-odc.demo</p>
            </div>
        </div>
        <div class="border-t border-slate-700/60 py-4 text-center text-xs text-slate-400">
            &copy; {{ date('Y') }} IOMS Demonstration Platform • Abyssinia Organizational Development Center (Sample Data)
        </div>
    </footer>

    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>
