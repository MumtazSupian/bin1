<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\DetailPembelian;
use App\Exports\PembelianExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Pelanggan;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $perPage = in_array((int) $request->get('perPage', 10), [10, 30, 50, 100]) ? (int) $request->get('perPage', 10) : 10;
        $pembelian = Pembelian::with('details.produk', 'pelanggan')
                        ->latest()
                        ->paginate($perPage)
                        ->appends(['perPage' => $perPage]);

        return view('pembelian.index', compact('pembelian', 'perPage'));
    }

    public function show($id)
    {
        $p = Pembelian::with('details.produk')->findOrFail($id);
        return response()->json($p);
    }

    public function create()
    {
        $produk = Produk::all();
        return view('pembelian.create', compact('produk'));
    }

    public function store(Request $request)
    {
        $total = 0;

        foreach ($request->produk as $item) {

            if ($item['qty'] <= 0) continue;

            $produk = Produk::find($item['id']);

            if ($item['qty'] > $produk->stok) {
                return back()->with('error', 'Stok ' . $produk->nama_produk . ' tidak cukup');
            }

            $subtotal = $item['qty'] * $produk->harga;
            $total += $subtotal;
        }

        $pembelian = Pembelian::create([
            'nama_pelanggan' => $request->nama_pelanggan ?? '-',
            'tanggal_pembelian' => now(),
            'total_harga' => $total,
            'dibuat_oleh' => \Illuminate\Support\Facades\Auth::user()->name
        ]);

        foreach ($request->produk as $item) {

            if ($item['qty'] <= 0) continue;

            $produk = Produk::find($item['id']);

            $subtotal = $item['qty'] * $produk->harga;

            DetailPembelian::create([
                'pembelian_id' => $pembelian->id,
                'produk_id' => $produk->id,
                'qty' => $item['qty'],
                'harga' => $produk->harga,
                'subtotal' => $subtotal,
            ]);

            $produk->stok -= $item['qty'];
            $produk->save();
        }

        return redirect()->route('pembelian.proses', $pembelian->id);
    }

    public function export()
    {
        return Excel::download(new PembelianExport, 'data_pembelian.xlsx');
    }

    public function proses($id)
    {
        $pembelian = Pembelian::with('details.produk')->findOrFail($id);

        return view('pembelian.form_pembayaran', compact('pembelian'));
    }

    public function cekMember(Request $request)
    {
        $pelanggan = Pelanggan::where('no_hp', $request->no_hp)->first();

        if (!$pelanggan) {
            return response()->json([
                'exists'   => false,
                'no_hp'    => $request->no_hp,
                'poin'     => 0,
                'is_first' => true,
            ]);
        }

        $isFirst = $pelanggan->pembelian()->count() === 0;

        return response()->json([
            'exists'   => true,
            'no_hp'    => $pelanggan->no_hp,
            'poin'     => $pelanggan->poin,
            'is_first' => $isFirst,
        ]);
    }

    public function struk($id)
    {
        $pembelian = Pembelian::with('details.produk')->findOrFail($id);
        $pelanggan = $pembelian->no_hp
            ? Pelanggan::where('no_hp', $pembelian->no_hp)->first()
            : null;

        $totalBayar   = session('struk_total_bayar', 0);
        $kembalian    = session('struk_kembalian', 0);
        $poinDidapat  = session('struk_poin_didapat', 0);

        return view('pembelian.struk', compact('pembelian', 'pelanggan', 'totalBayar', 'kembalian', 'poinDidapat'));
    }

    public function bayar(Request $request)
    {
        $request->validate([
            'pembelian_id' => 'required|exists:pembelians,id',
            'member_status' => 'required',
            'total_bayar'   => 'required|numeric',
        ]);

        $pembelian    = Pembelian::findOrFail($request->pembelian_id);
        $status       = $request->member_status;
        $totalBayar   = (float) $request->total_bayar;
        $poinDipakai  = 0;
        $poinDidapat  = 0;

        if ($status === 'member' && $request->no_hp) {
            $pelanggan = Pelanggan::where('no_hp', $request->no_hp)->first();

            if (!$pelanggan) {
                $pelanggan = Pelanggan::create([
                    'no_hp' => $request->no_hp,
                    'poin'  => 0,
                ]);
            }

            $isFirst     = $pelanggan->pembelian()->count() === 0;
            $maxPoin     = (int) min($pelanggan->poin, floor($pembelian->total_harga * 0.1));
            $poinDipakai = $isFirst ? 0 : (int) min((int) ($request->poin_dipakai ?? 0), $maxPoin);
            $poinDidapat = (int) floor($pembelian->total_harga * 0.1);

            $pelanggan->poin = $pelanggan->poin + $poinDidapat - $poinDipakai;
            $pelanggan->save();

            $pembelian->no_hp          = $request->no_hp;
            $pembelian->poin           = $poinDipakai;
            $pembelian->pelanggan_id   = $pelanggan->id;
            $pembelian->nama_pelanggan = $request->nama_pelanggan ?? '-';
        }

        $totalSetelahPoin = $pembelian->total_harga - $poinDipakai;
        $kembalian        = $totalBayar - $totalSetelahPoin;

        if ($status !== 'member') {
            $pembelian->nama_pelanggan = 'NON-MEMBER';
        }

        $pembelian->total_bayar = (int) $totalBayar;
        $pembelian->kembalian   = (int) $kembalian;
        $pembelian->save();

        session([
            'struk_total_bayar'  => $totalBayar,
            'struk_kembalian'    => $kembalian,
            'struk_poin_didapat' => $poinDidapat,
        ]);

        return redirect()->route('pembelian.struk', $pembelian->id);
    }
}
