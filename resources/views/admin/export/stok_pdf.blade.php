<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stok Produk</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 24px; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; font-size: 12px; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .status-habis { color: #ef4444; font-weight: bold; }
        .status-hampir { color: #f59e0b; font-weight: bold; }
        .status-aman { color: #10b981; font-weight: bold; }
        .footer { margin-top: 30px; text-align: right; font-size: 12px; color: #666; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Stok Produk</h1>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Stok</th>
                <th>Minimal Stok</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produk as $index => $p)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->kategori->nama }}</td>
                <td>Rp {{ number_format($p->harga_beli, 0, ',', '.') }}</td>
                <td>Rp {{ number_format($p->harga_jual, 0, ',', '.') }}</td>
                <td>{{ $p->stok }}</td>
                <td>{{ $p->stok_minimal }}</td>
                <td>
                    @if($p->stok <= 0)
                        <span class="status-habis">Habis</span>
                    @elseif($p->stok <= $p->stok_minimal)
                        <span class="status-hampir">Hampir Habis</span>
                    @else
                        <span class="status-aman">Aman</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Laporan ini dicetak secara otomatis oleh sistem Kasyntra
    </div>
</body>
</html>