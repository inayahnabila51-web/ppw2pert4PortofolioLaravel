@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Selamat Datang di Portfolio Saya</h1>
    <p>Ini adalah halaman Home.</p>

    <h3 class="mt-4">Project Unggulan</h3>
    <div class="row g-3">
        @forelse ($featured as $project)
            <div class="col-md-4">
                <div class="card h-100 shadow-sm">
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" class="card-img-top" alt="{{ $project->title }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">
                            <a href="{{ route('projects.show', $project) }}">{{ $project->title }}</a>
                        </h5>
                        <p class="card-text">{{ $project->short_description }}</p>
                        <span class="badge bg-primary">{{ $project->category->name ?? 'Tanpa kategori' }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><p>Belum ada project unggulan.</p></div>
        @endforelse
    </div>

    <h3 class="mt-4">Skills</h3>
    <ul class="list-group mb-4">
        @forelse ($skills as $skill)
            <li class="list-group-item d-flex justify-content-between">
                {{ $skill->name }}
                <span class="badge bg-warning text-dark">{{ $skill->level }}</span>
            </li>
        @empty
            <li class="list-group-item">Belum ada skill.</li>
        @endforelse
    </ul>
@endsection