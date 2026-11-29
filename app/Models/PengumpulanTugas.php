<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengumpulanTugas extends Model
{
    protected $table = 'pengumpulan_tugas';
    
    protected $casts = [
    'submitted_at' => 'datetime',
    ];

    protected $fillable = [
        'tugas_id',
        'mahasiswa_id',
        'file_path',
        'file_name',
        'nilai',
        'feedback',
        'submitted_at'
    ];
    public $timestamps = false;

    public function mahasiswa()
    {
        return $this->belongsTo(\App\Models\User::class, 'mahasiswa_id');
    }

    public function tugas()
    {
        return $this->belongsTo(\App\Models\Tugas::class, 'tugas_id');
    }
    
    public function comments()
    {
        return $this->hasMany(SubmissionComment::class, 'pengumpulan_tugas_id')->latest();
    }

}
