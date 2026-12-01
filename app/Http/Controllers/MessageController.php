<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = auth()->user();
        $conversations = Conversation::with(['participants', 'messages.sender'])
            ->whereHas('participants', fn ($q) => $q->where('user_id', $user->id))
            ->latest('updated_at')
            ->get();

        $activeConversation = $request->filled('conversation_id')
            ? $conversations->firstWhere('id', (int) $request->conversation_id)
            : $conversations->first();

        $users = User::where('id', '!=', $user->id)->where('status', 'active')->orderBy('name')->get();

        return view('messages.index', compact('conversations', 'activeConversation', 'users'));
    }

    public function storeConversation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'recipient_id' => ['required', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $conv = Conversation::create(['subject' => $data['subject'], 'type' => 'direct']);
        $conv->participants()->sync([auth()->id(), $data['recipient_id']]);

        Message::create([
            'conversation_id' => $conv->id,
            'sender_id' => auth()->id(),
            'body' => $data['body'],
        ]);

        NotificationService::notify($data['recipient_id'], 'New Internal Message', auth()->user()->name." sent you a message: {$data['subject']}", 'info', route('messages.index', ['conversation_id' => $conv->id]));

        return redirect()->route('messages.index', ['conversation_id' => $conv->id]);
    }

    public function reply(Request $request, Conversation $conversation): RedirectResponse
    {
        if (! $conversation->participants()->where('user_id', auth()->id())->exists()) {
            abort(403);
        }

        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'body' => $data['body'],
        ]);
        $conversation->touch();

        return back();
    }
}
