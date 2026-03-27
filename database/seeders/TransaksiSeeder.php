<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class TransaksiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil user admin
        $user = User::where('email', 'admin@example.com')->first();
        
        if (!$user) {
            $this->command->error('User admin tidak ditemukan. Pastikan AdminSeeder sudah dijalankan.');
            return;
        }

        // Ambil produk pertama
        $produk = Produk::first();
        
        if (!$produk) {
            $this->command->error('Produk tidak ditemukan. Pastikan ada produk di database.');
            return;
        }

        // Buat transaksi
        $transaksi = Transaksi::create([
            'nomor_transaksi' => 'TRX-' . time(),
            'kasir_id' => $user->id,
            'total_harga' => $produk->harga_jual,
            'total_bayar' => $produk->harga_jual,
            'metode_pembayaran' => 'tunai'
        ]);

        // Buat detail transaksi
        DetailTransaksi::create([
            'transaksi_id' => $transaksi->id,
            'produk_id' => $produk->id,
            'jumlah' => 1,
            'harga_satuan' => $produk->harga_jual,
            'sub_total' => $produk->harga_jual
        ]);

        $this->command->info('Data transaksi berhasil ditambahkan!');
    }
}