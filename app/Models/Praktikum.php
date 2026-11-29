<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Praktikum extends Model
{
    protected $table = 'praktikum';

    protected $fillable = [
        'section_id',
        'judul',
        'deskripsi',
        'file_path',
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}

