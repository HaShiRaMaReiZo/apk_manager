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
        'folder',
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

    public function getDownloadUrlAttribute()
    {
        return route('client.download', $this->id);
    }

    public function getFileSizeHumanAttribute()
    {
        $bytes = $this->file_size;
        $units = ['B', 'KB', 'MB', 'GB'];
        
        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }
        
        return round($bytes, 2) . ' ' . $units[$i];
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLatest($query)
    {
        return $query->where('is_latest', true);
    }

    public function incrementDownloadCount()
    {
        $this->increment('download_count');
    }
}
