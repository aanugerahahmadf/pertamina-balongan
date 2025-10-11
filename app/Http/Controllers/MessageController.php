<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Message;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $users = User::select('id', 'name')->orderBy('name')->get();

        // Get messages for the authenticated user
        $query = Message::with(['fromUser:id,name', 'toUser:id,name'])
            ->where('from_user_id', Auth::id())
            ->orWhere('to_user_id', Auth::id());

        // If a specific user is selected, show conversation between current user and selected user
        if ($request->has('user_id')) {
            $selectedUserId = $request->get('user_id');
            $query->where(function($q) use ($selectedUserId) {
                $q->where('from_user_id', Auth::id())
                  ->where('to_user_id', $selectedUserId)
                  ->orWhere('from_user_id', $selectedUserId)
                  ->where('to_user_id', Auth::id());
            });
        }

        $messages = $query->latest()->get();

        // If there's a selected user, get that user's info
        $selectedUser = null;
        if ($request->has('user_id')) {
            $selectedUser = User::find($request->get('user_id'));
        }

        return view('messages', compact('messages', 'users', 'selectedUser'));
    }

    public function store(Request $request, NotificationService $notifications)
    {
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

        // Create and (optionally email) notification for recipient
        $notifications->sendUserNotification(
            User::findOrFail($data['to_user_id']),
            'message',
            'Pesan baru dari '.Auth::user()->name,
            ['message_id' => $message->id]
        );

        return redirect()->route('messages', ['user_id' => $data['to_user_id']])->with('status', 'Message sent');
    }

    public function destroy(Message $message)
    {
        // Only allow users to delete their own messages (either sent or received)
        if (Auth::id() !== $message->from_user_id && Auth::id() !== $message->to_user_id) {
            return redirect()->route('messages')->with('error', 'Unauthorized');
        }

        $message->delete();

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

        $users = User::select('id', 'name')->orderBy('name')->get();

        return view('messages', compact('messages', 'users', 'selectedUser'));
    }
}
