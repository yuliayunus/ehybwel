<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PengumpulanTugas;
use App\Models\SubmissionComment;

class SubmissionCommentController extends Controller
{
    public function store(Request $request, PengumpulanTugas $submission)
    {
        $request->validate([
            'comment' => 'required'
        ]);

        \App\Models\SubmissionComment::create([
            'pengumpulan_tugas_id' => $submission->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'is_read' => false
        ]);

        return back();
    }

    public function markRead(PengumpulanTugas $submission)
    {
        $submission->comments()
            ->where('is_read', 0)
            ->where('user_id', '!=', Auth::id())
            ->update(['is_read' => 1]);

        return response()->json(['status' => 'success']);
    }
}
