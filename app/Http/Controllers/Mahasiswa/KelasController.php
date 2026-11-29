<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    public function join(Request $request)
    {
        $request->validate([
            'token' => 'required'
        ]);

        $kelas = Kelas::where('token', $request->token)->first();

        if (!$kelas) {
            return back()->with('error', 'Token tidak ditemukan');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($user->kelasDiikuti()->where('kelas_id', $kelas->id)->exists()) {
            return back()->with('error', 'Anda sudah tergabung di kelas ini');
        }

        $user->kelasDiikuti()->attach($kelas->id);

        return back()->with('success', 'Berhasil bergabung ke kelas');
    }


    public function show($id)
    {
        $user = Auth::user();

        $kelas = Kelas::with([
                'mataKuliah',
                'sections' => function ($query) {
                    $query->orderBy('pertemuan_ke');
                }
            ])
            ->find($id);

        if (!$kelas) {
            abort(404);
        }

        

        // pastikan mahasiswa memang ikut kelas ini
        if (!$kelas->mahasiswa()
            ->where('mahasiswa_id', $user->id)
            ->exists()) {
            abort(403);
        }

        return view('mahasiswa.kelas.show', compact('kelas'));

        if ($section->is_locked === true) {
            abort(403);
        }

    }

}
