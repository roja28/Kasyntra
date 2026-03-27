<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $fillable = [
        'kategori_id', 'nama', 'sku', 'deskripsi',
        'harga_beli', 'harga_jual', 'stok', 'status'
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function fotos()
    {
        return $this->hasMany(FotoProduk::class);
    }

    public function fotoUtama()
    {
        return $this->hasOne(FotoProduk::class)->where('is_utama', true);
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'produk_id');
    }

    public function getMarginAttribute()
    {
        return $this->harga_jual - $this->harga_beli;
    }
}