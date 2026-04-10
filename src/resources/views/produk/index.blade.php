@extends('layouts.app')

@section('title', 'Produk')

@section('content')

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle-fill"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card p-4">
        <div class="d-flex justify-content-between mb-3">
            <h4>Produk</h4>
            @if (in_array(Auth::user()->role, ['admin']))
                <a href="{{ route('produk.create') }}" class="btn btn-primary">Tambah Produk</a>
            @endif
        </div>

        <table class="table align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Gambar</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    @if (in_array(Auth::user()->role, ['admin']))
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach ($produk as $p)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if ($p->gambar)
                                <img src="{{ asset('storage/' . $p->gambar) }}" width="100">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $p->nama_produk }}</td>
                        <td>Rp {{ number_format($p->harga) }}</td>
                        <td>{{ $p->stok }}</td>
                        @if (in_array(Auth::user()->role, ['admin']))
                            <td>
                                <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <button class="btn btn-info btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#stokModal{{ $p->id }}">
                                    Update Stok
                                </button>
                               
                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#deleteModal{{ $p->id }}">
                                    Hapus
                                </button>
                            </td>
                        @endif
                    </tr>

                    @include('produk.modal_stok')
                    <div class="modal fade" id="deleteModal{{ $p->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">

                                <div class="modal-header">
                                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>

                                <div class="modal-body">
                                    Yakin ingin menghapus produk <b>{{ $p->nama_produk }}</b>?
                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                        Batal
                                    </button>

                                    <form action="{{ route('produk.destroy', $p->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">
                                            Ya, Hapus
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </tbody>
        </table>
    </div>

@endsection
