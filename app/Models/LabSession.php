<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabSession extends Model
{
    protected $fillable = [
        'dosen_id',
        'title',
        'instructions',
        'starter_code',
    ];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function submissions()
    {
        return $this->hasMany(LabSubmission::class, 'lab_session_id');
    }

    public function mySubmission()
    {
        return $this->hasOne(LabSubmission::class, 'lab_session_id')
                    ->where('user_id', auth()->id());
    }
}