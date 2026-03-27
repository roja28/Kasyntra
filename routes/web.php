<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboard;

Route::get('/', function () {
    if (auth()->check()) {
        if (auth()->user()->hasRole('admin')) {
            return redirect('/admin/dashboard');
        }
        return redirect('/kasir/dashboard');
    }
    return redirect('/login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// API routes for notifications
Route::middleware('auth')->group(function () {
    Route::get('/api/notifications', [\App\Http\Controllers\Admin\NotificationController::class, 'index']);
    Route::post('/api/notifications/{id}/read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAsRead']);
    Route::post('/api/notifications/mark-all-read', [\App\Http\Controllers\Admin\NotificationController::class, 'markAllAsRead']);
});

// Admin routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::resource('kategori', \App\Http\Controllers\Admin\KategoriController::class);
    Route::delete('produk/{produk}/foto/{foto}', [\App\Http\Controllers\Admin\ProdukController::class, 'hapusFoto'])->name('produk.hapusFoto');
    Route::resource('produk', \App\Http\Controllers\Admin\ProdukController::class);
    
    Route::resource('kasir', \App\Http\Controllers\Admin\KasirController::class);
    Route::get('kasir/{kasir}/reset-password', [\App\Http\Controllers\Admin\KasirController::class, 'resetPassword'])->name('kasir.reset-password');
    Route::put('kasir/{kasir}/reset-password', [\App\Http\Controllers\Admin\KasirController::class, 'updatePassword'])->name('kasir.update-password');
    
    Route::resource('transaksi', \App\Http\Controllers\Admin\TransaksiController::class);
    Route::get('transaksi/{transaksi}/cetak', [\App\Http\Controllers\Admin\TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');
    
    Route::get('stok', [\App\Http\Controllers\Admin\StokController::class, 'index'])->name('stok.index');
    Route::put('stok/{produk}', [\App\Http\Controllers\Admin\StokController::class, 'updateStok'])->name('stok.update');
    Route::get('stok/riwayat', [\App\Http\Controllers\Admin\StokController::class, 'riwayat'])->name('stok.riwayat');
    
    Route::get('laporan', [\App\Http\Controllers\Admin\LaporanController::class, 'index'])->name('laporan.index');
    
    Route::get('export', [\App\Http\Controllers\Admin\ExportController::class, 'index'])->name('export.index');
    Route::get('export/penjualan/excel', [\App\Http\Controllers\Admin\ExportController::class, 'exportPenjualan'])->name('export.penjualan.excel');
    Route::post('export/penjualan/pdf', [\App\Http\Controllers\Admin\ExportController::class, 'exportPenjualanPdf'])->name('export.penjualan.pdf');
    Route::get('export/penjualan/pdf', [\App\Http\Controllers\Admin\ExportController::class, 'exportPenjualanPdfGet'])->name('export.penjualan.pdf.get');
    Route::get('export/produk-terlaris/excel', [\App\Http\Controllers\Admin\ExportController::class, 'exportProdukTerlaris'])->name('export.produk-terlaris.excel');
    Route::post('export/produk-terlaris/pdf', [\App\Http\Controllers\Admin\ExportController::class, 'exportProdukTerlarisPdf'])->name('export.produk-terlaris.pdf');
    Route::get('export/produk-terlaris/pdf', [\App\Http\Controllers\Admin\ExportController::class, 'exportProdukTerlarisPdfGet'])->name('export.produk-terlaris.pdf.get');
    Route::get('export/stok/excel', [\App\Http\Controllers\Admin\ExportController::class, 'exportStok'])->name('export.stok.excel');
    Route::get('export/stok/pdf', [\App\Http\Controllers\Admin\ExportController::class, 'exportStokPdf'])->name('export.stok.pdf');
});

// Kasir routes
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/dashboard', [KasirDashboard::class, 'index'])->name('dashboard');
    
    Route::get('/transaksi', [App\Http\Controllers\Kasir\TransaksiController::class, 'index'])->name('transaksi');
    Route::get('/transaksi/riwayat', [App\Http\Controllers\Kasir\TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
    Route::post('/transaksi/cari', [App\Http\Controllers\Kasir\TransaksiController::class, 'cariProduk'])->name('transaksi.cari');
    Route::post('/transaksi/simpan', [App\Http\Controllers\Kasir\TransaksiController::class, 'simpanTransaksi'])->name('transaksi.simpan');
    Route::get('/transaksi/cetak/{id}', [App\Http\Controllers\Kasir\TransaksiController::class, 'cetakStruk'])->name('transaksi.cetak');
    Route::get('/transaksi/produk', [App\Http\Controllers\Kasir\TransaksiController::class, 'getProduk'])->name('transaksi.produk');
    Route::get('/transaksi/detail/{id}', [App\Http\Controllers\Kasir\TransaksiController::class, 'detail'])->name('transaksi.detail');
    Route::get('/laporan', [App\Http\Controllers\Kasir\LaporanController::class, 'index'])->name('laporan');
});

require __DIR__.'/auth.php';

// Route sementara untuk menambahkan data dummy transaksi
Route::get('/admin/seed-transaksi', function() {
    $faker = \Faker\Factory::create('id_ID');
    
    // Ambil produk dan kasir yang ada
    $produks = \App\Models\Produk::all();
    $kasirs = \App\Models\User::role('kasir')->get();
    
    if ($produks->isEmpty() || $kasirs->isEmpty()) {
        return 'Belum ada produk atau kasir. Silakan buat terlebih dahulu.';
    }
    
    // Buat 20 transaksi dummy
    for ($i = 0; $i < 20; $i++) {
        $kasir = $kasirs->random();
        $tanggal = $faker->dateTimeBetween('-1 week', 'now');
        
        $transaksi = \App\Models\Transaksi::create([
            'kasir_id' => $kasir->id,
            'total_bayar' => 0,
            'metode_pembayaran' => $faker->randomElement(['cash', 'debit', 'kredit']),
            'created_at' => $tanggal,
            'updated_at' => $tanggal,
        ]);
        
        $totalBayar = 0;
        $jumlahProduk = $faker->numberBetween(1, 3);
        
        // Tambahkan detail transaksi
        for ($j = 0; $j < $jumlahProduk; $j++) {
            $produk = $produks->random();
            $jumlah = $faker->numberBetween(1, 5);
            $hargaSatuan = $produk->harga_jual;
            $subtotal = $jumlah * $hargaSatuan;
            
            \App\Models\DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'produk_id' => $produk->id,
                'jumlah' => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'sub_total' => $subtotal,
                'created_at' => $tanggal,
                'updated_at' => $tanggal,
            ]);
            
            $totalBayar += $subtotal;
        }
        
        // Update total bayar transaksi
        $transaksi->update(['total_bayar' => $totalBayar]);
    }
    
    return 'Berhasil menambahkan 20 transaksi dummy!';
});