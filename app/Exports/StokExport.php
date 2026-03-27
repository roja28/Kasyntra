<?php

namespace App\Exports;

use App\Models\Produk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StokExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $produk;

    public function __construct($produk)
    {
        $this->produk = $produk;
    }

    public function collection()
    {
        return $this->produk;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Produk',
            'Kategori',
            'Harga Beli',
            'Harga Jual',
            'Stok',
            'Minimal Stok',
            'Status'
        ];
    }

    public function map($produk): array
    {
        return [
            $produk->id,
            $produk->nama,
            $produk->kategori->nama,
            $produk->harga_beli,
            $produk->harga_jual,
            $produk->stok,
            $produk->stok_minimal,
            $produk->stok <= 0 ? 'Habis' : ($produk->stok <= $produk->stok_minimal ? 'Hampir Habis' : 'Aman')
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}