@extends('layouts.master')

@section('content')
<h1 class="mb-4">Tentang Kami</h1>

<div class="row g-4">
    <!-- Card Profil Mahasiswa -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                Profil Pengembang
            </div>
            <div class="card-body">
                <p class="mb-3">
                    Selamat datang <strong>{{ $nama ?? 'Raditya Abdul Rafid' }}</strong>, dari kelas
                    <strong>{{ $kelas ?? 'D4SM-48-05' }}</strong> dengan NIM
                    <strong>{{ $nim ?? '707082400098' }}</strong>.
                </p>
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 140px;">Nama Lengkap</th>
                            <td>: {{ $nama ?? 'Raditya Abdul Rafid' }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>: {{ $kelas ?? 'D4SM-48-05' }}</td>
                        </tr>
                        <tr>
                            <th>NIM</th>
                            <td>: {{ $nim ?? '707082400098' }}</td>
                        </tr>
                        <tr>
                            <th>Program Studi</th>
                            <td>: D4 Teknologi Rekayasa Multimedia</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Card Tentang Aplikasi -->
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header">
                Tentang Aplikasi
            </div>
            <div class="card-body">
                <h5 class="card-title">Belajar Laravel 12</h5>
                <p class="card-text">
                    Aplikasi web ini dikembangkan sebagai media pembelajaran dan praktikum pemrograman web berbasis framework Laravel 12 dan Bootstrap 5.
                </p>
                <ul class="mb-0">
                    <li>Manajemen data produk (CRUD lengkap dengan modal konfirmasi).</li>
                    <li>Pengelolaan kategori produk dengan fitur pagination.</li>
                    <li>Struktur tampilan modular menggunakan Blade Template Engine.</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection