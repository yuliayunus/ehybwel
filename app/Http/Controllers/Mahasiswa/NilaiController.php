<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengumpulanTugas;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index()
    {
        $mahasiswaId = Auth::id();

        $nilaiAkhir = PengumpulanTugas::where('mahasiswa_id', $mahasiswaId)
            ->whereNotNull('nilai')
            ->avg('nilai');

        return view('mahasiswa.nilai.index', compact('nilaiAkhir'));
    }
}
