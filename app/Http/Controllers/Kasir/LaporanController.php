<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', Carbon::today()->toDateString());
        
        // Validasi tanggal
        $tanggalAwal = Carbon::parse($tanggal)->startOfDay();
        $tanggalAkhir = Carbon::parse($tanggal)->endOfDay();
        
        // 1. Ringkasan Hari Ini
        $transaksisHariIni = Transaksi::where('kasir_id', Auth::id())
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->get();
        
        $totalTransaksi = $transaksisHariIni->count();
        $totalPendapatan = $transaksisHariIni->sum('total_bayar');
        $rataRataTransaksi = $totalTransaksi > 0 ? $totalPendapatan / $totalTransaksi : 0;
        $totalProdukTerjual = DetailTransaksi::whereHas('transaksi', function($q) use ($tanggalAwal, $tanggalAkhir) {
            $q->where('kasir_id', Auth::id())
              ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir]);
        })->sum('jumlah');
        
        // 2. Grafik Penjualan Per Jam
        $penjualanPerJam = [];
        for ($jam = 8; $jam <= 22; $jam++) {
            $awal = Carbon::parse($tanggal)->setHour($jam)->setMinute(0)->setSecond(0);
            $akhir = Carbon::parse($tanggal)->setHour($jam)->setMinute(59)->setSecond(59);
            
            $pendapatan = Transaksi::where('kasir_id', Auth::id())
                ->whereBetween('created_at', [$awal, $akhir])
                ->sum('total_bayar');
            
            $penjualanPerJam[] = [
                'jam' => sprintf('%02d:00', $jam),
                'pendapatan' => $pendapatan
            ];
        }
        
        // 3. Produk Terlaris Hari Ini
        $produkTerlaris = DetailTransaksi::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(sub_total) as total_pendapatan'))
            ->whereHas('transaksi', function($q) use ($tanggalAwal, $tanggalAkhir) {
                $q->where('kasir_id', Auth::id())
                  ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir]);
            })
            ->groupBy('produk_id')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->with('produk')
            ->get();
        
        // 4. Transaksi Terbaru
        $transaksiTerbaru = Transaksi::where('kasir_id', Auth::id())
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->latest()
            ->limit(10)
            ->get();
        
        // 5. Perbandingan dengan Hari Sebelumnya
        $tanggalKemarin = Carbon::parse($tanggal)->subDay();
        $transaksisKemarin = Transaksi::where('kasir_id', Auth::id())
            ->whereDate('created_at', $tanggalKemarin)
            ->get();
        
        $totalPendapatanKemarin = $transaksisKemarin->sum('total_bayar');
        $persentasePerubahan = $totalPendapatanKemarin > 0 
            ? (($totalPendapatan - $totalPendapatanKemarin) / $totalPendapatanKemarin) * 100 
            : ($totalPendapatan > 0 ? 100 : 0);
        
        // 6. Metode Pembayaran
        $metodePembayaran = Transaksi::where('kasir_id', Auth::id())
            ->whereBetween('created_at', [$tanggalAwal, $tanggalAkhir])
            ->select('metode_pembayaran', DB::raw('COUNT(*) as jumlah'), DB::raw('SUM(total_bayar) as total'))
            ->groupBy('metode_pembayaran')
            ->get();
        
        return view('kasir.laporan', compact(
            'tanggal',
            'totalTransaksi',
            'totalPendapatan',
            'rataRataTransaksi',
            'totalProdukTerjual',
            'penjualanPerJam',
            'produkTerlaris',
            'transaksiTerbaru',
            'persentasePerubahan',
            'metodePembayaran'
        ));
    }
}