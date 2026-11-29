<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    protected $table = 'materi';

    protected $fillable = [
        'section_id',
        'judul',
        'deskripsi',
        'file_path',
        'file_name',
        'link',
        'tipe'
    ];




    public function section()
    {
        return $this->belongsTo(Section::class);
    }
    public function pertemuan()
    {
        return $this->belongsTo(Pertemuan::class);
    }

}

