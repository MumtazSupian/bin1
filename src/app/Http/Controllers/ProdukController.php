<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

public function store(Request $request)
{
    $request->validate([
        'nama_produk' => 'required|string|max:255',
        'harga' => 'required|numeric',
        'stok' => 'required|numeric',
        'gambar' => 'required|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $data = $request->only(['nama_produk', 'harga', 'stok']);

    if ($request->hasFile('gambar')) {
        
        $file = $request->file('gambar');
        $filename = time() . '_' . $file->getClientOriginalName();

        
        $path = $file->storeAs('produk', $filename, 'public');

        $data['gambar'] = $path;
    }

    Produk::create($data);

    return redirect()->route('produk.index')
                     ->with('success', 'Produk berhasil ditambahkan!');
}

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
{
    $produk = Produk::findOrFail($id);

    
    $request->validate([
        'nama_produk' => 'required',
        'harga' => 'required|numeric',
        'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    
    $data = $request->only(['nama_produk', 'harga']);

    
    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('produk', 'public');
    }

    $produk->update($data);

    return redirect()->route('produk.index')
                     ->with('success', 'Produk berhasil diupdate!');
}

    public function updateStok(Request $request, $id)
{
    try {
        $request->validate([
            'stok' => 'nullable|integer|min:0'
        ]);
    } catch (\Illuminate\Validation\ValidationException $e) {
        return redirect()
            ->route('produk.index')
            ->withErrors($e->validator)
            ->withInput()
            ->with('error_produk_id', $id);
    }

    $produk = Produk::findOrFail($id);


    $produk->stok = $request->stok ?? 0;

    $produk->save();

    return redirect()->route('produk.index')
                     ->with('success', 'Stok berhasil diupdate!');
}

    public function destroy($id)
    {
        Produk::findOrFail($id)->delete();
        return redirect()->route('produk.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }
}