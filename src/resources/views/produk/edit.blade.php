@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')

    <div class="card p-4">
        <h4 class="mb-3">Edit Produk</h4>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-x-circle-fill"></i>
                <ul class="mb-0 mt-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('produk.update', $produk->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Produk</label>
                <input type="text" name="nama_produk" value="{{ $produk->nama_produk }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="harga" value="{{ $produk->harga }}" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ $produk->stok }}" class="form-control"
                    style="background-color: #e9ecef;" readonly>
            </div>

            <div class="mb-3">
                <label>Gambar (opsional)</label>
                <input type="file" name="gambar" class="form-control">
            </div>

            @if ($produk->gambar)
                <div class="mb-3">
                    <label>Gambar Saat Ini</label><br>
                    <img src="{{ asset('storage/' . $produk->gambar) }}" width="120" style="border-radius:8px;">
                </div>
            @endif

            <button class="btn btn-primary btn-sm rounded-2">Simpan</button>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary btn-sm rounded-2">Kembali</a>
        </form>
    </div>

@endsection
