@extends('layouts.master')

@section('content')
<h1 class="mb-4">Edit Kategori Produk</h1>

<div class="card">
    <div class="card-header">
        Form Edit Kategori
    </div>
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/category/{{ $kategori->id_category }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="category_name" class="form-label">Nama Kategori</label>
                <input type="text" id="category_name" name="category_name" class="form-control"
                    value="{{ old('category_name', $kategori->category_name) }}">
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $kategori->description) }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
            <a href="/category" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection