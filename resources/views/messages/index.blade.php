@extends('layouts.app')
@section('title', 'Internal Messages — IOMS')
@section('page-title', 'Internal Messaging')
@section('breadcrumbs', 'IOMS / Workspace / Messages')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-4 space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <h3 class="font-bold text-sm text-[#142B4A] mb-3">New Conversation</h3>
            <form method="POST" action="{{ route('messages.store') }}" class="space-y-2.5">
                @csrf
                <select name="recipient_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                    @foreach($users as $u) <option value="{{ $u->id }}">{{ $u->name }} ({{ $u->primaryRoleName() }})</option> @endforeach
                </select>
                <input type="text" name="subject" required placeholder="Subject" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs">
                <textarea name="body" rows="2" required placeholder="Message..." class="w-full px-3 py-2 rounded-xl border border-slate-300 text-xs"></textarea>
                <button type="submit" class="w-full py-2 bg-[#2563EB] text-white font-semibold rounded-xl text-xs">Send Message</button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm divide-y divide-slate-100">
            @foreach($conversations as $c)
                <a href="{{ route('messages.index', ['conversation_id' => $c->id]) }}" class="block p-3.5 hover:bg-slate-50 {{ $activeConversation?->id === $c->id ? 'bg-blue-50/60' : '' }}">
                    <div class="font-bold text-xs text-[#142B4A]">{{ $c->subject ?? 'Direct Message' }}</div>
                    <div class="text-[11px] text-slate-500 mt-0.5">{{ $c->participants->pluck('name')->implode(', ') }}</div>
                </a>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-8 bg-white rounded-2xl border border-slate-200 p-6 shadow-sm flex flex-col justify-between min-h-[420px]">
        @if($activeConversation)
            <div>
                <h3 class="font-bold text-[#142B4A] border-b pb-3 mb-4">{{ $activeConversation->subject }}</h3>
                <div class="space-y-3 max-h-80 overflow-y-auto">
                    @foreach($activeConversation->messages as $msg)
                        <div class="p-3 rounded-xl {{ $msg->sender_id === auth()->id() ? 'bg-blue-50 ml-8' : 'bg-slate-50 mr-8' }}">
                            <div class="flex justify-between text-[11px] text-slate-500 mb-1">
                                <strong>{{ $msg->sender->name }}</strong>
                                <span>{{ $msg->created_at->diffForHumans() }}</span>
                            </div>
                            <div class="text-sm text-slate-800">{{ $msg->body }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
            <form method="POST" action="{{ route('messages.reply', $activeConversation) }}" class="mt-4 pt-3 border-t flex gap-2">
                @csrf
                <input type="text" name="body" required placeholder="Type a reply..." class="flex-1 px-3 py-2 rounded-xl border border-slate-300 text-sm">
                <button type="submit" class="px-4 py-2 bg-[#142B4A] text-white font-semibold rounded-xl text-xs">Reply</button>
            </form>
        @else
            <div class="m-auto text-sm text-slate-400">Select or start a conversation.</div>
        @endif
    </div>
</div>
@endsection
