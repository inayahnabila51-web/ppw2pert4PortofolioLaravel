<?php

namespace Tests\Feature;

use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class CategoryCacheTest extends TestCase
{
    use RefreshDatabase;

    public function test_cache_dibuang_saat_kategori_diubah(): void
    {
        $category = Category::create(['name' => 'Web', 'slug' => 'web']);

        Cache::put('portfolio.categories', 'lama');
        Cache::put('portfolio.featured', 'lama');

        $category->update(['name' => 'Web Application', 'slug' => 'web-application']);

        $this->assertFalse(Cache::has('portfolio.categories'));
        $this->assertFalse(Cache::has('portfolio.featured'));
    }
}