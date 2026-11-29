<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VideoPembelajaran extends Model
{
    protected $table = 'video_pembelajaran';

    protected $fillable = [
        'section_id',
        'judul',
        'deskripsi',
        'link',
        'file_path',
        'file_name',
    ];

    public function section()
    {
        return $this->belongsTo(\App\Models\Section::class);
    }
}