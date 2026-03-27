<?php

namespace App\Exports;

use App\Models\DetailTransaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ProdukTerlarisExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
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
            'Terjual',
            'Pendapatan',
            'Stok'
        ];
    }

    public function map($produk): array
    {
        return [
            $produk->produk->id,
            $produk->produk->nama,
            $produk->produk->kategori->nama,
            $produk->total_terjual,
            $produk->total_pendapatan,
            $produk->produk->stok
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}