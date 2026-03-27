<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function index()
    {
        return view('admin.export.index');
    }

    // Export Excel Laporan Penjualan
    public function exportPenjualan(Request $request)
    {
        \Log::info('Export Penjualan Excel called', [
            'tanggal_awal' => $request->input('tanggal_awal'),
            'tanggal_akhir' => $request->input('tanggal_akhir'),
            'user_id' => auth()->id()
        ]);

        $tanggal_awal = $request->input('tanggal_awal', Carbon::now()->startOfMonth()->toDateString());
        $tanggal_akhir = $request->input('tanggal_akhir', Carbon::now()->toDateString());

        \Log::info('Export Penjualan Excel - dates', [
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir
        ]);

        $transaksi = Transaksi::whereBetween('created_at', [
            $tanggal_awal . ' 00:00:00',
            $tanggal_akhir . ' 23:59:59'
        ])->with(['kasir', 'details.produk'])->get();

        \Log::info('Export Penjualan Excel - transaksi count', ['count' => $transaksi->count()]);

        return Excel::download(new \App\Exports\PenjualanExport($transaksi), 'laporan_penjualan_' . $tanggal_awal . '_to_' . $tanggal_akhir . '.xlsx');
    }

    // Export Excel Produk Terlaris
    public function exportProdukTerlaris(Request $request)
    {
        \Log::info('Export Produk Terlaris Excel called', [
            'tanggal_awal' => $request->input('tanggal_awal'),
            'tanggal_akhir' => $request->input('tanggal_akhir'),
            'user_id' => auth()->id()
        ]);

        $tanggal_awal = $request->input('tanggal_awal', Carbon::now()->startOfMonth()->toDateString());
        $tanggal_akhir = $request->input('tanggal_akhir', Carbon::now()->toDateString());

        \Log::info('Export Produk Terlaris Excel - dates', [
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir
        ]);

        $produk = DetailTransaksi::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(harga_satuan * jumlah) as total_pendapatan'))
            ->whereHas('transaksi', function($query) use ($tanggal_awal, $tanggal_akhir) {
                $query->whereBetween('created_at', [
                    $tanggal_awal . ' 00:00:00',
                    $tanggal_akhir . ' 23:59:59'
                ]);
            })
            ->groupBy('produk_id')
            ->with('produk')
            ->orderByDesc('total_terjual')
            ->get();

        \Log::info('Export Produk Terlaris Excel - produk count', ['count' => $produk->count()]);

        return Excel::download(new \App\Exports\ProdukTerlarisExport($produk), 'produk_terlaris_' . $tanggal_awal . '_to_' . $tanggal_akhir . '.xlsx');
    }

    // Export Excel Stok Produk
    public function exportStok()
    {
        $produk = Produk::with('kategori')->get();
        return Excel::download(new \App\Exports\StokExport($produk), 'stok_produk_' . Carbon::now()->format('Y-m-d') . '.xlsx');
    }

    // Export PDF Laporan Penjualan
    public function exportPenjualanPdf(Request $request)
    {
        $tanggal_awal = $request->input('tanggal_awal', Carbon::now()->startOfMonth()->toDateString());
        $tanggal_akhir = $request->input('tanggal_akhir', Carbon::now()->toDateString());

        $transaksi = Transaksi::whereBetween('created_at', [
            $tanggal_awal . ' 00:00:00',
            $tanggal_akhir . ' 23:59:59'
        ])->with(['kasir', 'details.produk'])->get();

        $pdf = Pdf::loadView('admin.export.penjualan_pdf', [
            'transaksi' => $transaksi,
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir
        ]);

        return $pdf->download('laporan_penjualan_' . $tanggal_awal . '_to_' . $tanggal_akhir . '.pdf');
    }

    // Export PDF Laporan Penjualan (GET method)
    public function exportPenjualanPdfGet(Request $request)
    {
        $tanggal_awal = $request->input('tanggal_awal', Carbon::now()->startOfMonth()->toDateString());
        $tanggal_akhir = $request->input('tanggal_akhir', Carbon::now()->toDateString());

        $transaksi = Transaksi::whereBetween('created_at', [
            $tanggal_awal . ' 00:00:00',
            $tanggal_akhir . ' 23:59:59'
        ])->with(['kasir', 'details.produk'])->get();

        $pdf = Pdf::loadView('admin.export.penjualan_pdf', [
            'transaksi' => $transaksi,
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir
        ]);

        return $pdf->download('laporan_penjualan_' . $tanggal_awal . '_to_' . $tanggal_akhir . '.pdf');
    }

    // Export PDF Produk Terlaris
    public function exportProdukTerlarisPdf(Request $request)
    {
        $tanggal_awal = $request->input('tanggal_awal', Carbon::now()->startOfMonth()->toDateString());
        $tanggal_akhir = $request->input('tanggal_akhir', Carbon::now()->toDateString());

        $produk = DetailTransaksi::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(harga_satuan * jumlah) as total_pendapatan'))
            ->whereHas('transaksi', function($query) use ($tanggal_awal, $tanggal_akhir) {
                $query->whereBetween('created_at', [
                    $tanggal_awal . ' 00:00:00',
                    $tanggal_akhir . ' 23:59:59'
                ]);
            })
            ->groupBy('produk_id')
            ->with('produk')
            ->orderByDesc('total_terjual')
            ->get();

        $pdf = Pdf::loadView('admin.export.produk_terlaris_pdf', [
            'produk' => $produk,
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir
        ]);

        return $pdf->download('produk_terlaris_' . $tanggal_awal . '_to_' . $tanggal_akhir . '.pdf');
    }

    // Export PDF Produk Terlaris (GET method)
    public function exportProdukTerlarisPdfGet(Request $request)
    {
        $tanggal_awal = $request->input('tanggal_awal', Carbon::now()->startOfMonth()->toDateString());
        $tanggal_akhir = $request->input('tanggal_akhir', Carbon::now()->toDateString());

        $produk = DetailTransaksi::select('produk_id', DB::raw('SUM(jumlah) as total_terjual'), DB::raw('SUM(harga_satuan * jumlah) as total_pendapatan'))
            ->whereHas('transaksi', function($query) use ($tanggal_awal, $tanggal_akhir) {
                $query->whereBetween('created_at', [
                    $tanggal_awal . ' 00:00:00',
                    $tanggal_akhir . ' 23:59:59'
                ]);
            })
            ->groupBy('produk_id')
            ->with('produk')
            ->orderByDesc('total_terjual')
            ->get();

        $pdf = Pdf::loadView('admin.export.produk_terlaris_pdf', [
            'produk' => $produk,
            'tanggal_awal' => $tanggal_awal,
            'tanggal_akhir' => $tanggal_akhir
        ]);

        return $pdf->download('produk_terlaris_' . $tanggal_awal . '_to_' . $tanggal_akhir . '.pdf');
    }

    // Export PDF Stok Produk
    public function exportStokPdf()
    {
        $produk = Produk::with('kategori')->get();
        
        $pdf = Pdf::loadView('admin.export.stok_pdf', [
            'produk' => $produk
        ]);

        return $pdf->download('stok_produk_' . Carbon::now()->format('Y-m-d') . '.pdf');
    }
}