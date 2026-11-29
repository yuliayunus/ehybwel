<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PraktikumMahasiswa extends Model
{
    protected $table = 'praktikum_mahasiswa';

    protected $fillable = [
        'praktikum_id',
        'mahasiswa_id',
        'colab_url_copy',
        'nilai',
        'feedback',
        'selesai',
    ];
}
