@extends('layouts.app')

@section('title', 'Detail Pesan')

@section('content')
<div class="container">
    <h1 class="h3">{{ $contact->subject ?: '(Tanpa subjek)' }}</h1>

    <p class="text-muted">
        Dari <strong>{{ $contact->name }}</strong> ({{ $contact->email }})
        &bull; {{ $contact->created_at->format('d M Y H:i') }}
        <span class="badge bg-secondary">Sudah dibaca</span>
    </p>

    <div class="card mb-3">
        <div class="card-body">
            <p class="mb-0" style="white-space: pre-line;">{{ $contact->message }}</p>
        </div>
    </div>

    <a href="{{ route('admin.contacts.index') }}">&larr; Kembali ke daftar pesan</a>
</div>
@endsection