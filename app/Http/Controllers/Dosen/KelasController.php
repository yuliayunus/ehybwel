<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Kelas;
use App\Models\MataKuliah;
use Illuminate\Support\Str;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with('mataKuliah')
            ->where('dosen_id', Auth::id())
            ->latest()
            ->get();

        return view('dosen.kelas.index', compact('kelas'));
    }

    public function create()
    {
        $mataKuliah = MataKuliah::all();

        return view('dosen.kelas.create', compact('mataKuliah'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_mk' => 'required',
            'nama_mk' => 'required',
            'nama_kelas' => 'required',
            'program_studi' => 'required',
            'semester' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        $mataKuliah = MataKuliah::firstOrCreate(
        [
            'kode' => $request->kode_mk,
        ],
        [
            'nama' => $request->nama_mk,
            'deskripsi' => $request->deskripsi,
            'dosen_id' => Auth::id(),
        ]
    );


        // Buat Kelas
        Kelas::create([
            'mata_kuliah_id' => $mataKuliah->id,
            'nama_kelas' => $request->nama_kelas,
            'program_studi' => $request->program_studi,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran,
            'dosen_id' => Auth::id(),
        ]);

        return redirect()
            ->route('dosen.kelas.index')
            ->with('success', 'Kelas berhasil dibuat');
    }

    public function show(Kelas $kelas)
    {
        $kelas = Kelas::with(['mataKuliah', 'sections' => function ($q) {
            $q->orderBy('pertemuan_ke');
        }])
        ->where('dosen_id', Auth::id())
        ->findOrFail($kelas->id);

        return view('dosen.kelas.show', compact('kelas'));
    }

    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'kode_mk' => 'required',
            'nama_mk' => 'required',
            'nama_kelas' => 'required',
            'program_studi' => 'required',
            'semester' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        $mataKuliah = $kelas->mataKuliah();
        if ($mataKuliah) {
            $mataKuliah->update([
                'kode' => $request->kode_mk,
                'nama' => $request->nama_mk,
            ]);
        } else {
            $mataKuliah = MataKuliah::create([
                'kode' => $request->kode_mk,
                'nama' => $request->nama_mk,
                'dosen_id' => Auth::id(),
            ]);

            $kelas->update([
                'mata_kuliah_id' => $mataKuliah->id
            ]);
        }

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'program_studi' => $request->program_studi,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran,
        ]);

        return back()->with('success', 'Kelas berhasil diperbarui');
    }



    public function generateToken(Kelas $kelas)
    {
        abort_if($kelas->dosen_id !== Auth::id(), 403);

        $kelas->update([
            'token' => strtoupper(Str::random(6))
        ]);

        return back()->with('success', 'Token berhasil dibuat');
    }

    public function destroy($id)
    {
        $kelas = \App\Models\Kelas::where('dosen_id', Auth::id())
            ->findOrFail($id);

        $kelas->delete();

        return redirect()
            ->route('dosen.kelas.index')
            ->with('success', 'Kelas berhasil dihapus');
    }

}

