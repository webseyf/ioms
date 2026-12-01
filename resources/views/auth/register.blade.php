@extends('layouts.public')
@section('title', 'Guest Registration — IOMS')

@section('content')
<div class="max-w-lg mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8">
        <h1 class="text-2xl font-bold text-[#142B4A]">Guest Registration</h1>
        <p class="text-sm text-slate-500 mt-1">Create a guest account to manage bookings, view QR passes, and track payments.</p>

        <form method="POST" action="{{ route('register.post') }}" class="space-y-4 mt-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm" placeholder="+2519...">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Organization (Optional)</label>
                <input type="text" name="organization" value="{{ old('organization') }}" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <input type="password" name="password" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm">
                </div>
            </div>
            <button type="submit" class="w-full py-2.5 bg-[#2563EB] hover:bg-blue-700 text-white font-semibold rounded-xl text-sm">
                Create Guest Account
            </button>
        </form>
    </div>
</div>
@endsection
