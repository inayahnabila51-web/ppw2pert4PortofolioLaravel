@extends('layouts.app')
@section('title', 'Edit Kategori')
@section('content')
<div class="container">
    <h1>Edit Kategori</h1>
    @foreach ($errors->all() as $error)<div class="alert alert-danger">{{ $error }}</div>@endforeach
    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $category->name) }}">
        </div>
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection