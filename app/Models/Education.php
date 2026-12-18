<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Education extends Model
{
    protected $table = 'educations';

    protected $fillable = ['institution', 'major', 'start_year', 'end_year'];

    protected static function booted(): void
    {
        // invalidation otomatis: data berubah, cache dihapus
        static::saved(fn () => Cache::forget('portfolio.educations'));
        static::deleted(fn () => Cache::forget('portfolio.educations'));
    }
}