<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
        'nomor_transaksi', 'kasir_id', 'total_harga', 'diskon',
        'total_bayar', 'uang_diterima', 'kembalian', 'metode_pembayaran'
    ];

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function getFormattedNomorAttribute()
    {
        return 'TRX-' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total_harga, 0, ',', '.');
    }

    public function getFormattedBayarAttribute()
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }

    public function getFormattedKembalianAttribute()
    {
        return 'Rp ' . number_format($this->kembalian, 0, ',', '.');
    }
}