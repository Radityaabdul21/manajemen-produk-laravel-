@extends('layouts.master')

@section('content')
<h1>Tambah Data Produk</h1>
<hr>
<div class="card">
    <div class="card-header">
        Form Tambah Produk
    </div>
    <div class="card-body">
       <form action="{{ url('/product') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Produk</label>
                <input type="text" name="name_product" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Stok Produk</label>
                <input type="number" name="stock_product" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Harga Produk</label>
                <input type="number" name="price_product" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi Produk</label>
                <textarea name="desc_product" class="form-control"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Kategori Produk</label>
                <select name="id_category" class="form-control">
                    <option value="1">Kategori 1</option>
                    <option value="2">Kategori 2</option>
                    <!-- Tambahkan opsi kategori lainnya jika diperlukan -->
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="/product" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection