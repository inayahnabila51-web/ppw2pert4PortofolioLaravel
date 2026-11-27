@extends('layouts.app')

@section('title', 'Pesan Masuk')

@section('content')
<div class="container">
    <h1>Pesan Masuk</h1>
    <p class="text-muted">{{ $unreadCount }} pesan belum dibaca</p>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Subjek</th>
                    <th>Waktu Kirim</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($contacts as $contact)
                    <tr>
                        <td>{{ $contact->name }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->subject ?: '-' }}</td>
                        <td>{{ $contact->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if ($contact->is_read)
                                <span class="badge bg-secondary">Sudah dibaca</span>
                            @else
                                <span class="badge bg-danger">Belum dibaca</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-primary">Buka</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">Belum ada pesan masuk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $contacts->links() }}
</div>
@endsection