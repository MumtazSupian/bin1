    <div class="modal fade {{ session('error_produk_id') == $p->id ? 'show' : '' }}" 
        id="stokModal{{ $p->id }}" tabindex="-1">

    <div class="modal-dialog">
        <form method="POST" action="{{ route('produk.updateStok', $p->id) }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Stok - {{ $p->nama_produk }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    @if ($errors->has('stok') && session('error_produk_id') == $p->id)
                        <div class="alert alert-danger">
                            {{ $errors->first('stok') }}
                        </div>
                    @endif

                    <label>Nama Produk</label>
                    <input type="text" 
                        name="nama_produk" 
                        value="{{ old('nama_produk', $p->nama_produk) }}" 
                        class="form-control" 
                        style="background-color: #e9ecef;" 
                        readonly>
                        
                    <label>Stok Baru</label>
                    <input type="number" 
                            name="stok" 
                            value="{{ old('stok') !== null ? old('stok') : $p->stok }}" 
                            class="form-control" 
                            min="0"
                            required>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary">Batal</button>
                    <button class="btn btn-primary">Simpan</button>
                        
                </div>
            </div>
        </form>
    </div>
    </div>

    @if(session('error_produk_id'))
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const modalId = "stokModal{{ session('error_produk_id') }}";
        const modalElement = document.getElementById(modalId);

        if (modalElement) {
            const modal = new bootstrap.Modal(modalElement);
            modal.show();
        }
    });
    </script>
    @endif