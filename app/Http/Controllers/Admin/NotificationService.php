<?php

namespace App\Http\Controllers\Admin;

use App\Models\Notification;
use App\Models\Produk;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class NotificationService
{
    public function checkStokHampirHabis()
    {
        $produks = Produk::where('stok', '<=', 5)->get();
        foreach ($produks as $produk) {
            Notification::create([
                'type' => 'stok_habis',
                'title' => 'Stok Hampir Habis',
                'message' => "Stok '{$produk->nama}' tinggal {$produk->stok} lagi!",
                'icon' => '⚠️',
                'color' => 'red',
                'action_url' => '/admin/stok'
            ]);
        }
    }

    public function checkProdukTerlaris()
    {
        $tanggal = now()->subDays(7);
        
        $produkTerlaris = Transaksi::where('transaksis.created_at', '>=', $tanggal)
            ->join('detail_transaksis', 'transaksis.id', '=', 'detail_transaksis.transaksi_id')
            ->join('produks', 'detail_transaksis.produk_id', '=', 'produks.id')
            ->select('produks.id', 'produks.nama', DB::raw('SUM(detail_transaksis.jumlah) as total_terjual'))
            ->groupBy('produks.id', 'produks.nama')
            ->orderByDesc('total_terjual')
            ->limit(1)
            ->first();

        if ($produkTerlaris && $produkTerlaris->total_terjual >= 10) {
            Notification::create([
                'type' => 'produk_terlaris',
                'title' => 'Produk Terlaris',
                'message' => "Produk '{$produkTerlaris->nama}' terjual {$produkTerlaris->total_terjual} unit dalam 7 hari terakhir!",
                'icon' => '🔥',
                'color' => 'green',
                'action_url' => '/admin/laporan'
            ]);
        }
    }

    public function checkTransaksiBaru()
    {
        $transaksiBaru = Transaksi::where('created_at', '>=', now()->subMinutes(5))->count();
        
        if ($transaksiBaru > 0) {
            Notification::create([
                'type' => 'transaksi_baru',
                'title' => 'Transaksi Baru',
                'message' => "Ada {$transaksiBaru} transaksi baru dalam 5 menit terakhir!",
                'icon' => '💰',
                'color' => 'blue',
                'action_url' => '/admin/transaksi'
            ]);
        }
    }

    public function generateAllNotifications()
    {
        $this->checkStokHampirHabis();
        $this->checkProdukTerlaris();
        $this->checkTransaksiBaru();
    }
}