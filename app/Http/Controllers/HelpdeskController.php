<?php

namespace App\Http\Controllers;

use App\Models\HelpdeskMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class HelpdeskController extends Controller
{
    public function fetch()
    {
        $messages = HelpdeskMessage::where('user_id', Auth::id())
            ->orderBy('created_at')
            ->get();

        return response()->json($messages);
    }

    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required'
        ]);

        $message = HelpdeskMessage::create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'sender_type' => 'student',
            'is_read' => false
        ]);

        return response()->json($message);
    }

    // Untuk admin nanti
    public function sendFromAdmin(Request $request, $userId)
    {
        $request->validate([
            'message' => 'required'
        ]);

        return HelpdeskMessage::create([
            'user_id' => $userId,
            'message' => $request->message,
            'sender_type' => 'admin',
            'is_read' => false
        ]);
    }

    /* ================= ADMIN PAGE ================= */

    public function adminIndex()
    {
        $students = HelpdeskMessage::select('user_id')
            ->distinct()
            ->with('user')
            ->get();

        return view('admin.helpdesk.index', compact('students'));
    }

    /* ================= FETCH CHAT PER MAHASISWA ================= */

    public function adminFetch(User $user)
    {
        $messages = HelpdeskMessage::where('user_id', $user->id)
            ->orderBy('created_at')
            ->get();

        // Tandai pesan student jadi read
        HelpdeskMessage::where('user_id', $user->id)
            ->where('sender_type', 'student')
            ->update(['is_read' => true]);

        return response()->json($messages);
    }

    /* ================= ADMIN SEND MESSAGE ================= */

    public function adminSend(Request $request, User $user)
    {
        $request->validate([
            'message' => 'required'
        ]);

        return HelpdeskMessage::create([
            'user_id' => $user->id,
            'message' => $request->message,
            'sender_type' => 'admin',
            'is_read' => false
        ]);
    }

    // UNREAD MESSAGE ADMIN
    public function adminUnreadCount()
    {
        $count = \App\Models\HelpdeskMessage::where('sender_type','student')
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    //UNREAD MESSAGE MAHASISWA
    public function studentUnreadCount()
    {
        $count = \App\Models\HelpdeskMessage::where('user_id', Auth::id())
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function studentMarkRead()
    {
        HelpdeskMessage::where('user_id', Auth::id())
            ->where('sender_type', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    
}