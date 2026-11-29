<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    /**
     * LIST KELAS
     */
    public function index()
    {
        $kelas = Kelas::with(['mataKuliah', 'dosen'])->get();
        return view('admin.kelas.index', compact('kelas'));
    }

    /**
     * FORM TAMBAH KELAS
     */
    public function create()
    {
        $mataKuliah = MataKuliah::all();
        $dosen = User::where('role', 'dosen')->get();

        return view('admin.kelas.create', compact('mataKuliah', 'dosen'));
    }

    /**
     * SIMPAN KELAS
     */
    public function store(Request $request)
    {
        $request->validate([
            'mata_kuliah_id' => 'required',
            'dosen_id'       => 'required',
            'nama_kelas'     => 'required',
            'program_studi'     => 'required',
            'semester'       => 'required',
            'tahun_ajaran'   => 'required',
        ]);

        Kelas::create([
            'mata_kuliah_id' => $request->mata_kuliah_id,
            'dosen_id'       => $request->dosen_id,
            'nama_kelas'     => $request->nama_kelas,
            'program_studi'     => $request->program_studi,
            'semester'       => $request->semester,
            'tahun_ajaran'   => $request->tahun_ajaran,
        ]);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil ditambahkan');
    }

    /**
     * FORM EDIT KELAS
     */
    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $mataKuliah = MataKuliah::all();
        $dosen = User::where('role', 'dosen')->get();

        return view('admin.kelas.edit', compact('kelas', 'mataKuliah', 'dosen'));
    }

    /**
     * UPDATE KELAS
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_mk' => 'required',
            'nama_mk' => 'required',
            'nama_kelas' => 'required',
            'program_studi' => 'required',
            'semester' => 'required',
            'tahun_ajaran' => 'required',
        ]);

        $kelas = Kelas::findOrFail($id);
        $mataKuliah = $kelas->mataKuliah();

        if ($mataKuliah) {
            $mataKuliah->update([
                'kode' => $request->kode_mk,
                'nama' => $request->nama_mk,
            ]);
        }

        $dosen = User::where('name', $request->dosen_pengampu)
                    ->where('role', 'dosen')
                    ->first();

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'program_studi' => $request->program_studi,
            'semester' => $request->semester,
            'tahun_ajaran' => $request->tahun_ajaran,
            'dosen_id' => $dosen ? $dosen->id : $kelas->dosen_id,
        ]);

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil diperbarui');
    }

    // HAPUS KELAS
    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);

        $kelas->delete();

        return redirect()
            ->route('admin.kelas.index')
            ->with('success', 'Kelas berhasil dihapus');
    }
}
