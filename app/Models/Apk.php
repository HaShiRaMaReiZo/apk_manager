<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Apk extends Model
{
    protected $fillable = [
        'app_name',
        'package_name',
        'version_name',
        'version_code',
        'file_path',
        'file_name',
        'file_size',
        'description',
        'release_notes',
        'is_active',
        'is_latest',
        'download_count'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_latest' => 'boolean',
        'version_code' => 'integer',
        'file_size' => 'integer',
        'download_count' => 'integer'
    ];

    /**
     * Get the download URL for the APK file
     */
    public function getDownloadUrlAttribute()
    {
        return route('apk.download', $this->id);
    }

    /**
     * Get the file size in human readable format
     */
    public function getFileSizeHumanAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    /**
     * Scope to get only active APKs
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get the latest version of each app
     */
    public function scopeLatest($query)
    {
        return $query->where('is_latest', true);
    }

    /**
     * Increment download count
     */
    public function incrementDownloadCount()
    {
        $this->increment('download_count');
    }
}
