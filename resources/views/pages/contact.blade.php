@extends('layouts.master')

@section('content')
<h1 class="mb-4">Kontak Kami</h1>

@if (session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
@endif

<div class="row g-4">
    <!-- Card Informasi Kontak -->
    <div class="col-md-5">
        <div class="card h-100">
            <div class="card-header">
                Informasi Kontak
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tbody>
                        <tr>
                            <th style="width: 130px;">Nama Aplikasi</th>
                            <td>: Belajar Laravel 12</td>
                        </tr>
                        <tr>
                            <th>Alamat</th>
                            <td>: Jl. Telekomunikasi No. 1, Bandung</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>: admin@belajarlaravel.test</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>: +62 812-3456-7890</td>
                        </tr>
                        <tr>
                            <th>Jam Operasional</th>
                            <td>: Senin – Jumat, 08.00 – 17.00 WIB</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Card Form Kirim Pesan -->
    <div class="col-md-7">
        <div class="card h-100">
            <div class="card-header">
                Kirim Pesan
            </div>
            <div class="card-body">
                <form action="{{ url('/contact') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="nama@email.com" required>
                    </div>
                    <div class="mb-3">
                        <label for="pesan" class="form-label">Pesan</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Tulis pesan Anda di sini..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection