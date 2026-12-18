<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_projects_hanya_menampilkan_yang_published(): void
    {
        Project::create(['title' => 'Tampil', 'slug' => 'tampil', 'description' => 'x', 'status' => 'published']);
        Project::create(['title' => 'Sembunyi', 'slug' => 'sembunyi', 'description' => 'x', 'status' => 'draft']);

        $this->getJson('/api/projects')
            ->assertOk()
            ->assertJsonStructure(['data'])
            ->assertJsonFragment(['slug' => 'tampil'])
            ->assertJsonMissing(['slug' => 'sembunyi']);
    }

    public function test_api_detail_project_dan_daftar_pendukung(): void
    {
        Project::create(['title' => 'Tampil', 'slug' => 'tampil', 'description' => 'x', 'status' => 'published']);

        $this->getJson('/api/projects/tampil')->assertOk();
        $this->getJson('/api/categories')->assertOk();
        $this->getJson('/api/technologies')->assertOk();
    }
}