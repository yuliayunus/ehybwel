<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Tugas;
use App\Models\PraktikumSession;
use App\Models\PengumpulanTugas;
use App\Models\Presensi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Notifications\LmsNotification;

class DashboardController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        /*
        |--------------------------------------------------------------------------
        | Ambil ID kelas yang diikuti mahasiswa
        |--------------------------------------------------------------------------
        */
        $kelasIds = $user->kelasDiikuti()->pluck('kelas.id')->toArray();


        /*
        |--------------------------------------------------------------------------
        | TUGAS BELUM DIKUMPULKAN
        |--------------------------------------------------------------------------
        */
        $tugasBelum = Tugas::whereHas('section', function ($q) use ($kelasIds) {
                $q->whereIn('kelas_id', $kelasIds);
            })
            ->where('deadline', '>', now())
            ->whereDoesntHave('pengumpulanTugas', function ($q) use ($user) {
                $q->where('mahasiswa_id', $user->id);
            })
            ->count();


        /*
        |--------------------------------------------------------------------------
        | PRAKTIKUM AKTIF
        |--------------------------------------------------------------------------
        */
        $praktikumAktif = PraktikumSession::whereHas('section', function ($q) use ($kelasIds) {
                $q->whereIn('kelas_id', $kelasIds);
            })
            ->where('is_active', 1)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | RATA-RATA NILAI
        |--------------------------------------------------------------------------
        */
        $nilaiRata = PengumpulanTugas::where('mahasiswa_id', $user->id)
            ->whereNotNull('nilai')
            ->avg('nilai');

        $nilaiRata = $nilaiRata ? round($nilaiRata, 1) : null;


        /*
        |--------------------------------------------------------------------------
        | PERSENTASE KEHADIRAN (Optimized)
        |--------------------------------------------------------------------------
        */
        $presensiData = Presensi::where('mahasiswa_id', $user->id)
            ->selectRaw("COUNT(*) as total, SUM(CASE WHEN status = 'H' THEN 1 ELSE 0 END) as hadir")
            ->first();

        $persenHadir = ($presensiData && $presensiData->total > 0)
            ? round(($presensiData->hadir / $presensiData->total) * 100)
            : null;


        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI DEADLINE (ANTI DUPLIKAT)
        |--------------------------------------------------------------------------
        */
        $besok = now()->addHours(24);

        $tugasDeadline = Tugas::whereHas('section', function ($q) use ($kelasIds) {
            $q->whereIn('kelas_id', $kelasIds);
        })
        ->whereBetween('deadline', [now(), $besok])
        ->get();

        foreach ($tugasDeadline as $tugas) {

            if (!$tugas->pengumpulanTugas()
                ->where('mahasiswa_id', $user->id)
                ->exists()) {

                $exists = $user->notifications()
                ->where('type', LmsNotification::class)
                    ->where('data->type', 'deadline')
                    ->where('data->reference_id', $tugas->id)
                    ->exists();

                if (!$exists) {

                    $user->notify(new LmsNotification([
                        'title' => 'Deadline Mendekat',
                        'message' => 'Tugas '.$tugas->judul.' akan segera berakhir',
                        'url' => route('mahasiswa.section.show', $tugas->section_id),
                        'icon' => 'deadline',
                        'type' => 'deadline',
                        'reference_id' => $tugas->id
                    ]));
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | RETURN VIEW
        |--------------------------------------------------------------------------
        */
        return view('dashboard.mahasiswa', compact(
            'tugasBelum',
            'praktikumAktif',
            'nilaiRata',
            'persenHadir'
        ));
    }
}
