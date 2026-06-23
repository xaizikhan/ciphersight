<?php

namespace App\Helpers;

class ProjectHelper
{
    public static function formatStatus($status)
    {
        return match ($status) {
            'active' => 'Active',
            'inactive' => 'Inactive',
            'pending' => 'Pending',
            default => 'Unknown',
        };
    }

    public static function currencyFormat($amount)
    {
        return 'Rs ' . number_format($amount, 2);
    }

    public static function slugify($text)
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $text)));
    }

    public static  function formatBytes(int $bytes): string
    {
        if ($bytes >= 1073741824) return round($bytes / 1073741824, 2) . ' GB';
        if ($bytes >= 1048576)    return round($bytes / 1048576, 2)    . ' MB';
        if ($bytes >= 1024)       return round($bytes / 1024, 2)       . ' KB';
        return $bytes . ' B';
    }
}