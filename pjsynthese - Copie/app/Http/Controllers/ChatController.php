<?php
namespace App\Http\Controllers;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class ChatController extends Controller
{
    public function index()
    {
        $coaches = User::where('role', 'coach')->get();
        return view('client.chat', compact('coaches'));
    }
    public function show($coachId)
    {
        $coach = User::findOrFail($coachId);
        $messages = Message::conversation(Auth::id(), $coachId);
        // Mark as read
        Message::where('sender_ id', $coachId)->where('receiver_ id', Auth::id())->where('lu', false)->update(['lu' => true]);
        return view('client.chat-show', compact('coach', 'messages'));
    }
    public function store(Request $request)
    {
        $request->validate([
            'contenu' => 'required|string|max:1000',
            'receiver_id' => 'required|exists:users,id'
        ]);
        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'contenu' => $request->contenu,
        ]);
        return redirect()->route('client.chat.show', $request->receiver_id);
    }
    public function unreadCount()
    {
        $count = Message::unreadCount(Auth::id());
        return response()->json(['unread' => $count]);
    }
}
