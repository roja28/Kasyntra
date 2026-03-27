<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori');

        // Filter berdasarkan kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter stok rendah
        if ($request->filled('stok_filter')) {
            if ($request->stok_filter == 'rendah') {
                $query->where('stok', '<=', 5);
            } elseif ($request->stok_filter == 'habis') {
                $query->where('stok', '=', 0);
            }
        }

        $produks = $query->latest()->paginate(10);
        $kategoris = \App\Models\Kategori::all();

        return view('admin.stok.index', compact('produks', 'kategoris'));
    }

    public function updateStok(Request $request, Produk $produk)
    {
        $request->validate([
            'stok' => 'required|integer|min:0',
            'keterangan' => 'nullable|string|max:255',
        ]);

        $oldStok = $produk->stok;
        $newStok = $request->stok;
        $selisih = $newStok - $oldStok;

        $produk->update([
            'stok' => $newStok,
        ]);

        // Catat riwayat perubahan stok
        DB::table('riwayat_stok')->insert([
            'produk_id' => $produk->id,
            'stok_awal' => $oldStok,
            'stok_akhir' => $newStok,
            'selisih' => $selisih,
            'keterangan' => $request->keterangan ?? 'Update stok manual oleh admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.stok.index')
            ->with('success', 'Stok produk berhasil diperbarui');
    }

    public function riwayat()
    {
        $riwayats = DB::table('riwayat_stok')
            ->join('produks', 'riwayat_stok.produk_id', '=', 'produks.id')
            ->select('riwayat_stok.*', 'produks.nama as produk_nama')
            ->latest()
            ->paginate(10);

        return view('admin.stok.riwayat', compact('riwayats'));
    }
}