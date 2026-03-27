<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PenjualanExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $transaksi;

    public function __construct($transaksi)
    {
        $this->transaksi = $transaksi;
    }

    public function collection()
    {
        return $this->transaksi;
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Kasir',
            'Metode Pembayaran',
            'Total Produk',
            'Total Bayar',
            'Keuntungan'
        ];
    }

    public function map($transaksi): array
    {
        return [
            $transaksi->id,
            $transaksi->created_at->format('d/m/Y H:i'),
            $transaksi->kasir->name,
            $transaksi->metode_pembayaran,
            $transaksi->details->sum('jumlah'),
            $transaksi->total_bayar,
            $transaksi->details->sum(function($detail) {
                return ($detail->harga_satuan - $detail->produk->harga_beli) * $detail->jumlah;
            })
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}