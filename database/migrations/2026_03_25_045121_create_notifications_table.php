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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('type');           // 'stok_habis', 'produk_terlaris', dll
            $table->string('title');          // Judul notifikasi
            $table->text('message');          // Isi notifikasi
            $table->string('icon');           // Ikon (🔔, ⚠️, 🔥, dll)
            $table->string('color');          // Warna (red, green, blue, dll)
            $table->string('action_url')->nullable(); // URL redirect
            $table->boolean('is_read')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};