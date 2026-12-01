@extends('layouts.public')
@section('title', 'Sign In — IOMS Demonstration')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
    <!-- Standard Login Card -->
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="mb-6">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-50 text-[#2563EB]">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i> Role-Based Portal Access
            </span>
            <h1 class="text-2xl font-bold text-[#142B4A] mt-3">Sign in to IOMS</h1>
            <p class="text-sm text-slate-500 mt-1">Access Abyssinia Organizational Development Center portals.</p>
        </div>

        <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100 outline-none text-sm"
                       placeholder="admin@ioms.demo">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input type="password" name="password" required
                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 focus:border-[#2563EB] focus:ring-2 focus:ring-blue-100 outline-none text-sm"
                       placeholder="••••••••">
            </div>
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300">
                    Remember me
                </label>
                <a href="{{ route('register') }}" class="text-[#2563EB] font-medium hover:underline">Register as Guest</a>
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#142B4A] hover:bg-[#1d3d69] text-white font-semibold rounded-xl text-sm shadow-sm">
                Sign In
            </button>
        </form>
    </div>

    <!-- One-Click Demonstration Role Switcher -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-lg font-bold text-[#142B4A]">Demonstration Role Accounts</h2>
                <p class="text-xs text-slate-500 mt-0.5">All demo accounts use password <code class="bg-slate-100 px-1.5 py-0.5 rounded font-mono">Demo@2026!</code> or click any role below for instant evaluation.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
            @php
                $demoRoles = [
                    ['email' => 'admin@ioms.demo', 'role' => 'Super Administrator', 'desc' => 'Full system, RBAC, audit & all modules', 'badge' => 'bg-indigo-50 text-indigo-700'],
                    ['email' => 'management@ioms.demo', 'role' => 'Management', 'desc' => 'Executive KPIs, analytics & approvals', 'badge' => 'bg-blue-50 text-blue-700'],
                    ['email' => 'hr@ioms.demo', 'role' => 'HR Manager', 'desc' => 'Employees, GPS attendance, payroll & loans', 'badge' => 'bg-emerald-50 text-emerald-700'],
                    ['email' => 'finance@ioms.demo', 'role' => 'Finance Officer', 'desc' => 'Quotations, invoices, payments & ledger', 'badge' => 'bg-amber-50 text-amber-700'],
                    ['email' => 'reception@ioms.demo', 'role' => 'Receptionist', 'desc' => 'Room Kanban, reservations & QR check-in', 'badge' => 'bg-cyan-50 text-cyan-700'],
                    ['email' => 'trainer@ioms.demo', 'role' => 'Trainer', 'desc' => 'Training programs, participants & rooms', 'badge' => 'bg-purple-50 text-purple-700'],
                    ['email' => 'cleaner@ioms.demo', 'role' => 'Cleaner', 'desc' => 'Housekeeping tasks & room readiness', 'badge' => 'bg-teal-50 text-teal-700'],
                    ['email' => 'employee@ioms.demo', 'role' => 'Employee', 'desc' => 'Self-service GPS clock-in, leave & payslips', 'badge' => 'bg-slate-100 text-slate-700'],
                    ['email' => 'guest@ioms.demo', 'role' => 'Guest', 'desc' => 'Bookings, QR pass & payment status', 'badge' => 'bg-rose-50 text-rose-700'],
                ];
            @endphp
            @foreach($demoRoles as $dr)
                <form method="POST" action="{{ route('demo.login') }}" class="m-0">
                    @csrf
                    <input type="hidden" name="email" value="{{ $dr['email'] }}">
                    <button type="submit" class="w-full text-left p-3.5 rounded-xl border border-slate-200 hover:border-[#2563EB] hover:bg-blue-50/30 transition group">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold px-2 py-0.5 rounded-md {{ $dr['badge'] }}">{{ $dr['role'] }}</span>
                            <span class="text-xs text-[#2563EB] font-medium opacity-0 group-hover:opacity-100 transition">Launch &rarr;</span>
                        </div>
                        <div class="text-xs font-mono text-slate-700 mt-2">{{ $dr['email'] }}</div>
                        <div class="text-[11px] text-slate-500 mt-0.5">{{ $dr['desc'] }}</div>
                    </button>
                </form>
            @endforeach
        </div>
    </div>
</div>
@endsection
