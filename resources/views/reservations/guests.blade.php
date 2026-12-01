@extends('layouts.app')
@section('title', 'Guest Profiles — IOMS')
@section('page-title', 'Guest Management')
@section('breadcrumbs', 'IOMS / Accommodation / Guests')

@section('content')
<div x-data="{ showModal: false }" class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap justify-between gap-4 shadow-sm">
        <form method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search guest name or email..." class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <button class="px-4 py-2 bg-slate-100 rounded-xl text-xs font-semibold">Search</button>
        </form>
        <button @click="showModal = true" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ Register Guest</button>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Code</th>
                    <th class="px-4 py-3">Full Name</th>
                    <th class="px-4 py-3">Contact</th>
                    <th class="px-4 py-3">Organization</th>
                    <th class="px-4 py-3">ID Info</th>
                    <th class="px-4 py-3">Bookings</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($guests as $g)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs">{{ $g->guest_code }}</td>
                        <td class="px-4 py-3 font-semibold text-[#142B4A]">{{ $g->full_name }}</td>
                        <td class="px-4 py-3 text-xs">{{ $g->email }}<br>{{ $g->phone }}</td>
                        <td class="px-4 py-3 text-xs">{{ $g->organization ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs">{{ $g->id_type }} {{ $g->id_number }}</td>
                        <td class="px-4 py-3 font-semibold">{{ $g->reservations_count }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 uppercase">{{ $g->status }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4 border-t border-slate-100">{{ $guests->links() }}</div>
    </div>

    <div x-show="showModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Register New Guest</h3>
            <form method="POST" action="{{ route('guests.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="full_name" required placeholder="Full Name" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <input type="email" name="email" placeholder="Email" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="text" name="phone" placeholder="Phone" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <input type="text" name="organization" placeholder="Organization" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="id_type" placeholder="ID Type (Passport/National)" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="text" name="id_number" placeholder="ID Number" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <select name="status" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <option value="active">Active</option>
                    <option value="vip">VIP</option>
                </select>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Save Guest</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
