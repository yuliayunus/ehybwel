<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabSubmission extends Model
{
    protected $fillable = [
        'lab_session_id',
        'user_id',
        'code',
        'output',
        'score', 
        'feedback',
    ];

    public function session()
    {
        return $this->belongsTo(LabSession::class, 'lab_session_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    
}