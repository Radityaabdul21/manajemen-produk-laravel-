@extends('layouts.master')

@section('content')
<!-- Banner Utama -->
<div class="card mb-4">
    <div class="card-body p-4 p-md-5">
        <h1 class="display-6 fw-bold mb-3">Selamat Datang di Belajar Laravel 12</h1>
        <p class="text-muted mb-4" style="max-width: 650px;">
            Aplikasi manajemen data produk dan kategori berbasis framework Laravel 12 dan Bootstrap 5. Gunakan menu di bawah atau navigasi di atas untuk mulai mengelola data.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ url('/product') }}" class="btn btn-primary">Lihat Produk Kami</a>
            <a href="{{ url('/category') }}" class="btn btn-outline-primary">Kelola Kategori</a>
        </div>
    </div>
</div>

<!-- Ringkasan Fitur -->
<div class="row g-4">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                Produk Kami
            </div>
            <div class="card-body d-flex flex-column">
                <p class="card-text text-muted flex-grow-1">
                    Kelola seluruh data produk mulai dari nama, stok, harga, hingga deskripsi dengan fitur tambah, edit, detail, dan hapus data.
                </p>
                <a href="{{ url('/product') }}" class="btn btn-primary btn-sm align-self-start">Buka Produk</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                Kategori Produk
            </div>
            <div class="card-body d-flex flex-column">
                <p class="card-text text-muted flex-grow-1">
                    Atur pengelompokan produk berdasarkan kategori tertentu secara terstruktur lengkap dengan pagination data.
                </p>
                <a href="{{ url('/category') }}" class="btn btn-primary btn-sm align-self-start">Buka Kategori</a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-header">
                Informasi & Bantuan
            </div>
            <div class="card-body d-flex flex-column">
                <p class="card-text text-muted flex-grow-1">
                    Lihat profil pengembang aplikasi pada halaman Tentang Kami atau kirimkan pertanyaan melalui halaman Kontak.
                </p>
                <div class="d-flex gap-2">
                    <a href="{{ url('/about') }}" class="btn btn-outline-primary btn-sm">Tentang Kami</a>
                    <a href="{{ url('/contact') }}" class="btn btn-outline-secondary btn-sm">Kontak</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection