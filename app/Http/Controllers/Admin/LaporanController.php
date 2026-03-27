<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        // Statistik utama
        $totalPendapatan = Transaksi::sum('total_bayar');
        $totalTransaksi = Transaksi::count();
        $rataRataTransaksi = $totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0;
        
        // Produk terlaris
        $produkTerlaris = DetailTransaksi::with('produk')
            ->select('produk_id')
            ->selectRaw('SUM(jumlah) as total_terjual')
            ->groupBy('produk_id')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Produk hampir habis (stok <= 5 dan > 0)
        $produkHampirHabis = Produk::where('stok', '<=', 5)
            ->where('stok', '>', 0)
            ->orderBy('stok')
            ->get();

        // Produk tidak laku (stok menumpuk)
        $produkTidakLaku = Produk::doesntHave('details')->get();

        // Distribusi metode pembayaran
        $metodePembayaran = Transaksi::select('metode_pembayaran')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('metode_pembayaran')
            ->get();

        // Performa kasir
        $performaKasir = Transaksi::with('kasir')
            ->select('kasir_id')
            ->selectRaw('COUNT(*) as jumlah_transaksi')
            ->selectRaw('SUM(total_bayar) as total_pendapatan')
            ->groupBy('kasir_id')
            ->orderByDesc('jumlah_transaksi')
            ->get();

        // Tren penjualan harian (7 hari terakhir)
        $trenPenjualan = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $tanggal = $date->format('Y-m-d');
            $pendapatan = Transaksi::whereDate('created_at', $tanggal)->sum('total_bayar');
            $transaksi = Transaksi::whereDate('created_at', $tanggal)->count();
            $trenPenjualan[] = [
                'tanggal' => $date->format('d M'),
                'pendapatan' => $pendapatan,
                'transaksi' => $transaksi
            ];
        }

        return view('admin.laporan.index', compact(
            'totalPendapatan',
            'totalTransaksi', 
            'rataRataTransaksi',
            'produkTerlaris',
            'produkHampirHabis',
            'produkTidakLaku',
            'metodePembayaran',
            'performaKasir',
            'trenPenjualan'
        ));
    }
}
