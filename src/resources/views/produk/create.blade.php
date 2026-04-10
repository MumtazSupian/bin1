@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')

<div class="card p-4">
    <h4 class="mb-3">Tambah Produk</h4>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle-fill me-1"></i>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama_produk" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="text" id="harga_display" class="form-control" placeholder="Masukkan harga" oninput="formatHarga(this)">
            <input type="hidden" name="harga" id="harga_value">
        </input>

        <div class="mb-3">
            <label>Stok</label>
            <input type="number" name="stok" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Gambar</label>
            <input type="file" name="gambar" class="form-control" onchange="previewImage(event)">
        </div>

        <div class="mb-3">
            <img id="preview" width="120" style="display:none; border-radius:8px;">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<script>
function formatHarga(input) {
    let raw = input.value.replace(/[^\d]/g, '');
    document.getElementById('harga_value').value = raw;
    if (raw) {
        input.value = 'Rp ' + parseInt(raw).toLocaleString('id-ID');
    } else {
        input.value = '';
    }
}

function previewImage(event){
    let reader = new FileReader();
    reader.onload = function(){
        let output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    }
    reader.readAsDataURL(event.target.files[0]);
}
</script>

@endsection