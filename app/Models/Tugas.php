<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Tugas extends Model
{
    protected $table = 'tugas';

    protected $fillable = [
        'section_id',
        'judul',
        'deskripsi',
        'deadline',
        'file_path',
        'file_name',
        'max_nilai',
        'allow_late',
    ];

    protected $casts = [
        'deadline' => 'datetime',
    ];


    public function section()
    {
        return $this->belongsTo(\App\Models\Section::class);
    }

    public function pengumpulanTugas()
    {
        return $this->hasMany(PengumpulanTugas::class, 'tugas_id');
    }

    public function isLocked()
    {
        if (!$this->deadline) return false;

        if ($this->allow_late) return false;

        return Carbon::now()->gt(Carbon::parse($this->deadline));
    }

    public function comments()
    {
        return $this->hasMany(\App\Models\TugasComment::class)->latest();
    }
}
