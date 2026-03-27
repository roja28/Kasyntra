<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .total { font-weight: bold; background-color: #f9f9f9; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Penjualan</h1>
        <p>Periode: {{ $tanggal_awal }} s/d {{ $tanggal_akhir }}</p>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Metode Pembayaran</th>
                <th>Total Produk</th>
                <th>Total Bayar</th>
                <th>Keuntungan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksi as $index => $tr)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $tr->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $tr->kasir->name }}</td>
                <td>{{ $tr->metode_pembayaran }}</td>
                <td>{{ $tr->details->sum('jumlah') }}</td>
                <td>Rp {{ number_format($tr->total_bayar, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($tr->details->sum(function($detail) { return ($detail->harga_satuan - $detail->produk->harga_beli) * $detail->jumlah; }), 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="4">Total</td>
                <td>{{ $transaksi->sum(fn($t) => $t->details->sum('jumlah')) }}</td>
                <td>Rp {{ number_format($transaksi->sum('total_bayar'), 0, ',', '.') }}</td>
                <td>Rp {{ number_format($transaksi->sum(fn($t) => $t->details->sum(fn($detail) => ($detail->harga_satuan - $detail->produk->harga_beli) * $detail->jumlah)), 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        Laporan ini dicetak secara otomatis oleh sistem Kasyntra
    </div>
</body>
</html>