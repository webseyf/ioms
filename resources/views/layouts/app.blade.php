<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IOMS Portal')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; background-color: #F5F7FA; color: #0F172A; }
        @media print { .no-print { display: none !important; } body { background: #fff; } }
    </style>
</head>
<body x-data="{ sidebarOpen: false, sidebarCollapsed: false }" class="min-h-screen flex">
    @php
        $user = auth()->user();
        $unreadCount = $user ? \App\Models\SystemNotification::where('user_id', $user->id)->whereNull('read_at')->count() : 0;
        $recentNotifications = $user ? \App\Models\SystemNotification::where('user_id', $user->id)->latest()->take(5)->get() : collect();
    @endphp

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden no-print" style="display:none"></div>

    <!-- Sidebar -->
    <aside :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', sidebarCollapsed ? 'lg:w-20' : 'lg:w-64']"
           class="fixed lg:static inset-y-0 left-0 z-50 w-64 bg-[#142B4A] text-slate-200 flex flex-col transition-all duration-200 shrink-0 no-print">
        <div class="h-16 px-4 flex items-center justify-between border-b border-white/10">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 overflow-hidden">
                <div class="w-9 h-9 rounded-lg bg-[#2563EB] text-white flex items-center justify-center font-bold shrink-0">IO</div>
                <div x-show="!sidebarCollapsed" class="truncate">
                    <div class="font-bold text-white text-sm leading-tight">IOMS Enterprise</div>
                    <div class="text-[11px] text-slate-400 truncate">Abyssinia ODC</div>
                </div>
            </a>
            <button @click="sidebarCollapsed = !sidebarCollapsed" class="hidden lg:block p-1.5 rounded-lg hover:bg-white/10 text-slate-400">
                <i data-lucide="panel-left-close" class="w-4 h-4"></i>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
            @if($user->hasAnyRole(['super_admin', 'admin', 'management']))
                <a href="{{ route('dashboard.management') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('dashboard.management') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                    <i data-lucide="layout-dashboard" class="w-4 h-4 shrink-0"></i>
                    <span x-show="!sidebarCollapsed">Management Hub</span>
                </a>
            @endif

            @if($user->hasPermission('accommodation.view') || $user->hasPermission('reservations.view') || $user->hasPermission('cleaning.view'))
                <div x-show="!sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Accommodation</div>
                @if($user->hasPermission('accommodation.view'))
                    <a href="{{ route('accommodation.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('accommodation.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="building-2" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Rooms &amp; Kanban</span>
                    </a>
                @endif
                @if($user->hasPermission('reservations.view'))
                    <a href="{{ route('reservations.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('reservations.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="calendar-check" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Reservations &amp; QR</span>
                    </a>
                    <a href="{{ route('guests.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('guests.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Guest Profiles</span>
                    </a>
                @endif
                @if($user->hasPermission('cleaning.view'))
                    <a href="{{ route('cleaning.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('cleaning.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="sparkles" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Cleaning Ops</span>
                    </a>
                @endif
            @endif

            @if($user->hasPermission('hr.view') || $user->hasPermission('attendance.view') || $user->hasPermission('payroll.view'))
                <div x-show="!sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">HR &amp; Workforce</div>
                @if($user->hasPermission('hr.view'))
                    <a href="{{ route('hr.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('hr.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="id-card" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Employees &amp; HR</span>
                    </a>
                @endif
                @if($user->hasPermission('attendance.view'))
                    <a href="{{ route('attendance.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('attendance.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="map-pin" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">GPS Attendance</span>
                    </a>
                @endif
                @if($user->hasPermission('leave.view'))
                    <a href="{{ route('leave.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('leave.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="calendar-off" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Leave &amp; Holidays</span>
                    </a>
                @endif
                @if($user->hasPermission('payroll.view'))
                    <a href="{{ route('payroll.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('payroll.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="wallet" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Payroll &amp; Loans</span>
                    </a>
                @endif
            @endif

            @if($user->hasPermission('training.view') || $user->hasPermission('facilities.view') || $user->hasPermission('events.view') || $user->hasPermission('assets.view'))
                <div x-show="!sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Operations</div>
                @if($user->hasPermission('training.view'))
                    <a href="{{ route('training.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('training.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="graduation-cap" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Training Programs</span>
                    </a>
                @endif
                @if($user->hasPermission('facilities.view'))
                    <a href="{{ route('facilities.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('facilities.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="presentation" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Meeting &amp; Training Rooms</span>
                    </a>
                @endif
                @if($user->hasPermission('events.view'))
                    <a href="{{ route('events.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('events.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="sparkles" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Events Portal</span>
                    </a>
                @endif
                @if($user->hasPermission('assets.view'))
                    <a href="{{ route('assets.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('assets.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="qr-code" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Assets &amp; QR Track</span>
                    </a>
                @endif
            @endif

            @if($user->hasPermission('finance.view') || $user->hasPermission('leads.view') || $user->hasPermission('reports.view'))
                <div x-show="!sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Finance &amp; Growth</div>
                @if($user->hasPermission('finance.view'))
                    <a href="{{ route('finance.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('finance.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="receipt" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Quotes, Invoices &amp; Pay</span>
                    </a>
                @endif
                @if($user->hasPermission('leads.view'))
                    <a href="{{ route('leads.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('leads.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="kanban" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Leads Pipeline</span>
                    </a>
                @endif
                @if($user->hasPermission('reports.view'))
                    <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('reports.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                        <i data-lucide="bar-chart-3" class="w-4 h-4 shrink-0"></i>
                        <span x-show="!sidebarCollapsed">Reports &amp; Exports</span>
                    </a>
                @endif
            @endif

            <div x-show="!sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Personal &amp; Workspace</div>
            @if($user->employee)
                <a href="{{ route('employee-portal.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('employee-portal.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                    <i data-lucide="user-check" class="w-4 h-4 shrink-0"></i>
                    <span x-show="!sidebarCollapsed">Employee Portal</span>
                </a>
            @endif
            @if($user->hasRole('guest') || $user->guest)
                <a href="{{ route('guest-portal.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('guest-portal.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                    <i data-lucide="bed-double" class="w-4 h-4 shrink-0"></i>
                    <span x-show="!sidebarCollapsed">Guest Portal</span>
                </a>
            @endif
            <a href="{{ route('messages.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('messages.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                <i data-lucide="message-square" class="w-4 h-4 shrink-0"></i>
                <span x-show="!sidebarCollapsed">Internal Messages</span>
            </a>
            <a href="{{ route('documents.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('documents.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                <i data-lucide="folder-open" class="w-4 h-4 shrink-0"></i>
                <span x-show="!sidebarCollapsed">Documents</span>
            </a>

            @if($user->hasPermission('users.view') || $user->hasPermission('security.view') || $user->hasPermission('cms.view'))
                <div x-show="!sidebarCollapsed" class="pt-3 pb-1 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Administration</div>
                <a href="{{ route('admin.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.*') ? 'bg-[#2563EB] text-white' : 'hover:bg-white/10 text-slate-300' }}">
                    <i data-lucide="shield-check" class="w-4 h-4 shrink-0"></i>
                    <span x-show="!sidebarCollapsed">Users, RBAC &amp; Audit</span>
                </a>
            @endif
        </nav>

        <div class="p-3 border-t border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-[#2563EB] text-white flex items-center justify-center font-semibold text-xs shrink-0">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div x-show="!sidebarCollapsed" class="min-w-0 flex-1">
                    <div class="text-xs font-semibold text-white truncate">{{ $user->name }}</div>
                    <div class="text-[11px] text-slate-400 truncate">{{ $user->primaryRoleName() }}</div>
                </div>
                <form method="POST" action="{{ route('logout') }}" x-show="!sidebarCollapsed">
                    @csrf
                    <button type="submit" title="Sign Out" class="p-1.5 rounded-lg hover:bg-white/10 text-slate-400 hover:text-white">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Column -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Top Navigation -->
        <header class="h-16 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-30 no-print">
            <div class="flex items-center gap-3 min-w-0">
                <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-lg hover:bg-slate-100 text-slate-600">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-[#142B4A] truncate">@yield('page-title', 'Dashboard')</h1>
                    <div class="text-xs text-slate-500 hidden sm:block">@yield('breadcrumbs', 'IOMS / Workspace')</div>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <form action="{{ route('search.global') }}" method="GET" class="hidden md:flex items-center relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3"></i>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Search rooms, staff, guests, assets..."
                           class="pl-9 pr-3 py-1.5 w-64 text-sm bg-slate-100 border border-transparent focus:border-[#2563EB] focus:bg-white rounded-lg outline-none">
                </form>

                <span class="hidden xl:inline-block text-xs text-slate-500 bg-slate-100 px-2.5 py-1.5 rounded-lg">
                    {{ now()->format('D, M j, Y') }}
                </span>

                <!-- Notifications -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="relative p-2 rounded-lg hover:bg-slate-100 text-slate-600">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        @if($unreadCount > 0)
                            <span class="absolute top-1 right-1 w-4 h-4 rounded-full bg-red-500 text-white text-[10px] font-bold flex items-center justify-center">{{ $unreadCount }}</span>
                        @endif
                    </button>
                    <div x-show="open" @click.away="open = false" style="display:none"
                         class="absolute right-0 mt-2 w-80 bg-white rounded-xl shadow-lg border border-slate-200 z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="font-semibold text-sm text-[#142B4A]">Notifications</span>
                            <form method="POST" action="{{ route('notifications.read-all') }}">
                                @csrf
                                <button class="text-xs text-[#2563EB] hover:underline">Mark all read</button>
                            </form>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            @forelse($recentNotifications as $n)
                                <div class="px-4 py-3 text-xs {{ $n->read_at ? 'bg-white' : 'bg-blue-50/50' }}">
                                    <div class="font-semibold text-slate-800">{{ $n->title }}</div>
                                    <div class="text-slate-600 mt-0.5">{{ $n->message }}</div>
                                    <div class="text-slate-400 mt-1">{{ $n->created_at->diffForHumans() }}</div>
                                </div>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">No notifications yet.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <a href="{{ route('home') }}" title="Public Website" class="p-2 rounded-lg hover:bg-slate-100 text-slate-600">
                    <i data-lucide="globe" class="w-5 h-5"></i>
                </a>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 space-y-6">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm flex items-center gap-2 no-print">
                    <i data-lucide="check-circle-2" class="w-4 h-4 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm flex items-center gap-2 no-print">
                    <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl text-sm no-print">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>
