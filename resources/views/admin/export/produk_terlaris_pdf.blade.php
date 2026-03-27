<!DOCTYPE html>
<html>
<head>
    <title>Produk Terlaris</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Produk Terlaris</h1>
        <p>Periode: {{ $tanggal_awal }} s/d {{ $tanggal_akhir }}</p>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Terjual</th>
                <th>Pendapatan</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produk as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->produk->nama }}</td>
                <td>{{ $p->produk->kategori->nama }}</td>
                <td>{{ $p->total_terjual }}</td>
                <td>Rp {{ number_format($p->total_pendapatan, 0, ',', '.') }}</td>
                <td>{{ $p->produk->stok }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Laporan ini dicetak secara otomatis oleh sistem Kasyntra
    </div>
</body>
</html>