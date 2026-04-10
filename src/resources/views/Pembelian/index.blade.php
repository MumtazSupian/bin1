@extends('layouts.app')

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card p-4">
        <h4>Data Pembelian</h4>


        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('pembelian.export') }}" class="btn btn-primary btn-sm rounded-2">
                Export Pembelian (.xlsx)
            </a>

            @if (in_array(Auth::user()->role, ['petugas']))
                <a href="{{ route('pembelian.create') }}" class="btn btn-success btn-sm rounded-2">
                    Tambah Pembelian
                </a>
            @endif
        </div>

        <div class="d-flex align-items-center gap-2 mb-3">
            <span class="text-muted small">Tampilkan</span>
            <select class="form-select form-select-sm" style="width:auto"
                onchange="window.location.href='{{ request()->url() }}?perPage='+this.value">
                @foreach ([10, 30, 50, 100] as $p)
                    <option value="{{ $p }}" {{ $perPage == $p ? 'selected' : '' }}>{{ $p }}</option>
                @endforeach
            </select>

        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total Harga</th>
                    <th>Dibuat Oleh</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pembelian as $p)
                    <tr>
                        <td class="text-nowrap">{{ $pembelian->firstItem() + $loop->index }}</td>
                        <td>{{ $p->nama_pelanggan && $p->nama_pelanggan !== '-' ? $p->nama_pelanggan : 'NON-MEMBER' }}</td>
                        <td class="text-nowrap">
                            {{ \Carbon\Carbon::parse($p->tanggal_pembelian)->translatedFormat('d F Y') }}
                        </td>
                        <td class="text-nowrap">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                        <td class="text-nowrap">{{ $p->dibuat_oleh }}</td>
                        <td class="text-nowrap">
                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                data-bs-target="#detailModal{{ $p->id }}">
                                Lihat
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>


        @foreach ($pembelian as $p)
            <div class="modal fade" id="detailModal{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">Detail Pembelian</h5>
                            <button class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <small>Member Status : {{ $p->pelanggan_id ? 'Member' : 'Non-Member' }}</small><br>
                                    @if ($p->no_hp)
                                        <small>No. HP : {{ $p->no_hp }}</small><br>
                                    @endif
                                    <small>Poin Member : {{ $p->pelanggan ? $p->pelanggan->poin : 0 }}</small>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small>Bergabung Sejak : {{ $p->created_at->translatedFormat('d F Y') }}</small>
                                </div>
                            </div>

                            <table class="table mt-1">
                                <thead>
                                    <tr>
                                        <th>Nama Produk</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Harga</th>
                                        <th class="text-end">Sub Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($p->details as $d)
                                        <tr>
                                            <td>{{ $d->produk->nama_produk }}</td>
                                            <td class="text-center">{{ $d->qty }}</td>
                                            <td class="text-end text-nowrap">Rp.
                                                {{ number_format($d->harga, 0, ',', '.') }}</td>
                                            <td class="text-end text-nowrap">Rp.
                                                {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan="3" class="text-end fw-bold">Total</td>
                                        <td class="text-end fw-bold text-nowrap">
                                            Rp. {{ number_format($p->total_harga - ($p->poin ?? 0), 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>

                            <div class="text-center mt-2">
                                <small class="text-muted">Dibuat pada :
                                    {{ $p->created_at->format('Y-m-d H:i:s') }}</small><br>
                                <small class="text-muted">Oleh : {{ $p->dibuat_oleh }}</small>
                            </div>

                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
