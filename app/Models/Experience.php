<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Experience extends Model
{
    protected $fillable = ['company', 'position', 'start_year', 'end_year', 'description'];

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget('portfolio.experiences'));
        static::deleted(fn () => Cache::forget('portfolio.experiences'));
    }
}