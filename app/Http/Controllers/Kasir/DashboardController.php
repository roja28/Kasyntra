<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        // Hitung transaksi hari ini
        $transaksiHariIni = Transaksi::whereDate('created_at', $today)->count();

        // Hitung pendapatan hari ini
        $pendapatanHariIni = Transaksi::whereDate('created_at', $today)->sum('total_bayar');

        // Hitung pelanggan unik hari ini
        $pelangganHariIni = Transaksi::whereDate('created_at', $today)
            ->distinct('kasir_id')
            ->count('kasir_id');

        // Hitung produk terjual hari ini
        $produkTerjual = DetailTransaksi::whereHas('transaksi', function($query) use ($today) {
            $query->whereDate('created_at', $today);
        })->sum('jumlah');

        // Transaksi terbaru (5 terakhir)
        $transaksiTerbaru = Transaksi::with('kasir')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Produk terlaris hari ini
        $produkTerlaris = DetailTransaksi::select('produk_id')
            ->selectRaw('SUM(jumlah) as total_qty')
            ->whereHas('transaksi', function($query) use ($today) {
                $query->whereDate('created_at', $today);
            })
            ->groupBy('produk_id')
            ->with(['produk' => function($query) {
                $query->select('id', 'nama');
            }])
            ->orderByDesc('total_qty')
            ->limit(5)
            ->get();

        // Hitung maxQty untuk visualisasi
        $maxQty = $produkTerlaris->max('total_qty') ?? 1;

        return view('kasir.dashboard', compact(
            'transaksiHariIni',
            'pendapatanHariIni',
            'pelangganHariIni',
            'produkTerjual',
            'transaksiTerbaru',
            'produkTerlaris',
            'maxQty'
        ));
    }
}
