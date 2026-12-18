<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    protected static function booted(): void
    {
        // Setiap kategori disimpan / diubah / dihapus, buang cache-nya
        $clear = function () {
            Cache::forget('portfolio.categories');
            Cache::forget('portfolio.featured');
        };

        static::saved($clear);
        static::deleted($clear);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }
}