<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Section extends Model
{
    protected $fillable = [
        'kelas_id',
        'judul',
        'pertemuan_ke',
        'open_at',
        'close_at',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION
    |--------------------------------------------------------------------------
    */

    public function kelas()
    {
        return $this->belongsTo(\App\Models\Kelas::class);
    }

    public function materi()
    {
        return $this->hasMany(\App\Models\Materi::class);
    }

    public function tugas()
    {
        return $this->hasMany(\App\Models\Tugas::class);
    }

    public function praktikum()
    {
        return $this->hasMany(\App\Models\Praktikum::class);
    }

    public function praktikumSessions()
    {
        return $this->hasMany(\App\Models\PraktikumSession::class, 'section_id');
    }

    public function presensi()
    {
        return $this->hasMany(\App\Models\Presensi::class);
    }

    public function videos()
    {
        return $this->hasMany(\App\Models\VideoPembelajaran::class);
    }

    public function video()
    {
        return $this->hasOne(\App\Models\VideoPembelajaran::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    /*
    |--------------------------------------------------------------------------
    | CAST
    |--------------------------------------------------------------------------
    */

    protected $casts = [
        'open_at' => 'datetime',
        'close_at' => 'datetime',
        'is_locked' => 'boolean',
        'tanggal_pertemuan' => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | PRESENSI SYSTEM 
    |--------------------------------------------------------------------------
    */

    public function isPresensiOpen()
    {
        if (!$this->open_at) return false;

        $mulai = $this->open_at;
        $batas = $this->open_at->copy()->addMinutes(15);

        return now()->between($mulai, $batas);
    }

    public function generateAlphaIfExpired()
    {
        if (!$this->open_at) return;

        $batas = $this->open_at->copy()->addMinutes(15);

        if (now()->gt($batas)) {

            $mahasiswaList = $this->kelas->mahasiswa;

            foreach ($mahasiswaList as $mhs) {

                Presensi::firstOrCreate(
                    [
                        'section_id' => $this->id,
                        'mahasiswa_id' => $mhs->id
                    ],
                    [
                        'status' => 'A'
                    ]
                );
            }
        }
    }


    public function presensiRemainingTime()
    {
        if (!$this->open_at) return null;

        $batas = $this->open_at->copy()->addMinutes(15);

        $sisa = now()->diffInSeconds($batas, false);

        if ($sisa <= 0) return null;

        $menit = floor($sisa / 60);
        $detik = $sisa % 60;

        return $menit . ' menit ' . $detik . ' detik';
    }
}
