<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::with(['fromUser:id,name','toUser:id,name'])
            ->latest()
            ->limit(100)
            ->get();
        $users = User::select('id','name')->orderBy('name')->get();
        return view('messages', compact('messages','users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'to_user_id' => ['required','exists:users,id'],
            'body' => ['required','string'],
        ]);
        Message::create([
            'from_user_id' => Auth::id(),
            'to_user_id' => $data['to_user_id'],
            'body' => $data['body'],
        ]);
        return redirect()->route('messages')->with('status','Message sent');
    }
}


