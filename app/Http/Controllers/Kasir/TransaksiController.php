<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Http\Controllers\Admin\NotificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class TransaksiController extends Controller
{
    public function index()
    {
        $kategoris = \App\Models\Kategori::all();
        return view('kasir.transaksi', compact('kategoris'));
    }

    public function riwayat(Request $request)
    {
        $query = Transaksi::where('kasir_id', Auth::id())
            ->with(['details.produk']);
        
        // Filter tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }
        
        // Filter metode pembayaran
        if ($request->filled('metode_pembayaran')) {
            $query->where('metode_pembayaran', $request->metode_pembayaran);
        }
        
        $transaksis = $query->latest()->paginate(10);
        
        return view('kasir.riwayat', compact('transaksis'));
    }

    public function cariProduk(Request $request)
    {
        $query = $request->input('q');
        
        $produks = Produk::where('status', 'aktif')
            ->where('stok', '>', 0)
            ->where(function($q) use ($query) {
                $q->where('nama', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%");
            })
            ->with('fotoUtama')
            ->get();

        return response()->json($produks);
    }

    public function simpanTransaksi(Request $request)
    {
        try {
            // Parse items from JSON string if needed
            $items = $request->input('items');
            if (is_string($items)) {
                $items = json_decode($items, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Format items tidak valid'
                    ], 400);
                }
            }
            
            // Replace request items with parsed array
            $request->merge(['items' => $items]);
            
            $request->validate([
                'items' => 'required|array',
                'items.*.id' => 'required|exists:produks,id',
                'items.*.qty' => 'required|integer|min:1',
                'diskon' => 'nullable|integer|min:0',
                'metode_pembayaran' => 'required|in:tunai,debit,kredit,qris',
                'uang_diterima' => 'required|integer|min:0',
            ]);

            // Generate nomor transaksi
            $nomor = 'TRX-' . date('Ymd') . '-' . str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);

            // Hitung total dan validasi stok
            $totalHarga = 0;
            $itemsWithPrices = [];
            
            foreach ($items as $item) {
                $produk = Produk::find($item['id']);
                if (!$produk) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Produk tidak ditemukan'
                    ], 400);
                }
                
                // Cek stok
                if ($item['qty'] > $produk->stok) {
                    return response()->json([
                        'success' => false,
                        'message' => "Stok produk {$produk->nama} tidak mencukupi."
                    ], 400);
                }
                
                $hargaSatuan = $produk->harga_jual;
                $subTotal = $item['qty'] * $hargaSatuan;
                $totalHarga += $subTotal;
                
                // Simpan data untuk digunakan nanti
                $itemsWithPrices[] = [
                    'id' => $item['id'],
                    'qty' => $item['qty'],
                    'harga_satuan' => $hargaSatuan,
                    'sub_total' => $subTotal,
                ];
            }

            // Proses diskon berdasarkan tipe
            $diskonInput = $request->diskon ?? 0;
            $diskonType = $request->diskon_type ?? 'nominal';
            
            if ($diskonType === 'persen') {
                // Diskon dalam persen
                $totalDiskon = $totalHarga * ($diskonInput / 100);
            } else {
                // Diskon dalam nominal (Rupiah)
                $totalDiskon = $diskonInput;
            }
            
            $totalBayar = $totalHarga - $totalDiskon;
            $uangDiterima = $request->uang_diterima;
            $kembalian = max(0, $uangDiterima - $totalBayar);

            // Simpan transaksi
            $transaksi = Transaksi::create([
                'nomor_transaksi' => $nomor,
                'kasir_id' => Auth::id(),
                'total_harga' => $totalHarga,
                'diskon' => $totalDiskon,  // Simpan diskon dalam Rupiah, bukan nilai input
                'total_bayar' => $totalBayar,
                'uang_diterima' => $uangDiterima,
                'kembalian' => $kembalian,
                'metode_pembayaran' => $request->metode_pembayaran,
            ]);

            // Simpan detail transaksi dan kurangi stok
            foreach ($itemsWithPrices as $item) {
                DetailTransaksi::create([
                    'transaksi_id' => $transaksi->id,
                    'produk_id' => $item['id'],
                    'jumlah' => $item['qty'],
                    'harga_satuan' => $item['harga_satuan'],
                    'sub_total' => $item['sub_total'],
                ]);

                // Kurangi stok
                $produk = Produk::find($item['id']);
                $produk->decrement('stok', $item['qty']);
            }

            // Buat notifikasi transaksi baru
            $notificationService = new NotificationService();
            $notificationService->checkTransaksiBaru();

            return response()->json([
                'success' => true,
                'message' => "Transaksi berhasil! Nomor: {$nomor}",
                'redirect' => route('kasir.transaksi.riwayat')
            ]);

        } catch (\Exception $e) {
            \Log::error('Transaksi error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat menyimpan transaksi'
            ], 500);
        }
    }

    public function cetakStruk($id)
    {
        $transaksi = Transaksi::with(['details.produk', 'kasir'])
            ->findOrFail($id);

        return view('kasir.struk', compact('transaksi'));
    }

    public function getProduk()
    {
        $produks = Produk::where('status', 'aktif')
            ->where('stok', '>', 0)
            ->with('fotoUtama')
            ->get();

        return response()->json($produks);
    }

    public function detail($id)
    {
        $transaksi = Transaksi::with(['details.produk', 'kasir'])
            ->where('kasir_id', Auth::id())
            ->findOrFail($id);

        return response()->json($transaksi);
    }
}