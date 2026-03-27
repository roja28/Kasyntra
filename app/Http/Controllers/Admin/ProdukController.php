<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use App\Models\FotoProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produks = Produk::with(['kategori', 'fotoUtama'])->latest()->get();
        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'sku'         => 'required|string|unique:produks,sku',
            'deskripsi'   => 'nullable|string',
            'harga_beli'  => 'required|integer|min:0',
            'harga_jual'  => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'status'      => 'required|in:aktif,nonaktif',
            'fotos'       => 'nullable|array',
            'fotos.*'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $produk = Produk::create($request->only([
            'nama', 'kategori_id', 'sku', 'deskripsi',
            'harga_beli', 'harga_jual', 'stok', 'status'
        ]));

        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $i => $foto) {
                $path = $foto->store('produk', 'public');
                FotoProduk::create([
                    'produk_id' => $produk->id,
                    'path'      => $path,
                    'is_utama'  => $i === 0,
                ]);
            }
        }

        return redirect()->route('admin.produk.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function show(Produk $produk)
    {
        $produk->load(['kategori', 'fotos']);
        return view('admin.produk.show', compact('produk'));
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::all();
        $produk->load('fotos');
        return view('admin.produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama'        => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'sku'         => 'required|string|unique:produks,sku,'.$produk->id,
            'deskripsi'   => 'nullable|string',
            'harga_beli'  => 'required|integer|min:0',
            'harga_jual'  => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'status'      => 'required|in:aktif,nonaktif',
            'fotos'       => 'nullable|array',
            'fotos.*'     => 'image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $produk->update($request->only([
            'nama', 'kategori_id', 'sku', 'deskripsi',
            'harga_beli', 'harga_jual', 'stok', 'status'
        ]));

        if ($request->hasFile('fotos')) {
            $adaUtama = $produk->fotos()->where('is_utama', true)->exists();
            foreach ($request->file('fotos') as $i => $foto) {
                $path = $foto->store('produk', 'public');
                FotoProduk::create([
                    'produk_id' => $produk->id,
                    'path'      => $path,
                    'is_utama'  => !$adaUtama && $i === 0,
                ]);
            }
        }

        return redirect()->route('admin.produk.index')
                         ->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy(Produk $produk)
    {
        foreach ($produk->fotos as $foto) {
            Storage::disk('public')->delete($foto->path);
        }
        $produk->delete();

        return redirect()->route('admin.produk.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }

    public function hapusFoto(Produk $produk, FotoProduk $foto)
    {
        Storage::disk('public')->delete($foto->path);
        $wasUtama = $foto->is_utama;
        $foto->delete();

        if ($wasUtama) {
            $produk->fotos()->first()?->update(['is_utama' => true]);
        }

        return back()->with('success', 'Foto berhasil dihapus!');
    }
}