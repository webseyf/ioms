@extends('layouts.app')
@section('title', 'Documents — IOMS')
@section('page-title', 'Centralized Document Storage')
@section('breadcrumbs', 'IOMS / Workspace / Documents')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-slate-100 font-bold text-sm text-[#142B4A]">Authorized Documents</div>
        <div class="divide-y divide-slate-100">
            @forelse($documents as $doc)
                <div class="p-4 flex items-center justify-between text-sm">
                    <div>
                        <div class="font-bold text-[#142B4A]">{{ $doc->title }}</div>
                        <div class="text-xs text-slate-500 uppercase">{{ $doc->category }} • {{ $doc->access_level }} • {{ number_format($doc->file_size / 1024, 1) }} KB</div>
                    </div>
                    <a href="{{ route('documents.download', $doc) }}" class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 rounded-lg text-xs font-semibold">Download</a>
                </div>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">No documents uploaded yet.</div>
            @endforelse
        </div>
        <div class="p-4 border-t border-slate-100">{{ $documents->links() }}</div>
    </div>

    <div class="lg:col-span-4 bg-white rounded-2xl border border-slate-200 p-5 shadow-sm h-fit">
        <h3 class="font-bold text-sm text-[#142B4A] mb-3">Upload Document</h3>
        <form method="POST" action="{{ route('documents.store') }}" enctype="multipart/form-data" class="space-y-3">
            @csrf
            <input type="text" name="title" required placeholder="Document Title" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm">
            <div class="grid grid-cols-2 gap-2">
                <select name="category" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <option value="organization">Organization</option><option value="employee">Employee</option><option value="guest">Guest</option><option value="training">Training</option><option value="event">Event</option><option value="finance">Finance</option>
                </select>
                <select name="access_level" class="px-3 py-2 rounded-xl border border-slate-300 text-sm">
                    <option value="staff">Staff</option><option value="public">Public</option><option value="restricted">Restricted</option><option value="private">Private</option>
                </select>
            </div>
            <input type="file" name="file" required class="w-full text-xs">
            <button type="submit" class="w-full py-2.5 bg-[#2563EB] text-white font-semibold rounded-xl text-xs">Upload File</button>
        </form>
    </div>
</div>
@endsection
