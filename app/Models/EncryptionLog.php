<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EncryptionLog extends Model
{
    public $timestamps = false;  // sirf created_at hai

    protected $fillable = [
        'user_id',
        'image_id',
        'action',
        'algorithms',
        'duration_seconds',
        'ip_address',
        'status',
        'error_message',
    ];

    protected $casts = [
        'algorithms'  => 'array',
        'created_at'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}
