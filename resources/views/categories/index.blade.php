@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="container">
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @foreach ($errors->all() as $error)<div class="alert alert-danger">{{ $error }}</div>@endforeach

    <h1>Kategori</h1>

    <form action="{{ route('admin.categories.store') }}" method="POST" class="row g-2 mb-4">
        @csrf
        <div class="col-md-6">
            <input type="text" name="name" class="form-control" placeholder="Nama kategori baru" value="{{ old('name') }}">
        </div>
        <div class="col-auto">
            <button class="btn btn-primary">Tambah</button>
        </div>
    </form>

    <table class="table">
        <tr><th>Nama</th><th>Slug</th><th>Jumlah Project</th><th></th></tr>
        @foreach ($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->slug }}</td>
                <td>{{ $category->projects_count }}</td>
                <td class="d-flex gap-2">
                    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                          onsubmit="return confirm('Hapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection