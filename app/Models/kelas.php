<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;


class Kelas extends Model
{
    protected $table = 'kelas';
    

    protected $fillable = [
        'mata_kuliah_id',
        'nama_kelas',
        'program_studi',
        'semester',
        'tahun_ajaran',
        'dosen_id',
        'token'
    ];

    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class);
    }


   public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }


    public function mahasiswa()
    {
        return $this->belongsToMany(
            User::class,
            'kelas_mahasiswa',
            'kelas_id',
            'mahasiswa_id'
        )->withTimestamps();
        
    }

    public function sections()
    {
        return $this->hasMany(\App\Models\Section::class);
    }


    public function pertemuan()
    {
        return $this->hasMany(Pertemuan::class);
    }

    protected $casts = [
    'allow_custom_meeting' => 'boolean',
    ];

    public function canAddMeeting()
    {
        if (!$this->allow_custom_meeting) {
            return false;
        }

        if ($this->max_pertemuan && $this->sections()->count() >= $this->max_pertemuan) {
            return false;
        }

        return true;
    }

    






}
