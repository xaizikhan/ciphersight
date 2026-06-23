<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $fillable = [
        // Encryption
        'user_id', 'default_algorithm', 'encryption_strength',
        'auto_encrypt', 'keep_original', 'output_format',
        // Performance
        'parallel_processing', 'quality_speed', 'gpu_acceleration',
        // Privacy
        'anonymous_data_collection', 'auto_delete_originals',
        'encrypt_metadata', 'data_retention_days',
        // Notifications
        'email_notifications', 'encryption_complete_alerts',
        'security_alerts', 'product_newsletter', 'notification_frequency',
        // Advanced
        'encryption_mode', 'key_rotation', 'detailed_logging', 'api_key',
    ];

    protected $casts = [
        'auto_encrypt'                 => 'boolean',
        'keep_original'                => 'boolean',
        'gpu_acceleration'             => 'boolean',
        'anonymous_data_collection'    => 'boolean',
        'auto_delete_originals'        => 'boolean',
        'encrypt_metadata'             => 'boolean',
        'email_notifications'          => 'boolean',
        'encryption_complete_alerts'   => 'boolean',
        'security_alerts'              => 'boolean',
        'product_newsletter'           => 'boolean',
        'detailed_logging'             => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}