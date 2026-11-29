<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Section;
use App\Models\Presensi;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Exports\PresensiRekapKelasExport;
use Maatwebsite\Excel\Facades\Excel;


class PresensiController extends Controller
{
    public function index(Kelas $kelas)
    {
        $sections = $kelas->sections()->orderBy('pertemuan_ke')->get();

        return view('dosen.presensi.index', compact('kelas', 'sections'));
    }

    public function showSection($sectionId)
    {
        $section = Section::with('kelas.mahasiswa')->findOrFail($sectionId);

        $presensi = Presensi::where('section_id', $sectionId)
            ->get()
            ->keyBy('mahasiswa_id');


        return view('dosen.presensi.section', compact('section', 'presensi'));
    }

    public function store(Request $request, $sectionId)
    {
        foreach ($request->status as $mahasiswaId => $status) {

            Presensi::updateOrCreate(
                [
                    'section_id' => $sectionId,
                    'mahasiswa_id' => $mahasiswaId
                ],
                [
                    'status' => $status
                ]
            );
        }

        return back()->with('success', 'Presensi berhasil disimpan');
    }


    public function exportKelas(Kelas $kelas)
    {
        return Excel::download(
            new PresensiRekapKelasExport($kelas),
            'Rekapitulasi Daftar Kehadiran '.$kelas->nama_kelas.'.xlsx'
        );
    }
}

