<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Praktikum;
use App\Models\PraktikumMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PraktikumController extends Controller
{
    public function show($id)
    {
        $praktikum = Praktikum::findOrFail($id);
        return view('mahasiswa.praktikum.show', compact('praktikum'));

        if (!$session->is_active) {
            abort(403, 'Sesi praktikum sudah ditutup');
        }

    }

    public function submit(Request $request, $id)
    {
        $request->validate([
            'colab_url_copy' => 'required|url',
        ]);

        PraktikumMahasiswa::updateOrCreate(
            [
                'praktikum_id' => $id,
                'mahasiswa_id' => Auth::id(),
            ],
            [
                'colab_url_copy' => $request->colab_url_copy,
                'selesai' => true,
            ]
        );

        return back()->with('success', 'Praktikum berhasil dikumpulkan');
    }

    
}
