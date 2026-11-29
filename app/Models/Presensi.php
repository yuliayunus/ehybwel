<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Presensi extends Model
{
    protected $fillable = [
    'section_id',
    'mahasiswa_id',
    'status',
    'waktu_presensi'
    ];

    public function section()
    {
        return $this->belongsTo(\App\Models\Section::class);
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }
}

