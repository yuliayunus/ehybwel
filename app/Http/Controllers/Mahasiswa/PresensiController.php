<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;

class PresensiController extends Controller
{
    public function ambil(Section $section)
    {
        if (!$section->isPresensiOpen()) {
            return back()->with('error', 'Waktu presensi telah berakhir');
        }

        Presensi::firstOrCreate(
            [
                'section_id' => $section->id,
                'mahasiswa_id' => Auth::id(),
            ],
            [
                'status' => 'H'
            ]
        );

        return back()->with('success', 'Presensi berhasil diambil');
    }
}
