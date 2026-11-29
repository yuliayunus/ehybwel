<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SectionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | TAMBAH PERTEMUAN
    |--------------------------------------------------------------------------
    */
    public function store(Request $request, $kelasId)
    {
        $request->validate([
        'pertemuan_ke' => 'required|integer',
        'judul'        => 'required|string',
        'open_at'      => 'nullable|date',
        'close_at'     => 'nullable|date',
        ]);

        // 🔒 Pastikan kelas milik dosen yang login
        $kelas = Kelas::where('id', $kelasId)
            ->where('dosen_id', Auth::id())
            ->firstOrFail();

        // Hitung nomor pertemuan otomatis
        $lastPertemuan = Section::where('kelas_id', $kelasId)
            ->max('pertemuan_ke');

        $nextPertemuan = $lastPertemuan ? $lastPertemuan + 1 : 1;

        Section::create([
        'kelas_id'     => $kelasId,
        'pertemuan_ke' => $request->pertemuan_ke,
        'judul'        => $request->judul,
        'open_at'      => $request->open_at,
        'close_at'     => $request->close_at,
        'is_locked'    => true,
        ]);

        return back()->with('success', 'Pertemuan berhasil ditambahkan');
    }

    public function create($kelasId)
    {
        $kelas = \App\Models\Kelas::where('dosen_id', Auth::id())
            ->findOrFail($kelasId);

        return view('dosen.section.create', compact('kelas'));
    }

    public function destroy($id)
    {
        $section = \App\Models\Section::findOrFail($id);

        $kelasId = $section->kelas_id;

        // Hapus relasi (optional jika belum pakai cascade)
        $section->materi()->delete();
        $section->tugas()->delete();
        $section->praktikumSessions()->delete();
        $section->presensi()->delete();

        $section->delete();

        return redirect()
            ->route('dosen.kelas.show', $kelasId)
            ->with('success', 'Pertemuan berhasil dihapus');
    }

    public function update(Request $request, $id)
    {
        $section = \App\Models\Section::findOrFail($id);

        $request->validate([
            'pertemuan_ke' => 'required|numeric',
            'judul' => 'required|string',
            'open_at' => 'nullable|date',
            'close_at' => 'nullable|date',
        ]);

        $section->update([
            'pertemuan_ke' => $request->pertemuan_ke,
            'judul' => $request->judul,
            'open_at' => $request->open_at,
            'close_at' => $request->close_at,
        ]);

        return back()->with('success', 'Pertemuan berhasil diperbarui');
    }

    public function show($id)
    {
        $section = \App\Models\Section::with([
            'kelas.mataKuliah',
            'materi',
            'tugas',
            'praktikum'
        ])->findOrFail($id);

        return view('dosen.section.show', compact('section'));
    }


}
