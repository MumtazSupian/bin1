@extends('layouts.app')

@section('content')
<div class="container mt-4" style="max-width:500px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <div class="text-center mb-3">
                <h4 class="fw-bold">Struk Pembayaran</h4>
                <small class="text-muted">{{ \Carbon\Carbon::parse($pembelian->tanggal_pembelian)->format('d F Y') }}</small><br>
                <small class="text-muted">Kasir: {{ $pembelian->dibuat_oleh }}</small>
            </div>

            <hr>

            @foreach($pembelian->details as $detail)
            <div class="d-flex justify-content-between mb-1">
                <div>
                    <span>{{ $detail->produk->nama_produk }}</span><br>
                    <small class="text-muted">{{ $detail->qty }} x Rp {{ number_format($detail->harga,0,',','.') }}</small>
                </div>
                <div class="text-end">
                    Rp {{ number_format($detail->subtotal,0,',','.') }}
                </div>
            </div>
            @endforeach

            <hr>

            @if($pembelian->poin > 0)
                <div class="d-flex justify-content-between text-muted" style="text-decoration:line-through;">
                    <span>Total</span>
                    <span>Rp {{ number_format($pembelian->total_harga,0,',','.') }}</span>
                </div>
                <div class="d-flex justify-content-between text-success fw-semibold">
                    <span>Poin digunakan</span>
                    <span>- Rp {{ number_format($pembelian->poin,0,',','.') }}</span>
                </div>
                <div class="d-flex justify-content-between fw-bold fs-5 mt-1">
                    <span>Total setelah poin</span>
                    <span>Rp {{ number_format($pembelian->total_harga - $pembelian->poin,0,',','.') }}</span>
                </div>
            @else
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Total</span>
                    <span>Rp {{ number_format($pembelian->total_harga,0,',','.') }}</span>
                </div>
            @endif

            <div class="d-flex justify-content-between mt-1">
                <span>Total Bayar</span>
                <span>Rp {{ number_format($totalBayar,0,',','.') }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span>Kembalian</span>
                <span>Rp {{ number_format($kembalian,0,',','.') }}</span>
            </div>

            @if($pelanggan)
            <hr>
            <div class="alert alert-info mb-0 py-2">
                <strong>Member:</strong> {{ $pelanggan->no_hp }}<br>
                <strong>Poin didapat:</strong> +{{ number_format($poinDidapat,0,',','.') }}<br>
                <strong>Poin saat ini:</strong> {{ number_format($pelanggan->poin,0,',','.') }}
            </div>
            @endif

            <hr>

            <div class="d-flex gap-2 justify-content-center">
                <a href="{{ route('pembelian.index') }}" class="btn btn-primary">
                    Selesai
                </a>
                <button onclick="window.print()" class="btn btn-outline-secondary">
                    Print Struk
                </button>
            </div>

        </div>
    </div>
</div>
@endsection
