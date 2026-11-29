<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HelpdeskMessage extends Model
{
    protected $fillable = [
        'user_id',
        'message',
        'sender_type',
        'is_read'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
