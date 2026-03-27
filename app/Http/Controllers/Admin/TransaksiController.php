<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with(['kasir', 'details.produk'])
            ->latest();

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // Filter berdasarkan kasir
        if ($request->filled('kasir_id')) {
            $query->where('kasir_id', $request->kasir_id);
        }

        // Filter berdasarkan metode pembayaran
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }

        $transaksis = $query->paginate(10);
        $kasirs = User::role('kasir')->get();

        return view('admin.transaksi.index', compact('transaksis', 'kasirs'));
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['kasir', 'details.produk']);
        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function destroy(Transaksi $transaksi)
    {
        // Kembalikan stok produk
        foreach ($transaksi->details as $detail) {
            $produk = $detail->produk;
            $produk->increment('stok', $detail->jumlah);
        }

        $transaksi->details()->delete();
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil dibatalkan dan stok dikembalikan');
    }

    public function cetakStruk(Transaksi $transaksi)
    {
        $transaksi->load(['kasir', 'details.produk']);
        return view('kasir.struk', compact('transaksi'));
    }
}