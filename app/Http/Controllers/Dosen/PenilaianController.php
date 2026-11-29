<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\PengumpulanTugas;
use Illuminate\Http\Request;

class PenilaianController extends Controller
{
    public function index($tugasId)
    {
        $pengumpulan = PengumpulanTugas::with('mahasiswa')
            ->where('tugas_id', $tugasId)
            ->get();

        return view('dosen.penilaian.index', compact('pengumpulan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nilai' => 'required|integer|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $pengumpulan = PengumpulanTugas::findOrFail($id);
        $pengumpulan->update([
            'nilai' => $request->nilai,
            'feedback' => $request->feedback,
        ]);

        return back()->with('success', 'Nilai berhasil disimpan');
    }
}
