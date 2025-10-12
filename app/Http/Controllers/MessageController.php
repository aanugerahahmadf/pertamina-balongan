<?php

namespace App\Http\Controllers;

use App\Events\MessageDelivered;
use App\Events\MessageReadReceipt;
use App\Events\MessageSent;
use App\Events\UserTyping;
use App\Models\Message;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $users = User::select('id', 'name')->orderBy('name')->get();

        // Get recent messages for the authenticated user
        $messages = Message::with(['fromUser:id,name', 'toUser:id,name'])
            ->where('from_user_id', Auth::id())
            ->orWhere('to_user_id', Auth::id())
            ->latest()
            ->limit(10)
            ->get();

        // This page is now just for user selection, redirect to chat if a user is already selected
        if ($request->has('user_id')) {
            return redirect()->route('chat.conversation', $request->get('user_id'));
        }

        return view('messages', compact('users', 'messages'));
    }

    public function store(Request $request, NotificationService $notifications)
    {
        // Handle AJAX requests for the chat interface
        if ($request->wantsJson()) {
            $data = $request->validate([
                'to_user_id' => ['required', 'exists:users,id'],
                'body' => ['required', 'string'],
            ]);

            $message = Message::create([
                'from_user_id' => Auth::id(),
                'to_user_id' => $data['to_user_id'],
                'body' => $data['body'],
            ]);

            // Broadcast to recipient
            $message->load(['fromUser:id,name', 'toUser:id,name']);
            MessageSent::dispatch($message);

            // Mark as delivered
            $message->markAsDelivered();
            MessageDelivered::dispatch($message);

            // Create and (optionally email) notification for recipient
            $notifications->sendUserNotification(
                User::findOrFail($data['to_user_id']),
                'message',
                'Pesan baru dari '.Auth::user()->name,
                ['message_id' => $message->id]
            );

            // Return enhanced message data for the frontend
            $messageData = [
                'id' => $message->id,
                'body' => $message->body,
                'created_at' => $message->created_at->toISOString(),
                'from_user_id' => $message->from_user_id,
                'to_user_id' => $message->to_user_id,
                'read_at' => $message->read_at,
                'delivered_at' => $message->delivered_at,
                'from_user' => [
                    'id' => $message->fromUser->id,
                    'name' => $message->fromUser->name
                ],
                'to_user' => [
                    'id' => $message->toUser->id,
                    'name' => $message->toUser->name
                ]
            ];

            return response()->json(['success' => true, 'message' => $messageData]);
        }

        // Handle regular form submissions
        $data = $request->validate([
            'to_user_id' => ['required', 'exists:users,id'],
            'body' => ['required', 'string'],
        ]);

        $message = Message::create([
            'from_user_id' => Auth::id(),
            'to_user_id' => $data['to_user_id'],
            'body' => $data['body'],
        ]);

        // Broadcast to recipient
        $message->load(['fromUser:id,name', 'toUser:id,name']);
        MessageSent::dispatch($message);

        // Mark as delivered
        $message->markAsDelivered();
        MessageDelivered::dispatch($message);

        return redirect()->route('chat.conversation', $data['to_user_id'])->with('status', 'Message sent');
    }

    public function destroy(Message $message)
    {
        // Only allow users to delete their own messages (either sent or received)
        if (Auth::id() !== $message->from_user_id && Auth::id() !== $message->to_user_id) {
            if (request()->wantsJson()) {
                return response()->json(['success' => false, 'error' => 'Unauthorized']);
            }
            return redirect()->route('messages')->with('error', 'Unauthorized');
        }

        $message->delete();

        if (request()->wantsJson()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('status', 'Message deleted');
    }

    // Get conversation history between two users
    public function conversation($userId)
    {
        $selectedUser = User::findOrFail($userId);

        $messages = Message::with(['fromUser:id,name', 'toUser:id,name'])
            ->where(function($query) use ($userId) {
                $query->where('from_user_id', Auth::id())
                      ->where('to_user_id', $userId);
            })
            ->orWhere(function($query) use ($userId) {
                $query->where('from_user_id', $userId)
                      ->where('to_user_id', Auth::id());
            })
            ->latest()
            ->get();

        // Mark messages as read when viewing conversation
        Message::where('from_user_id', $userId)
            ->where('to_user_id', Auth::id())
            ->whereNull('read_at')
            ->get()
            ->each(function ($message) use ($userId) {
                $message->markAsRead();
                // Broadcast read receipt
                MessageReadReceipt::dispatch($message);
            });

        $users = User::select('id', 'name')->orderBy('name')->get();

        // Redirect to chat interface
        return view('chat', compact('messages', 'users', 'selectedUser'));
    }

    // API endpoint for typing indicators
    public function typing(Request $request)
    {
        $request->validate([
            'recipient_id' => 'required|exists:users,id',
            'is_typing' => 'required|boolean'
        ]);

        $recipientId = $request->get('recipient_id');
        $isTyping = $request->get('is_typing');

        // Broadcast typing event
        event(new UserTyping(
            Auth::id(),
            Auth::user()->name,
            $recipientId,
            $isTyping
        ));

        return response()->json(['status' => 'ok']);
    }

    // Mark messages as read
    public function markAsRead(Request $request)
    {
        $request->validate([
            'message_ids' => 'required|array',
            'message_ids.*' => 'exists:messages,id'
        ]);

        $messageIds = $request->get('message_ids');
        $messages = Message::whereIn('id', $messageIds)
                          ->where('to_user_id', Auth::id())
                          ->whereNull('read_at')
                          ->get();

        foreach ($messages as $message) {
            $message->markAsRead();
            MessageReadReceipt::dispatch($message);
        }

        return response()->json(['success' => true, 'count' => $messages->count()]);
    }

    // Edit message
    public function edit(Request $request, Message $message)
    {
        // Only allow sender to edit their own messages
        if ($message->from_user_id !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'body' => 'required|string|max:1000'
        ]);

        $message->body = $request->get('body');
        $message->markAsEdited();
        $message->save();

        // Broadcast updated message
        MessageSent::dispatch($message->fresh(['fromUser:id,name', 'toUser:id,name']));

        return response()->json(['success' => true, 'message' => $message]);
    }

    // Reply to message
    public function reply(Request $request)
    {
        $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'body' => 'required|string|max:1000',
            'reply_to_message_id' => 'nullable|exists:messages,id'
        ]);

        $message = Message::create([
            'from_user_id' => Auth::id(),
            'to_user_id' => $request->get('to_user_id'),
            'body' => $request->get('body'),
            'reply_to_message_id' => $request->get('reply_to_message_id'),
            'message_type' => 'text'
        ]);

        // Broadcast to recipient
        $message->load(['fromUser:id,name', 'toUser:id,name', 'replyTo']);
        MessageSent::dispatch($message);

        // Mark as delivered
        $message->markAsDelivered();
        MessageDelivered::dispatch($message);

        return response()->json(['success' => true, 'message' => $message]);
    }

    // Forward message
    public function forward(Request $request)
    {
        $request->validate([
            'message_id' => 'required|exists:messages,id',
            'to_user_id' => 'required|exists:users,id'
        ]);

        $originalMessage = Message::findOrFail($request->get('message_id'));
        
        // Check if user can forward this message (either sender or recipient)
        if ($originalMessage->from_user_id !== Auth::id() && $originalMessage->to_user_id !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        $message = Message::create([
            'from_user_id' => Auth::id(),
            'to_user_id' => $request->get('to_user_id'),
            'body' => $originalMessage->body,
            'forwarded_from_user_id' => $originalMessage->from_user_id,
            'message_type' => $originalMessage->message_type,
            'attachment_path' => $originalMessage->attachment_path,
            'attachment_name' => $originalMessage->attachment_name,
            'attachment_size' => $originalMessage->attachment_size
        ]);

        // Broadcast to recipient
        $message->load(['fromUser:id,name', 'toUser:id,name', 'forwardedFromUser:id,name']);
        MessageSent::dispatch($message);

        // Mark as delivered
        $message->markAsDelivered();
        MessageDelivered::dispatch($message);

        return response()->json(['success' => true, 'message' => $message]);
    }

    // Pin/Unpin message
    public function togglePin(Message $message)
    {
        // Only allow participants to pin messages
        if ($message->from_user_id !== Auth::id() && $message->to_user_id !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        $message->togglePin();

        return response()->json(['success' => true, 'is_pinned' => $message->is_pinned]);
    }

    // Add reaction to message
    public function addReaction(Request $request, Message $message)
    {
        // Only allow participants to react
        if ($message->from_user_id !== Auth::id() && $message->to_user_id !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        $request->validate([
            'reaction' => 'required|string|max:10'
        ]);

        $message->addReaction($request->get('reaction'));

        return response()->json(['success' => true, 'reaction' => $message->reaction]);
    }

    // Remove reaction from message
    public function removeReaction(Message $message)
    {
        // Only allow participants to remove reactions
        if ($message->from_user_id !== Auth::id() && $message->to_user_id !== Auth::id()) {
            return response()->json(['success' => false, 'error' => 'Unauthorized'], 403);
        }

        $message->removeReaction();

        return response()->json(['success' => true]);
    }

    // Get conversation list with unread counts
    public function conversations()
    {
        $conversations = Message::recentConversations(Auth::id())->get();
        
        $conversationData = [];
        foreach ($conversations as $conv) {
            $otherUser = User::find($conv->other_user_id);
            if ($otherUser) {
                $conversationData[] = [
                    'user' => [
                        'id' => $otherUser->id,
                        'name' => $otherUser->name,
                        'role' => $otherUser->hasRole('super_admin') ? 'Super Admin' : 'User'
                    ],
                    'last_message_at' => $conv->last_message_at,
                    'message_count' => $conv->message_count,
                    'unread_count' => $conv->unread_count
                ];
            }
        }

        return response()->json(['conversations' => $conversationData]);
    }

    // Upload attachment
    public function uploadAttachment(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'message_type' => 'required|in:image,file,voice'
        ]);

        $file = $request->file('file');
        $messageType = $request->get('message_type');
        
        // Generate unique filename
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('attachments', $filename, 'public');

        return response()->json([
            'success' => true,
            'attachment' => [
                'path' => $path,
                'name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'type' => $messageType
            ]
        ]);
    }

    // Delete attachment
    public function deleteAttachment(Request $request)
    {
        $request->validate([
            'path' => 'required|string'
        ]);

        $path = $request->get('path');
        
        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'error' => 'File not found']);
    }

    // Get message status (for real-time updates)
    public function getMessageStatus(Request $request)
    {
        $request->validate([
            'message_ids' => 'required|array',
            'message_ids.*' => 'exists:messages,id'
        ]);

        $messages = Message::whereIn('id', $request->get('message_ids'))
                          ->where('from_user_id', Auth::id())
                          ->get(['id', 'read_at', 'delivered_at']);

        $statuses = [];
        foreach ($messages as $message) {
            $statuses[$message->id] = [
                'status' => $message->status,
                'read_at' => $message->read_at,
                'delivered_at' => $message->delivered_at
            ];
        }

        return response()->json(['statuses' => $statuses]);
    }
}
