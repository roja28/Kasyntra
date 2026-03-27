<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use App\Models\DetailTransaksi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung penjualan hari ini
        $penjualanHariIni = Transaksi::whereDate('created_at', Carbon::today())
            ->sum('total_bayar');

        // Hitung total produk
        $totalProduk = Produk::count();

        // Hitung transaksi hari ini
        $transaksiHariIni = Transaksi::whereDate('created_at', Carbon::today())->count();

        // Hitung total kasir
        $totalKasir = User::role('kasir')->count();

        // Data grafik penjualan minggu ini (Senin - Minggu)
        $grafikPenjualan = collect();
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->startOfWeek()->addDays($i);
            $total = Transaksi::whereDate('created_at', $date)->sum('total_bayar');
            $grafikPenjualan->push([
                'tanggal' => $date,
                'total' => $total
            ]);
        }

        // Produk hampir habis (stok <= 5)
        $produkHampirHabis = Produk::where('stok', '<=', 5)
            ->where('stok', '>', 0)
            ->with('kategori')
            ->get();

        // Transaksi terbaru (5 transaksi terakhir)
        $transaksiTerbaru = Transaksi::with('kasir')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'penjualanHariIni',
            'totalProduk',
            'transaksiHariIni',
            'totalKasir',
            'grafikPenjualan',
            'produkHampirHabis',
            'transaksiTerbaru'
        ));
    }
}