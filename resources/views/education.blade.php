@extends('layouts.app')

@section('title', 'Education')

@section('content')
    <h1>Riwayat Pendidikan</h1>
    <ul class="list-group mb-4">
        @forelse ($educations as $edu)
            <li class="list-group-item">
                <strong>{{ $edu->institution }}</strong>
                @if ($edu->major) &mdash; {{ $edu->major }} @endif
                <span class="text-muted">({{ $edu->start_year }} - {{ $edu->end_year ?? 'sekarang' }})</span>
            </li>
        @empty
            <li class="list-group-item">Belum ada data pendidikan.</li>
        @endforelse
    </ul>

    <h2>Pengalaman</h2>
    <ul class="list-group mb-4">
        @forelse ($experiences as $exp)
            <li class="list-group-item">
                <strong>{{ $exp->position }}</strong> di {{ $exp->company }}
                <span class="text-muted">({{ $exp->start_year }} - {{ $exp->end_year ?? 'sekarang' }})</span>
                @if ($exp->description)
                    <div class="small">{{ $exp->description }}</div>
                @endif
            </li>
        @empty
            <li class="list-group-item">Belum ada pengalaman.</li>
        @endforelse
    </ul>
@endsection