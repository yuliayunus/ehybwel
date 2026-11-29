<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PengumpulanTugas;
use App\Models\SubmissionComment;
use Illuminate\Support\Facades\Auth;

class SubmissionCommentController extends Controller
{
    public function store(Request $request, PengumpulanTugas $submission)
    {
        $request->validate([
            'comment' => 'required'
        ]);

        SubmissionComment::create([
            'pengumpulan_tugas_id' => $submission->id,
            'user_id' => Auth::id(),
            'comment' => $request->comment,
            'is_read' => false
        ]);

        return back();
    }
}