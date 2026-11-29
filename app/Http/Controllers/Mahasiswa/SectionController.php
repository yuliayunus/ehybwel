<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Section;
use Illuminate\Support\Facades\Auth;
use App\Models\Presensi;


class SectionController extends Controller
{
    public function show($id)
    {
        $user = Auth::user();

        $section = Section::with([
            'kelas.mataKuliah',
            'kelas.dosen',
            'materi',
            'tugas',
            'praktikumSessions'
        ])->findOrFail($id);

        if (!$user->kelasDiikuti->contains('id', $section->kelas_id)) {
            abort(403, 'Anda tidak terdaftar di kelas ini');
        }

        $section->generateAlphaIfExpired();

        $presensi = \App\Models\Presensi::where([
            'section_id' => $section->id,
            'mahasiswa_id' => $user->id
        ])->first();


        return view('mahasiswa.section.show', compact('section', 'presensi'));
    }

}
