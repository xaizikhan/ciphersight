<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Image;
use App\Models\EncryptionLog;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function images()
    {
        return $this->hasMany(Image::class);
    }


    public function encryptionLogs()
    {
        return $this->hasMany(EncryptionLog::class);
    }

    public function settings()
    {
        return $this->hasOne(UserSetting::class);
    }

    // Helper — settings milein ya default banao
    public function getSettings(): UserSetting
    {
        return $this->settings()->firstOrCreate(
            ['user_id' => $this->id]
        );
    }
}
