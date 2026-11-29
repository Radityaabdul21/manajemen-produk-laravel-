@extends('layouts.master')

@section('content')
<h1 class="mb-4">Daftar Kategori</h1>
<a href="/category/create" class="btn btn-primary mb-3">Tambah Kategori</a>

@if (session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
@endif

<div class="card">
    <div class="card-header">
        Produk Kami
    </div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Kategori</th>
                    <th scope="col">Deskripsi</th>
                    <th scope="col">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_kategori as $item)
                <tr>
                    <th scope="row">{{ ($data_kategori->perPage() * ($data_kategori->currentPage() - 1)) + $loop->iteration }}</th>
                    <td>{{ $item->category_name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        <a href="/category/{{ $item->id_category }}/edit" class="btn btn-warning">Edit</a>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal"
                            data-bs-target="#hapus{{ $item->id_category }}">
                            Hapus
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div>
            {{ $data_kategori->links('pagination::bootstrap-5') }}
            Halaman : {{ $data_kategori->currentPage() }} <br />
            Jumlah Data : {{ $data_kategori->total() }} <br />
            Data Per Halaman : {{ $data_kategori->perPage() }} <br />
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
@foreach ($data_kategori as $item)
<div class="modal fade" id="hapus{{ $item->id_category }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="/category/{{ $item->id_category }}" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">KONFIRMASI ULANG !!!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Apakah anda yakin akan menghapus data {{ $item->category_name }} ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Hapus Data</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection