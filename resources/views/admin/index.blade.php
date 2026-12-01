@extends('layouts.app')
@section('title', 'Admin, RBAC & Audit — IOMS')
@section('page-title', 'System Administration, RBAC & Security')
@section('breadcrumbs', 'IOMS / Administration')

@section('content')
<div x-data="{ tab: 'users', showUserModal: false }" class="space-y-6">
    <div class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-wrap justify-between gap-4 shadow-sm">
        <div class="flex flex-wrap gap-2">
            <button @click="tab = 'users'" :class="tab === 'users' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Users &amp; Roles</button>
            <button @click="tab = 'audit'" :class="tab === 'audit' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Audit Logs</button>
            <button @click="tab = 'security'" :class="tab === 'security' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Login &amp; IP Security</button>
            <button @click="tab = 'cms'" :class="tab === 'cms' ? 'bg-[#142B4A] text-white' : 'bg-slate-100 text-slate-700'" class="px-3.5 py-2 rounded-xl text-xs font-semibold">Website CMS</button>
        </div>
        <button @click="showUserModal = true" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ Create User</button>
    </div>

    <!-- Users & Roles -->
    <div x-show="tab === 'users'" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b">
                    <tr><th class="px-4 py-3">User</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Last Login / IP</th><th class="px-4 py-3">Status</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($users as $u)
                        <tr>
                            <td class="px-4 py-3 font-semibold text-[#142B4A]">{{ $u->name }}<div class="text-xs font-normal text-slate-500">{{ $u->email }}</div></td>
                            <td class="px-4 py-3 text-xs">{{ $u->primaryRoleName() }}</td>
                            <td class="px-4 py-3 text-xs text-slate-500">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}<br>{{ $u->last_login_ip }}</td>
                            <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs bg-emerald-50 text-emerald-700 uppercase">{{ $u->status }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-2">
            <h3 class="font-bold text-sm text-[#142B4A]">Configured Roles ({{ $roles->count() }})</h3>
            @foreach($roles as $r)
                <div class="p-2.5 rounded-xl bg-slate-50 flex justify-between text-xs">
                    <span class="font-semibold text-[#142B4A]">{{ $r->name }}</span>
                    <span class="text-slate-500">{{ $r->users_count }} users • {{ $r->permissions_count }} perms</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Audit Logs -->
    <div x-show="tab === 'audit'" style="display:none" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Time</th><th class="px-4 py-3">User</th><th class="px-4 py-3">Action</th><th class="px-4 py-3">IP</th><th class="px-4 py-3">Description</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($auditLogs as $log)
                    <tr>
                        <td class="px-4 py-2.5 text-slate-500">{{ $log->created_at?->format('M d H:i:s') }}</td>
                        <td class="px-4 py-2.5 font-semibold">{{ $log->user?->name ?? 'System' }}</td>
                        <td class="px-4 py-2.5 font-mono text-[#2563EB]">{{ $log->action }}</td>
                        <td class="px-4 py-2.5">{{ $log->ip_address }}</td>
                        <td class="px-4 py-2.5">{{ $log->description }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Security / Login History -->
    <div x-show="tab === 'security'" style="display:none" class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <table class="w-full text-xs text-left">
            <thead class="bg-slate-50 uppercase text-slate-500 border-b">
                <tr><th class="px-4 py-3">Time</th><th class="px-4 py-3">Email</th><th class="px-4 py-3">IP Address</th><th class="px-4 py-3">Status</th><th class="px-4 py-3">Alert</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($loginHistories as $lh)
                    <tr>
                        <td class="px-4 py-2.5">{{ $lh->created_at?->format('M d H:i:s') }}</td>
                        <td class="px-4 py-2.5 font-semibold">{{ $lh->email }}</td>
                        <td class="px-4 py-2.5">{{ $lh->ip_address }}</td>
                        <td class="px-4 py-2.5 uppercase">{{ $lh->status }}</td>
                        <td class="px-4 py-2.5">@if($lh->is_suspicious)<span class="px-2 py-0.5 rounded bg-red-100 text-red-700 font-bold">SUSPICIOUS</span>@else OK @endif</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Website CMS -->
    <div x-show="tab === 'cms'" style="display:none" class="space-y-4">
        @foreach($cmsContents as $c)
            <form method="POST" action="{{ route('admin.cms.update', $c) }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm space-y-3">
                @csrf
                <div class="text-xs font-bold uppercase text-[#2563EB]">Section: {{ $c->key }}</div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <input type="text" name="title" value="{{ $c->title }}" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="text" name="subtitle" value="{{ $c->subtitle }}" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <textarea name="body" rows="2" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">{{ $c->body }}</textarea>
                <button type="submit" class="px-4 py-2 bg-[#142B4A] text-white rounded-xl text-xs font-semibold">Save Content</button>
            </form>
        @endforeach
    </div>

    <!-- Create User Modal -->
    <div x-show="showUserModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showUserModal = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Create System User</h3>
            <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="name" required placeholder="Full Name" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <input type="email" name="email" required placeholder="Email" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <select name="role_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach($roles as $r) <option value="{{ $r->id }}">{{ $r->name }}</option> @endforeach
                </select>
                <input type="password" name="password" required placeholder="Password (min 8 chars)" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showUserModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Create User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
