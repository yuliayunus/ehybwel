<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TugasComment extends Model
{
    protected $fillable = [
        'tugas_id',
        'user_id',
        'comment'
    ];

    public function tugas()
    {
        return $this->belongsTo(Tugas::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}