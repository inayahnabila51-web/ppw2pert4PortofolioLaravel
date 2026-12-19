<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProjectTableSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel dulu supaya tidak dobel.
        // MySQL menolak truncate kalau ada foreign key (galeri), jadi cek FK dimatikan sebentar.
        // Postgres tidak perlu, karena truncate-nya sudah otomatis CASCADE.
        if (DB::getDriverName() === 'mysql') {
            Schema::withoutForeignKeyConstraints(fn () => Project::truncate());
        } else {
            Project::truncate();
        }

        for ($i = 1; $i <= 10; $i++) {
            Project::create([
                'title' => 'Project Judul Ke-' . $i,
                'description' => 'Deskripsi untuk project judul ke-' . $i,
                'status' => $i % 2 == 0 ? 'published' : 'draft',
            ]);
        }
    }
}