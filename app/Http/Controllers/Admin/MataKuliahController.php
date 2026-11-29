<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    public function index()
    {
        $mataKuliah = MataKuliah::with('dosen')->get();
        return view('admin.mata_kuliah.index', compact('mataKuliah'));
    }

    public function create()
    {
        $dosen = User::where('role', 'dosen')->get();
        return view('admin.mata_kuliah.create', compact('dosen'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:mata_kuliah',
            'nama' => 'required',
            'dosen_id' => 'required',
        ]);

        MataKuliah::create($request->all());

        return redirect()->route('admin.mata-kuliah.index');
    }

    public function edit($id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);
        $dosen = User::where('role', 'dosen')->get();

        return view('admin.mata_kuliah.edit', compact('mataKuliah', 'dosen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'dosen_id' => 'required',
        ]);

        MataKuliah::findOrFail($id)->update($request->all());

        return redirect()->route('admin.mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil diupdate');
    }

    public function destroy($id)
    {
        MataKuliah::findOrFail($id)->delete();

        return redirect()->route('admin.mata-kuliah.index')
            ->with('success', 'Mata kuliah berhasil dihapus');
    }

}
