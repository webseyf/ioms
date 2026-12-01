@extends('layouts.app')
@section('title', 'Training Programs — IOMS')
@section('page-title', 'Training Lifecycle Management')
@section('breadcrumbs', 'IOMS / Operations / Training')

@section('content')
<div x-data="{ showModal: false }" class="space-y-6">
    <div class="flex justify-end">
        <button @click="showModal = true" class="px-4 py-2 bg-[#2563EB] text-white rounded-xl text-xs font-semibold">+ Create Training Program</button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($programs as $prog)
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-4">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-mono text-slate-400">{{ $prog->code }} • {{ $prog->category }}</span>
                        <h3 class="text-lg font-bold text-[#142B4A]">{{ $prog->title }}</h3>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 capitalize">{{ $prog->status }}</span>
                </div>
                <p class="text-xs text-slate-600">{{ $prog->description }}</p>
                <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-3 rounded-xl">
                    <div><strong>Trainer:</strong> {{ $prog->trainer?->name ?? 'TBA' }}</div>
                    <div><strong>Venue:</strong> {{ $prog->facility?->name ?? 'TBA' }}</div>
                    <div><strong>Dates:</strong> {{ $prog->start_date->format('M d') }} - {{ $prog->end_date->format('M d, Y') }}</div>
                    <div><strong>Enrolled:</strong> {{ $prog->participants->count() }} / {{ $prog->max_participants }}</div>
                </div>
                <form method="POST" action="{{ route('training.participants.store', $prog) }}" class="flex gap-2">
                    @csrf
                    <input type="text" name="participant_name" required placeholder="Enroll participant name..." class="flex-1 px-3 py-1.5 rounded-lg border border-slate-300 text-xs">
                    <button class="px-3 py-1.5 bg-[#142B4A] text-white rounded-lg text-xs font-semibold">Enroll</button>
                </form>
            </div>
        @endforeach
    </div>

    <div x-show="showModal" style="display:none" class="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
        <div @click.away="showModal = false" class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl">
            <h3 class="text-lg font-bold text-[#142B4A] mb-4">Create Training Program</h3>
            <form method="POST" action="{{ route('training.store') }}" class="space-y-3">
                @csrf
                <input type="text" name="title" required placeholder="Program Title" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <div class="grid grid-cols-2 gap-3">
                    <input type="text" name="category" required placeholder="Category" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <select name="trainer_id" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        @foreach($trainers as $t) <option value="{{ $t->id }}">{{ $t->name }}</option> @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <input type="date" name="start_date" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="date" name="end_date" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <div class="grid grid-cols-3 gap-2">
                    <select name="facility_id" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                        @foreach($facilities as $f) <option value="{{ $f->id }}">{{ $f->name }}</option> @endforeach
                    </select>
                    <input type="number" name="max_participants" value="30" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <input type="number" name="fee" value="5000" required class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                </div>
                <textarea name="description" rows="2" placeholder="Description..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showModal = false" class="px-4 py-2 text-sm text-slate-600">Cancel</button>
                    <button type="submit" class="px-5 py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-sm">Create Program</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
