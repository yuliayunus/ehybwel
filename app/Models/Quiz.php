<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [
        'section_id',
        'title',
        'description',
        'duration',
        'start_time',
        'end_time',
        'is_published'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    // Relasi ke Section (Pertemuan)
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    // Relasi ke Soal
    public function questions()
    {
        return $this->hasMany(QuizQuestion::class);
    }

    // Relasi ke Attempt (pengerjaan mahasiswa)
    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

}