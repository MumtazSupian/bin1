@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-sm border-0">
            <div class="card-body">

                <h4 class="mb-4">Penjualan</h4>

                <div class="row">


                    <div class="col-md-6">
                        <h5>Produk yang dipilih</h5>

                        @foreach ($pembelian->details as $detail)
                            <div class="d-flex justify-content-between mb-2">
                                <div>
                                    <strong>{{ $detail->produk->nama_produk }}</strong>
                                    <small class="text-muted d-block">
                                        {{ $detail->qty }} x Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                    </small>
                                </div>
                                <div>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</div>
                            </div>
                        @endforeach

                        <hr>


                        <h5 id="total_display">
                            Total :
                            <span class="float-end">
                                Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}
                            </span>
                        </h5>


                        <div id="total_after_poin" class="d-none">
                            <h5 class="text-muted" style="text-decoration:line-through;">
                                Total :
                                <span class="float-end">
                                    Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}
                                </span>
                            </h5>
                            <h5 class="text-success">
                                Total setelah poin :
                                <span class="float-end" id="total_sesudah_val"></span>
                            </h5>
                        </div>
                    </div>


                    <div class="col-md-6">
                        <form method="POST" action="{{ route('pembelian.bayar') }}" id="form_bayar">
                            @csrf
                            <input type="hidden" name="pembelian_id" value="{{ $pembelian->id }}">
                            <input type="hidden" name="poin_dipakai" id="hidden_poin" value="0">
                            <input type="hidden" name="nama_pelanggan" id="hidden_nama" value="-">

                            {{-- PHASE 1: Input awal --}}
                            <div id="phase1">


                                <div class="mb-3">
                                    <label class="form-label">
                                        Member Status
                                        <small class="text-danger">Dapat juga membuat member</small>
                                    </label>
                                    <select name="member_status" id="member_status" class="form-select">
                                        <option value="non">Bukan Member</option>
                                        <option value="member">Member</option>
                                    </select>
                                </div>

                                <div class="mb-3 d-none" id="input_hp">
                                    <label class="form-label">
                                        No Telepon
                                        <small class="text-danger">(daftar/gunakan member)</small>
                                    </label>
                                    <input type="text" name="no_hp" id="no_hp_input" class="form-control">
                                </div>


                                <div class="mb-3">
                                    <label class="form-label">Total Bayar</label>
                                    <div style="position:relative;">
                                        <span id="rp_prefix"
                                            style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#555; pointer-events:none; display:none;">Rp</span>
                                        <input type="text" id="total_bayar_display" class="form-control" placeholder="0"
                                            autocomplete="off" style="padding-left:12px;">
                                    </div>
                                    <input type="hidden" name="total_bayar" id="total_bayar">
                                    <small class="text-danger d-none" id="warning_kurang">
                                        Uang yang dibayarkan masih kurang!
                                    </small>
                                </div>

                                <div class="text-end">
                                    <button type="button" class="btn btn-primary btn-sm rounded-2"
                                        id="btn_beli">Beli</button>
                                </div>
                            </div>


                            <div id="phase2_member" class="d-none">


                                <div class="mb-3">
                                    <label class="form-label">Nomor Member (identitas)</label>
                                    <input type="text" class="form-control bg-light" id="member_nama_display" readonly
                                        style="background:#f0f0f0;">
                                </div>


                                <div class="mb-3">
                                    <label class="form-label">Poin</label>
                                    <input type="text" class="form-control bg-light" id="poin_display" readonly>


                                    <div class="form-check mt-2 d-none" id="gunakan_poin_wrap">
                                        <input class="form-check-input" type="checkbox" id="gunakan_poin_check">
                                        <label class="form-check-label" for="gunakan_poin_check">Gunakan poin</label>
                                    </div>


                                    <small class="text-muted d-none" id="poin_first_msg">
                                        Pembelian pertama. Poin belum dapat ditukar.
                                    </small>
                                </div>


                                <div class="mb-3">
                                    <label class="form-label">Nama Member</label>
                                    <input type="text" class="form-control" id="nama_pelanggan_input"
                                        placeholder="Masukkan nama pelanggan">
                                </div>

                                <div class="text-end mt-3">
                                    <button type="submit" class="btn btn-primary">Selanjutnya</button>
                                </div>
                            </div>

                            <div id="phase2_non" class="d-none">
                                <div class="text-end mt-3">
                                    <button type="submit" class="btn btn-primary">Selanjutnya</button>
                                </div>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {

            const totalHarga = {{ $pembelian->total_harga }};
            const memberStatus = document.getElementById('member_status');
            const inputHp = document.getElementById('input_hp');
            const totalBayarEl = document.getElementById('total_bayar_display');
            const totalBayarHidden = document.getElementById('total_bayar');
            const warningKurang = document.getElementById('warning_kurang');
            const btnBeli = document.getElementById('btn_beli');
            const phase1 = document.getElementById('phase1');
            const phase2Member = document.getElementById('phase2_member');
            const phase2Non = document.getElementById('phase2_non');
            const hiddenPoin = document.getElementById('hidden_poin');
            const totalDisplay = document.getElementById('total_display');
            const totalAfterPoin = document.getElementById('total_after_poin');
            let maxPoin = 0;


            memberStatus.addEventListener('change', function() {
                inputHp.classList.toggle('d-none', this.value !== 'member');
            });


            totalBayarEl.addEventListener('input', function() {
                const raw = this.value.replace(/\D/g, '');
                this.value = raw ? parseInt(raw).toLocaleString('id-ID') : '';
                totalBayarHidden.value = raw || '';
                const val = parseInt(raw) || 0;
                const rpPrefix = document.getElementById('rp_prefix');
                if (raw) {
                    rpPrefix.style.display = 'block';
                    this.style.paddingLeft = '32px';
                } else {
                    rpPrefix.style.display = 'none';
                    this.style.paddingLeft = '12px';
                }
                warningKurang.classList.toggle('d-none', val >= totalHarga || !raw);
            });


            btnBeli.addEventListener('click', function() {
                const totalBayar = parseInt(totalBayarHidden.value) || 0;

                if (!totalBayarHidden.value) {
                    alert('Masukkan total bayar!');
                    return;
                }
                if (totalBayar < totalHarga) {
                    alert('Total bayar masih kurang dari harga pembelian!');
                    return;
                }

                if (memberStatus.value === 'member') {
                    const noHp = document.getElementById('no_hp_input').value.trim();
                    if (!noHp) {
                        alert('Masukkan nomor HP!');
                        return;
                    }

                    fetch(`/pembelian/cek-member?no_hp=${encodeURIComponent(noHp)}`, {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        })
                        .then(r => r.json())
                        .then(data => {

                            document.getElementById('member_nama_display').value = data.no_hp;


                            document.getElementById('poin_display').value = Number(data.poin)
                                .toLocaleString('id-ID');


                            maxPoin = Math.min(data.poin, Math.floor(totalHarga * 0.1));

                            if (data.is_first) {

                                document.getElementById('poin_first_msg').classList.remove('d-none');
                                document.getElementById('gunakan_poin_wrap').classList.add('d-none');
                                hiddenPoin.value = 0;
                            } else {

                                document.getElementById('poin_first_msg').classList.add('d-none');
                                document.getElementById('gunakan_poin_wrap').classList.remove('d-none');
                                document.getElementById('gunakan_poin_check').checked = false;
                                hiddenPoin.value = 0;
                            }

                            phase1.classList.add('d-none');
                            phase2Member.classList.remove('d-none');


                            const namaInput = document.getElementById('nama_pelanggan_input');
                            namaInput.value = '';
                            document.getElementById('hidden_nama').value = '-';
                            namaInput.addEventListener('input', function() {
                                document.getElementById('hidden_nama').value = this.value
                                .trim() || '-';
                            });
                        })
                        .catch(() => alert('Gagal mengambil data member. Coba lagi.'));

                } else {
                    document.getElementById('hidden_nama').value = 'NON-MEMBER';
                    phase1.classList.add('d-none');
                    phase2Non.classList.remove('d-none');
                }
            });


            document.getElementById('gunakan_poin_check').addEventListener('change', function() {
                if (this.checked && maxPoin > 0) {
                    hiddenPoin.value = maxPoin;
                    const sesudah = totalHarga - maxPoin;
                    document.getElementById('total_sesudah_val').textContent =
                        'Rp ' + sesudah.toLocaleString('id-ID');
                    totalDisplay.classList.add('d-none');
                    totalAfterPoin.classList.remove('d-none');
                } else {
                    hiddenPoin.value = 0;
                    totalDisplay.classList.remove('d-none');
                    totalAfterPoin.classList.add('d-none');
                }
            });

        });
    </script>
@endsection
