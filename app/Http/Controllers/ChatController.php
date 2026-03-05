<?php

namespace App\Http\Controllers;

use App\Models\{Conversation, Message, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index()
    {
        $conversations = auth()->user()->conversations()
            ->with(['latestMessage.sender', 'participants'])
            ->get()
            ->map(function($conv) {
                $conv->unread = $conv->unreadCount(auth()->id());
                return $conv;
            })
            ->sortByDesc('latestMessage.created_at');

        return view('chat.index', compact('conversations'));
    }

    public function show(Conversation $conversation)
    {
        // Check if user is participant
        abort_unless($conversation->participants->contains(auth()->id()), 403);

        $messages = $conversation->messages()->with('sender')->get();
        
        // Mark as read
        $conversation->participants()
            ->updateExistingPivot(auth()->id(), ['last_read_at' => now()]);

        return view('chat.show', compact('conversation', 'messages'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'recipient_id' => 'required|exists:users,id',
        ]);

        // Check if conversation already exists
        $existingConv = Conversation::whereHas('participants', function($q) use ($validated) {
            $q->where('user_id', auth()->id());
        })->whereHas('participants', function($q) use ($validated) {
            $q->where('user_id', $validated['recipient_id']);
        })->where('type', 'private')->first();

        if ($existingConv) {
            return redirect()->route('chat.show', $existingConv);
        }

        // Create new conversation
        $conversation = Conversation::create(['type' => 'private']);
        $conversation->participants()->attach([auth()->id(), $validated['recipient_id']]);

        return redirect()->route('chat.show', $conversation);
    }

    public function sendMessage(Request $request, Conversation $conversation)
    {
        abort_unless($conversation->participants->contains(auth()->id()), 403);

        $validated = $request->validate([
            'body' => 'required_without:attachment|string',
            'attachment' => 'nullable|file|max:10240', // 10MB
        ]);

        $attachmentPath = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('chat-attachments', 'public');
            $attachmentType = $this->getAttachmentType($file->getMimeType());
        }

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => auth()->id(),
            'body' => $validated['body'] ?? '',
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => $message->load('sender')
            ]);
        }

        return back();
    }

    public function getMessages(Conversation $conversation)
    {
        abort_unless($conversation->participants->contains(auth()->id()), 403);

        $messages = $conversation->messages()
            ->with('sender')
            ->where('created_at', '>', now()->subMinutes(5))
            ->get();

        return response()->json($messages);
    }

    public function startChat(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $recipient = User::findOrFail($validated['user_id']);

        // Check if conversation exists
        $conversation = Conversation::whereHas('participants', function($q) {
            $q->where('user_id', auth()->id());
        })->whereHas('participants', function($q) use ($recipient) {
            $q->where('user_id', $recipient->id);
        })->where('type', 'private')->first();

        if (!$conversation) {
            $conversation = Conversation::create(['type' => 'private']);
            $conversation->participants()->attach([auth()->id(), $recipient->id]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    private function getAttachmentType($mimeType)
    {
        if (str_starts_with($mimeType, 'image/')) return 'image';
        if (str_starts_with($mimeType, 'video/')) return 'video';
        return 'file';
    }
}
