@extends('layouts.app')
@section('title', 'Cleaning Operations — IOMS')
@section('page-title', 'Housekeeping & Cleaning Dashboard')
@section('breadcrumbs', 'IOMS / Accommodation / Cleaning')

@section('content')
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
    <div class="bg-white p-4 rounded-2xl border border-slate-200"><div class="text-xs text-slate-500">Pending</div><div class="text-2xl font-bold text-[#142B4A]">{{ $counts['pending'] }}</div></div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200"><div class="text-xs text-slate-500">In Progress</div><div class="text-2xl font-bold text-[#2563EB]">{{ $counts['in_progress'] }}</div></div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200"><div class="text-xs text-slate-500">High Priority</div><div class="text-2xl font-bold text-rose-600">{{ $counts['high_priority'] }}</div></div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200"><div class="text-xs text-slate-500">Completed</div><div class="text-2xl font-bold text-emerald-600">{{ $counts['completed'] }}</div></div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 font-bold text-sm text-[#142B4A]">Cleaning Queue</div>
        <div class="divide-y divide-slate-100">
            @foreach($tasks as $task)
                <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-[#142B4A]">Room {{ $task->room->room_number }}</span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold uppercase {{ in_array($task->priority, ['high','urgent']) ? 'bg-red-50 text-red-700' : 'bg-slate-100 text-slate-600' }}">{{ $task->priority }}</span>
                            <span class="px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-[#2563EB] capitalize">{{ str_replace('_', ' ', $task->status) }}</span>
                        </div>
                        <div class="text-xs text-slate-500 mt-1">{{ $task->notes }} • Assigned: {{ $task->assignee?->name ?? 'Unassigned' }}</div>
                    </div>
                    <div class="flex gap-2">
                        @if($task->status === 'pending')
                            <form method="POST" action="{{ route('cleaning.status', $task) }}">
                                @csrf <input type="hidden" name="status" value="in_progress">
                                <button class="px-3 py-1.5 bg-[#2563EB] text-white rounded-lg text-xs font-semibold">Start</button>
                            </form>
                        @endif
                        @if(in_array($task->status, ['pending', 'in_progress']))
                            <form method="POST" action="{{ route('cleaning.status', $task) }}">
                                @csrf <input type="hidden" name="status" value="completed">
                                <button class="px-3 py-1.5 bg-emerald-600 text-white rounded-lg text-xs font-semibold">Mark Ready</button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    @if(auth()->user()->hasPermission('cleaning.create'))
        <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
            <h3 class="font-bold text-sm text-[#142B4A] mb-3">Create Cleaning Request</h3>
            <form method="POST" action="{{ route('cleaning.store') }}" class="space-y-3">
                @csrf
                <select name="room_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    @foreach($rooms as $rm) <option value="{{ $rm->id }}">Room {{ $rm->room_number }} — {{ $rm->name }}</option> @endforeach
                </select>
                <select name="assigned_to" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <option value="">Assign Cleaner (Optional)</option>
                    @foreach($cleaners as $c) <option value="{{ $c->id }}">{{ $c->name }}</option> @endforeach
                </select>
                <select name="priority" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <option value="normal">Normal</option>
                    <option value="high">High</option>
                    <option value="urgent">Urgent</option>
                </select>
                <textarea name="notes" rows="2" placeholder="Instructions..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                <button type="submit" class="w-full py-2.5 bg-[#142B4A] text-white font-semibold rounded-xl text-xs">Dispatch Cleaning Task</button>
            </form>
        </div>
    @endif
</div>
@endsection
