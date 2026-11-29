<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable; 
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'password',
        'role',
        'nidn',
        'no_bp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function kelasDiikuti()
    {
        return $this->belongsToMany(
            \App\Models\Kelas::class,
            'kelas_mahasiswa',
            'mahasiswa_id',
            'kelas_id'
        )->withTimestamps();
    }

    public function kelas()
    {
        return $this->belongsToMany(
            \App\Models\Kelas::class,
            'kelas_mahasiswa',   
            'mahasiswa_id',      
            'kelas_id'           
        )->withTimestamps();
    }

    public function presensi()
    {
        return $this->hasMany(\App\Models\Presensi::class, 'mahasiswa_id');
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }



}
