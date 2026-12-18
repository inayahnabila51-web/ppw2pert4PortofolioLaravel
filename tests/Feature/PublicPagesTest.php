<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function makeProject(string $title, string $status = 'published'): Project
    {
        return Project::create([
            'title'       => $title,
            'slug'        => \Illuminate\Support\Str::slug($title),
            'description' => 'Deskripsi '.$title,
            'status'      => $status,
        ]);
    }

    public function test_halaman_projects_bisa_dibuka(): void
    {
        $this->makeProject('Laravel Blog');

        $this->get('/projects')->assertOk()->assertSee('Laravel Blog');
    }

    public function test_search_memfilter_project(): void
    {
        $this->makeProject('Laravel Blog');
        $this->makeProject('Kotlin App');

        $this->get('/projects?search=Laravel')
            ->assertOk()
            ->assertSee('Laravel Blog')
            ->assertDontSee('Kotlin App');
    }

    public function test_detail_project_published_bisa_dibuka(): void
    {
        $project = $this->makeProject('Laravel Blog');

        $this->get('/projects/'.$project->slug)->assertOk();
    }

    public function test_project_draft_tidak_bisa_dibuka(): void
    {
        $draft = $this->makeProject('Rahasia', 'draft');

        $this->get('/projects/'.$draft->slug)->assertNotFound();
    }
}