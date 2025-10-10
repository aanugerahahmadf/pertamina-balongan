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
    public function index()
    {
        $messages = Message::with(['fromUser:id,name', 'toUser:id,name'])
            ->latest()
            ->limit(100)
            ->get();
        $users = User::select('id', 'name')->orderBy('name')->get();

        return view('messages', compact('messages', 'users'));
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

        return redirect()->route('messages')->with('status', 'Message sent');
    }
}
