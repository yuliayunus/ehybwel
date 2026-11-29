<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Kelas;
use App\Models\Tugas;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $dosenId = Auth::id();
        $semester = request('semester'); 
        $kelasQuery = Kelas::with(['mataKuliah', 'mahasiswa'])
            ->where('dosen_id', $dosenId);

        if ($semester) {
            $kelasQuery->where('semester', $semester);
        }

        $kelas = $kelasQuery->get();

        $totalKelas = $kelas->count();

        $totalMahasiswa = $kelas->sum(function ($k) {
            return $k->mahasiswa->count();
        });

        $latestTugas = Tugas::with([
                'section.kelas.mataKuliah',
                'section.kelas.mahasiswa',
                'pengumpulanTugas'
            ])
            ->whereHas('section.kelas', function ($q) use ($dosenId) {
                $q->where('dosen_id', $dosenId);
            })
            ->latest()
            ->take(5)
            ->get();

        // Hitung progress DI CONTROLLER (bukan blade)
        foreach ($latestTugas as $tugas) {

            $totalMahasiswa = optional($tugas->section->kelas)->mahasiswa->count() ?? 0;
            $totalSubmit = $tugas->pengumpulanTugas->count();

            $tugas->progress = $totalMahasiswa > 0
                ? round(($totalSubmit / $totalMahasiswa) * 100)
                : 0;
        }

        $totalTugas = Tugas::whereHas('section.kelas', function ($q) use ($dosenId) {
            $q->where('dosen_id', $dosenId);
        })->count();

        $tugasMendesak = Tugas::with('section.kelas.mataKuliah')
        ->whereHas('section.kelas', function ($q) use ($dosenId) {
            $q->where('dosen_id', $dosenId);
        })
        ->whereNotNull('deadline')
        ->whereBetween('deadline', [
            Carbon::now(),
            Carbon::now()->addDays(7)
        ])
        ->orderBy('deadline', 'asc')
        ->take(3)
        ->get();

        // Grafik
        $grafikKelas = $kelas->map(function ($k) {
            return [
                'kelas' => $k->nama_kelas,
                'total' => $k->sections()
                    ->withCount('tugas')
                    ->get()
                    ->sum('tugas_count')
            ];
        });


        return view('dashboard.dosen', compact(
            'totalKelas',
            'totalMahasiswa',
            'totalTugas',
            'latestTugas',
            'grafikKelas',
            'tugasMendesak',
            'semester'
        ));
    }
}
