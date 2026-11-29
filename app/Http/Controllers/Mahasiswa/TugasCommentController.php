<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tugas;
use App\Models\TugasComment;
use Illuminate\Support\Facades\Auth;

class TugasCommentController extends Controller
{
    public function store(Request $request, Tugas $tugas)
    {
        $request->validate([
            'comment' => 'required|string'
        ]);

        TugasComment::create([
            'tugas_id' => $tugas->id,
            'user_id'  => Auth::id(),
            'comment'  => $request->comment,
        ]);

        return back();
    }
}