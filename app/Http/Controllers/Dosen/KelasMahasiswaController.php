<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use Illuminate\Support\Facades\Auth;

class KelasMahasiswaController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa dalam kelas
     * (hanya kelas yang diampu dosen)
     */
    public function index(Kelas $kelas)
    {
        // 🔒 Proteksi: dosen hanya boleh akses kelas miliknya
        if ($kelas->dosen_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses kelas ini');
        }

        // Ambil mahasiswa dalam kelas
        $mahasiswa = $kelas->mahasiswa()
            ->orderBy('name')
            ->get();

        return view('dosen.kelas.mahasiswa', compact('kelas', 'mahasiswa'));
    }
}
