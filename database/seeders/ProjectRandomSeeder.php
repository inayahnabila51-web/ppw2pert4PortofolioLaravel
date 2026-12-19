<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class ProjectRandomSeeder extends Seeder
{
    public function run(): void
    {
        // JANGAN pakai truncate() di sini, nanti 10 data dari seeder pertama ikut terhapus

        $words = [
            'alpha', 'beta', 'cloud', 'delta', 'engine', 'forest', 'galaxy', 'harbor',
            'island', 'jungle', 'kernel', 'lantern', 'matrix', 'nebula', 'orbit', 'pixel',
            'quantum', 'river', 'signal', 'tunnel', 'vector', 'window', 'zenith', 'bridge',
            'canvas', 'dynamo', 'ember', 'falcon', 'glacier', 'horizon', 'impulse', 'journey',
            'knight', 'legend', 'meteor', 'nimbus', 'oasis', 'phoenix', 'quartz', 'rocket',
        ];
        $statuses = ['draft', 'published'];
        $used = [];

        // 25 project acak, judul dijaga tidak kembar
        while (count($used) < 25) {
            $title = ucwords(implode(' ', Arr::random($words, 3)));

            if (isset($used[$title])) {
                continue;
            }
            $used[$title] = true;

            Project::create([
                'title' => $title,
                'description' => ucfirst(implode(' ', Arr::random($words, 12))).'.',
                'status' => Arr::random($statuses),
            ]);
        }
    }
}