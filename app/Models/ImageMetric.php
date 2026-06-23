<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImageMetric extends Model
{
    protected $fillable = [
        'image_id', 'entropy', 'npcr', 'uaci',
        'mse', 'psnr', 'ssim',
        'original_size_bytes', 'encrypted_size_bytes',
        'algorithm_metrics',
    ];

    protected $casts = [
        'algorithm_metrics' => 'array',
    ];

    public function image()
    {
        return $this->belongsTo(Image::class);
    }

    // Helper: kya metrics FYP target achieve kar rahi hain?
    public function passesSecurityThreshold(): bool
    {
        return $this->entropy  >= 7.9
            && $this->npcr     >= 99.6
            && $this->uaci     >= 30.0;
    }
}