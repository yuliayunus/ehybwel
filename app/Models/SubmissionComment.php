<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubmissionComment extends Model
{
    protected $fillable = [
        'pengumpulan_tugas_id',
        'user_id',
        'comment',
        'is_read'
    ];

    public function submission()
    {
        return $this->belongsTo(PengumpulanTugas::class, 'pengumpulan_tugas_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}