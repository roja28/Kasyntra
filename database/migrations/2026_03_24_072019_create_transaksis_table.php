<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaksis', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_transaksi')->unique();
            $table->foreignId('kasir_id')->constrained('users')->onDelete('cascade');
            $table->integer('total_harga');
            $table->integer('diskon')->default(0);
            $table->integer('total_bayar');
            $table->integer('uang_diterima')->default(0);
            $table->integer('kembalian')->default(0);
            $table->enum('metode_pembayaran', ['tunai', 'debit', 'kredit', 'qris'])->default('tunai');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksis');
    }
};
