@extends('layouts.app')

@section('content')

<div class="container mt-4">
    <h4 class="mb-4">Tambah Pembelian</h4>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-x-circle-fill me-1"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form action="{{ route('pembelian.store') }}" method="POST" id="form_pembelian">
        @csrf

        <div class="row g-4" id="produk_list">
            @foreach($produk as $p)
            <div class="col-md-3">
                <div class="card h-100 text-center shadow-sm border-0 rounded-4 p-3">
                    <div style="height:160px; display:flex; align-items:center; justify-content:center; overflow:hidden;">
                        @if($p->gambar)
                            <img src="{{ asset('storage/' . $p->gambar) }}"
                                 alt="{{ $p->nama_produk }}"
                                 style="max-height:160px; max-width:100%; object-fit:contain; border-radius:8px;">
                        @else
                            <div class="bg-secondary text-white d-flex align-items-center justify-content-center w-100 h-100 rounded-3">
                                No Image
                            </div>
                        @endif
                    </div>

                    <div class="card-body px-0 pb-0">
                        <h6 class="fw-bold mt-2">{{ $p->nama_produk }}</h6>
                        <p class="text-muted mb-1">Stok {{ $p->stok }}</p>
                        <p class="fw-semibold mb-3">Rp. {{ number_format($p->harga, 0, ',', '.') }}</p>

                        
                        <div class="d-flex justify-content-center align-items-center gap-3">
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3 minus">-</button>
                            <span class="qty-display fw-bold fs-5">0</span>
                            <button type="button" class="btn btn-outline-secondary btn-sm px-3 plus">+</button>
                        </div>

                        <input type="hidden" name="produk[{{ $p->id }}][id]" value="{{ $p->id }}">
                        <input type="hidden" name="produk[{{ $p->id }}][qty]" class="qty-val" value="0">

                        <p class="mt-2 text-muted">Sub Total <strong class="subtotal">Rp. 0</strong></p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-4">
            <h5>Total: Rp <span id="total">0</span></h5>
            <button type="submit" class="btn btn-primary mt-2 btn-sm rounded-2">Selanjutnya</button>
        </div>

    </form>
</div>

<script>
document.querySelectorAll('.card').forEach(card => {
    const plus    = card.querySelector('.plus');
    const minus   = card.querySelector('.minus');
    const display = card.querySelector('.qty-display');
    const hidden  = card.querySelector('.qty-val');
    const subtotalEl = card.querySelector('.subtotal');


    const hargaText = card.querySelector('.fw-semibold')?.innerText.replace(/[^0-9]/g, '');
    const stokText  = card.querySelector('.text-muted')?.innerText.replace(/[^0-9]/g, '');
    const harga = parseInt(hargaText) || 0;
    const stok  = parseInt(stokText)  || 0;

    if (!plus) return;

    plus.addEventListener('click', () => {
        let q = parseInt(display.innerText);
        if (q < stok) {
            q++;
            display.innerText = q;
            hidden.value = q;
        } else {
            alert('Stok tidak cukup!');
        }
        updateSubtotal();
    });

    minus.addEventListener('click', () => {
        let q = parseInt(display.innerText);
        if (q > 0) {
            q--;
            display.innerText = q;
            hidden.value = q;
        }
        updateSubtotal();
    });

    function updateSubtotal() {
        const q = parseInt(display.innerText);
        subtotalEl.innerText = 'Rp. ' + (q * harga).toLocaleString('id-ID');
        hitungTotal();
    }
});

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('.qty-val').forEach(el => {
        const card  = el.closest('.card');
        const harga = parseInt(card.querySelector('.fw-semibold')?.innerText.replace(/[^0-9]/g, '')) || 0;
        total += parseInt(el.value) * harga;
    });
    document.getElementById('total').innerText = total.toLocaleString('id-ID');
}
</script>

@endsection
