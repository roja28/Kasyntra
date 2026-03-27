<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Transaksi — Kasyntra</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; margin: 0; padding: 20px; }
        .struk { width: 80mm; margin: 0 auto; border: 1px dashed #ccc; padding: 10px; }
        .header { text-align: center; margin-bottom: 10px; }
        .title { font-size: 16px; font-weight: bold; }
        .subtitle { font-size: 12px; color: #666; }
        .divider { border-top: 1px dashed #ccc; margin: 8px 0; }
        .info-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 4px; }
        .product-row { display: flex; justify-content: space-between; font-size: 12px; margin-bottom: 2px; }
        .total-row { display: flex; justify-content: space-between; font-size: 12px; font-weight: bold; margin-top: 8px; }
        .footer { text-align: center; font-size: 11px; color: #666; margin-top: 10px; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
    </style>
</head>
<body>
    <div class="struk">
        <div class="header">
            <div class="title">KASYNTRA</div>
            <div class="subtitle">Jl. Contoh No. 123, Jakarta</div>
            <div class="subtitle">Telp: (021) 12345678</div>
        </div>
        
        <div class="divider"></div>
        
        <div class="info-row">
            <span>Nomor:</span>
            <span>{{ $transaksi->nomor_transaksi }}</span>
        </div>
        <div class="info-row">
            <span>Tanggal:</span>
            <span>{{ $transaksi->created_at->format('d/m/Y H:i') }}</span>
        </div>
        <div class="info-row">
            <span>Kasir:</span>
            <span>{{ $transaksi->kasir->name }}</span>
        </div>
        <div class="info-row">
            <span>Metode:</span>
            <span>{{ ucfirst($transaksi->metode_pembayaran) }}</span>
        </div>
        
        <div class="divider"></div>
        
        <div class="product-row">
            <span style="width: 180px;">Produk</span>
            <span style="width: 40px;">Qty</span>
            <span style="width: 80px;">Harga</span>
            <span style="width: 80px;">Subtotal</span>
        </div>
        
        <div class="divider"></div>
        
        @foreach($transaksi->details as $detail)
        <div class="product-row">
            <span style="width: 180px;">{{ $detail->produk->nama }}</span>
            <span style="width: 40px;" class="text-right">{{ $detail->jumlah }}</span>
            <span style="width: 80px;" class="text-right">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</span>
            <span style="width: 80px;" class="text-right">Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</span>
        </div>
        @endforeach
        
        <div class="divider"></div>
        
        <div class="total-row">
            <span>Subtotal:</span>
            <span>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
        </div>
        @if($transaksi->diskon > 0)
        <div class="total-row">
            <span>Diskon:</span>
            <span>- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
        </div>
        @endif
        <div class="total-row">
            <span>Total Bayar:</span>
            <span>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Uang Diterima:</span>
            <span>Rp {{ number_format($transaksi->uang_diterima, 0, ',', '.') }}</span>
        </div>
        <div class="total-row">
            <span>Kembalian:</span>
            <span>Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
        </div>
        
        <div class="divider"></div>
        
        <div class="footer">
            <div>Terima kasih atas kunjungan Anda</div>
            <div>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan</div>
        </div>
    </div>

    <script>
        // Auto print saat halaman dimuat
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>