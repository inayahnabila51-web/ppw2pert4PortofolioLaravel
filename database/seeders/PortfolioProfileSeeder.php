<?php

namespace Database\Seeders;

use App\Models\Education;
use App\Models\Experience;
use Illuminate\Database\Seeder;

class PortfolioProfileSeeder extends Seeder
{
    public function run(): void
    {
        Education::updateOrCreate(
            ['institution' => 'Universitas Gadjah Mada'],
            ['major' => 'Teknologi Rekayasa Perangkat Lunak', 'start_year' => 2025, 'end_year' => null]
        );

        // GANTI start_year dengan tahun masuk SMA yang benar
        // (di halaman Education lamamu hanya tertulis 2022)
        Education::updateOrCreate(
            ['institution' => 'SMA Negeri 1 Palembang'],
            ['major' => null, 'start_year' => 2022, 'end_year' => 2022]
        );

        // CONTOH: ganti dengan pengalamanmu sendiri
        Experience::updateOrCreate(
            ['company' => 'Praktikum Pemrograman Web', 'position' => 'Mahasiswa Praktikan'],
            ['start_year' => 2026, 'end_year' => null, 'description' => 'Membangun aplikasi portofolio dengan Laravel.']
        );
    }
}