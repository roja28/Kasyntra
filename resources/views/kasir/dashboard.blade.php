@extends('layouts.kasir')

@section('title', 'Kasir Dashboard — Kasyntra')

@section('content')
<div class="sg">
    <div class="stat">
        <div class="stat-top">
            <div class="stat-ic" style="background:rgba(8,145,178,0.15);color:var(--accent)">
                <i class="bi bi-cart4"></i>
            </div>
            <div class="stat-label">Transaksi Hari Ini</div>
        </div>
        <div class="stat-val">{{ $transaksiHariIni }}</div>
        <div class="stat-sub">Total transaksi yang dibuat hari ini</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <div class="stat-ic" style="background:rgba(16,185,129,0.15);color:#10b981">
                <i class="bi bi-currency-dollar"></i>
            </div>
       `     <div class="stat-label">Pendapatan Hari Ini</div>
        </div>
        <div class="stat-val">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</div>
        <div class="stat-sub">Total pendapatan hari ini</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <div class="stat-ic" style="background:rgba(239,68,68,0.15);color:#ef4444">
                <i class="bi bi-people"></i>
            </div>
            <div class="stat-label">Pelanggan Hari Ini</div>
        </div>
        <div class="stat-val">{{ $pelangganHariIni }}</div>
        <div class="stat-sub">Jumlah pelanggan unik hari ini</div>
    </div>

    <div class="stat">
        <div class="stat-top">
            <div class="stat-ic" style="background:rgba(167,139,250,0.15);color:var(--accent2)">
                <i class="bi bi-box-seam"></i>
            </div>
            <div class="stat-label">Produk Terjual</div>
        </div>
        <div class="stat-val">{{ $produkTerjual }}</div>
        <div class="stat-sub">Jumlah unit produk terjual hari ini</div>
    </div>
</div>

<div class="r2">
    <div class="gc">
        <div class="card-head">
            <div class="card-title">Transaksi Terbaru</div>
            <a href="{{ route('kasir.transaksi.riwayat') }}" class="card-link">Lihat Semua</a>
        </div>
        <div style="max-height:300px;overflow-y:auto">
            @forelse($transaksiTerbaru as $trx)
            <div class="ti">
                <div class="tic" style="background:rgba(8,145,178,0.15);color:var(--accent)">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <div class="tn">{{ $trx->nomor_transaksi }}</div>
                    <div class="tt">{{ $trx->created_at->format('d M Y H:i') }} • {{ $trx->kasir->name }}</div>
                </div>
                <div class="ta">Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}</div>
            </div>
            @empty
            <div style="text-align:center;padding:20px;color:var(--text3)">
                <i class="bi bi-receipt" style="font-size:32px;opacity:0.5"></i>
                <div style="margin-top:8px">Belum ada transaksi</div>
            </div>
            @endforelse
        </div>
    </div>

    <div class="gc">
        <div class="card-head">
            <div class="card-title">Produk Terlaris</div>
            <a href="{{ route('kasir.transaksi') }}" class="card-link">Buat Transaksi</a>
        </div>
        <div style="max-height:300px;overflow-y:auto">
            @forelse($produkTerlaris as $produk)
            <div class="si">
                <div class="sin" style="font-weight:600;color:var(--text)">{{ $produk->produk->nama }}</div>
                <div class="sit">
                    <div class="sif" style="width:{{ min(($produk->total_qty / $maxQty) * 100, 100) }}%;background:var(--accent)"></div>
                </div>
                <div class="sip" style="font-weight:600">{{ $produk->total_qty }} terjual</div>
            </div>
            @empty
            <div style="text-align:center;padding:20px;color:var(--text3)">
                <i class="bi bi-box-seam" style="font-size:32px;opacity:0.5"></i>
                <div style="margin-top:8px">Belum ada data penjualan</div>
            </div>
            @endforelse
        </div>
    </div>
</div>

<div class="r3">
    <div class="gc">
        <div class="card-head">
            <div class="card-title">Aksi Cepat</div>
        </div>
        <div class="qg">
            <a href="{{ route('kasir.transaksi') }}" class="qb">
                <i class="bi bi-cart4" style="font-size:18px;color:var(--accent)"></i>
                <div>
                    <div style="font-weight:600;color:var(--text)">Transaksi Baru</div>
                    <div style="font-size:12px;color:var(--text3)">Buat transaksi penjualan</div>
                </div>
            </a>
            <a href="{{ route('kasir.transaksi.riwayat') }}" class="qb">
                <i class="bi bi-clock-history" style="font-size:18px;color:var(--accent2)"></i>
                <div>
                    <div style="font-weight:600;color:var(--text)">Riwayat Transaksi</div>
                    <div style="font-size:12px;color:var(--text3)">Lihat transaksi sebelumnya</div>
                </div>
            </a>
            <a href="{{ route('kasir.transaksi.riwayat') }}" class="qb">
                <i class="bi bi-bar-chart-line" style="font-size:18px;color:#10b981"></i>
                <div>
                    <div style="font-weight:600;color:var(--text)">Laporan Harian</div>
                    <div style="font-size:12px;color:var(--text3)">Lihat laporan penjualan</div>
                </div>
            </a>
            <a href="#" onclick="window.print()" class="qb">
                <i class="bi bi-printer" style="font-size:18px;color:#f59e0b"></i>
                <div>
                    <div style="font-weight:600;color:var(--text)">Cetak Laporan</div>
                    <div style="font-size:12px;color:var(--text3)">Cetak laporan harian</div>
                </div>
            </a>
        </div>
    </div>

    <div class="gc">
        <div class="card-head">
            <div class="card-title">Informasi Sistem</div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
            <div style="padding:12px;border-radius:12px;border:0.5px solid var(--glass-border);background:rgba(8,145,178,0.05)">
                <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Waktu Server</div>
                <div style="font-size:14px;font-weight:600;color:var(--text)">{{ now()->format('d M Y H:i:s') }}</div>
            </div>
            <div style="padding:12px;border-radius:12px;border:0.5px solid var(--glass-border);background:rgba(167,139,250,0.05)">
                <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Status</div>
                <div style="font-size:14px;font-weight:600;color:#10b981">Aktif</div>
            </div>
            <div style="padding:12px;border-radius:12px;border:0.5px solid var(--glass-border);background:rgba(239,68,68,0.05)">
                <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Versi</div>
                <div style="font-size:14px;font-weight:600;color:var(--text)">1.0.0</div>
            </div>
            <div style="padding:12px;border-radius:12px;border:0.5px solid var(--glass-border);background:rgba(16,185,129,0.05)">
                <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Pengguna</div>
                <div style="font-size:14px;font-weight:600;color:var(--text)">{{ auth()->user()->name }}</div>
            </div>
        </div>
    </div>
</div>
@endsection