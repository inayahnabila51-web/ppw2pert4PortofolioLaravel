<?php

use App\Http\Controllers\ContactAdminController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use App\Http\Controllers\SkillController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

// ===== PUBLIK =====
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/about', fn () => view('about'))->name('about');
Route::get('/education', [PortfolioController::class, 'education'])->name('education');

Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/projects/{project:slug}', [PortfolioController::class, 'show'])
    ->name('projects.show');

// Contact: tampil form (GET), kirim pesan (POST, maks 3 per menit per IP)
Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

// ===== WAJIB LOGIN + ADMIN =====
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin: /post/projects  |  nama route: admin.projects.*
    Route::prefix('post')->name('admin.')->group(function () {
        Route::get('/projects-trash', [ProjectController::class, 'trash'])->name('projects.trash');
        Route::put('/projects/{id}/restore', [ProjectController::class, 'restore'])->name('projects.restore');
        Route::delete('/projects/{id}/force-delete', [ProjectController::class, 'forceDelete'])->name('projects.forceDelete');
        Route::resource('projects', ProjectController::class);

        // Gallery
        Route::post('/projects/{project}/images', [ProjectGalleryController::class, 'store'])->name('projects.images.store');
        Route::put('/projects/{project}/images/{image}', [ProjectGalleryController::class, 'update'])->name('projects.images.update');
        Route::delete('/projects/{project}/images/{image}', [ProjectGalleryController::class, 'destroy'])->name('projects.images.destroy');


        // Kategori
        Route::resource('categories', CategoryController::class)->except(['show', 'create']);
        
        // Pesan masuk
        Route::resource('contacts', ContactAdminController::class)->only(['index', 'show']);

        // Latihan 2: bersihkan cache portfolio
        Route::post('/cache/clear', [DashboardController::class, 'clearCache'])->name('cache.clear');
    });

    Route::resource('skills', SkillController::class)->only(['index', 'edit', 'update']);

    Route::get('/post/profile-saya', fn () => view('profile-saya'))->name('profile.saya');
});

require __DIR__.'/auth.php';