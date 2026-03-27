<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kategori;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat kategori jika belum ada
        $kategori = Kategori::firstOrCreate(['nama' => 'Elektronik']);

        // Buat produk jika belum ada
        $produk = Produk::firstOrCreate(
            ['sku' => 'SP001'],
            [
                'kategori_id' => $kategori->id,
                'nama' => 'Smartphone',
                'deskripsi' => 'Smartphone canggih',
                'harga_beli' => 3000000,
                'harga_jual' => 4000000,
                'stok' => 10
            ]
        );

        $this->command->info('Produk berhasil dibuat!');
    }
}