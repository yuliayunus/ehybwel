<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PraktikumSession extends Model
{
    protected $fillable = [
        'section_id',
        'lab_session_id',
        'title',
        'colab_url',
        'meet_url',
        'is_active'
    ];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function labSession()
    {
        return $this->belongsTo(LabSession::class, 'lab_session_id');
    }
}
