@extends('layouts.app')

@section('content')
    <div class="mb-4">

        <h3 class="fw-bold">Dashboard</h3>
    </div>


    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h5 class="fw-semibold">
                Selamat Datang,
                @if (auth()->user()->role === 'admin')
                    {{ auth()->user()->name }}!
                @else
                    Petugas {{ auth()->user()->name }}!
                @endif
            </h5>
            <small class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</small>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Penjualan Hari Ini</small>
                    <h4 class="fw-bold mt-1 text-primary">Rp {{ number_format($totalPenjualanHariIni, 0, ',', '.') }}</h4>
                    <small class="text-muted">{{ $totalTransaksiHariIni }} transaksi</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Penjualan Bulan Ini</small>
                    <h4 class="fw-bold mt-1 text-success">Rp {{ number_format($totalPenjualanBulanIni, 0, ',', '.') }}</h4>
                    <small class="text-muted">{{ now()->translatedFormat('F Y') }}</small>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Total Transaksi</small>
                    <h4 class="fw-bold mt-1 text-warning">{{ $totalTransaksi }}</h4>
                    <small class="text-muted">semua waktu</small>
                </div>
            </div>
        </div>
        @if (auth()->user()->role === 'admin')
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <small class="text-muted">Total Pengguna</small>
                        <h4 class="fw-bold mt-1 text-info">{{ $totalUser }}</h4>
                        <small class="text-muted">{{ $totalAdmin }} admin &bull; {{ $totalPetugas }} petugas</small>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Transaksi Terbaru</h6>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Tampilkan</span>
                    <select class="form-select form-select-sm" style="width:auto"
                        onchange="window.location.href='{{ request()->url() }}?perPage='+this.value">
                        @foreach ([10, 30, 50, 100] as $p)
                            <option value="{{ $p }}" {{ $perPage == $p ? 'selected' : '' }}>
                                {{ $p }}</option>
                        @endforeach
                    </select>

                </div>
            </div>
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Pelanggan</th>
                        <th>Produk</th>
                        <th class="text-end">Total Harga</th>
                        <th class="text-end">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $t)
                        <tr>
                            <td>{{ $transaksiTerbaru->firstItem() + $loop->index }}</td>
                            <td>{{ $t->nama_pelanggan && $t->nama_pelanggan !== '-' ? $t->nama_pelanggan : 'NON-MEMBER' }}
                            </td>
                            <td class="text-muted small">
                                {{ $t->details->map(fn($d) => $d->produk->nama_produk . ' x' . $d->qty)->join(', ') }}
                            </td>
                            <td class="text-end text-nowrap">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                            <td class="text-end text-nowrap">
                                {{ \Carbon\Carbon::parse($t->tanggal_pembelian)->translatedFormat('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada transaksi</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
