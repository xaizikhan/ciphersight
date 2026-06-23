<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    protected $fillable = [
        'user_id',
        'original_name',
        'original_path',
        'file_size', 
        'encrypted_path',
        'decrypted_path',
        'algorithms_used',
        'status',
        'encryption_time',
    ];

    protected $casts = [
        'algorithms_used' => 'array',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function metrics()
    {
        return $this->hasOne(ImageMetric::class);
    }

    public function logs()
    {
        return $this->hasMany(EncryptionLog::class);
    }

    // Helper: kya encrypt ho chuki hai?
    public function isEncrypted(): bool
    {
        return $this->status === 'encrypted' && $this->encrypted_path !== null;
    }
}
