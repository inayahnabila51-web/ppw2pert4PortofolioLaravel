<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class PortfolioController extends Controller
{
    public function home()
    {
        $featured = Cache::remember('portfolio.featured', 1800, fn () =>
            Project::with('category')
                ->published()
                ->where('is_featured', true)
                ->latest()->take(6)->get());

        $skills = Cache::remember('portfolio.skills', 3600, fn () =>
            Skill::orderBy('name')->get());

        return view('home', compact('featured', 'skills'));
    }

    public function education()
    {
        $educations = Cache::remember('portfolio.educations', 3600, fn () =>
            Education::orderByDesc('start_year')->get());

        $experiences = Cache::remember('portfolio.experiences', 3600, fn () =>
            Experience::orderByDesc('start_year')->get());

        return view('education', compact('educations', 'experiences'));
    }

    public function projects(Request $request)
    {
        // Query search/filter/sort/paginate: TIDAK di-cache
        $query = Project::with('category', 'technologies')
            ->published()
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")))
            ->when($request->category, fn ($q, $c) =>
                $q->whereHas('category', fn ($w) => $w->where('slug', $c)))
            ->when($request->technology, fn ($q, $t) =>
                $q->whereHas('technologies', fn ($w) => $w->where('slug', $t)));

        switch ($request->query('sort')) {
            case 'terlama':
                $query->oldest();
                break;
            case 'az':
            case 'judul':
                $query->orderBy('title');
                break;
            case 'tanggal':
                $query->orderByDesc('project_date')->orderByDesc('id');
                break;
            default:
                $query->latest();
        }

        $projects = $query->paginate(9)->withQueryString();

        // Hanya dropdown kategori yang di-cache
        $categories = Cache::remember('portfolio.categories', 3600, fn () =>
            Category::orderBy('name')->get());

        $technologies = Technology::orderBy('name')->get();

        return view('projects', compact('projects', 'categories', 'technologies'));
    }

    public function show(Project $project)
    {
        abort_if($project->status !== 'published', 404);

        $project->load('category', 'technologies', 'images');

        return view('portofolio.project', compact('project'));
    }
}