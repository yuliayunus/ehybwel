<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Materi;



class Pertemuan extends Model
{
    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function materi()
    {
        return $this->hasMany(Materi::class);
    }

}
