@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div style="display:flex;align-items:baseline;justify-content:space-between;margin-bottom:18px">
    <div>
        <div style="font-size:20px;font-weight:600;color:var(--text)">
            Selamat datang, {{ auth()->user()->name }} 👋
        </div>
        <div style="font-size:14px;color:var(--text3);margin-top:3px">
            Semua sistem berjalan normal — {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
        </div>
    </div>
    <div class="pill">Super Admin</div>
</div>

{{-- Stat Cards --}}
<div class="sg">
    <div class="stat">
        <div class="stat-top">
            <div class="stat-label">Penjualan hari ini</div>
            <div class="stat-ic" style="background:rgba(124,58,237,0.12);color:#7c3aed">
                <i class="bi bi-cash-coin"></i>
            </div>
        </div>
        <div class="stat-val">Rp {{ number_format($penjualanHariIni, 0, ',', '.') }}</div>
        <div class="stat-sub" style="color:var(--text3)">Transaksi hari ini</div>
    </div>
    <div class="stat">
        <div class="stat-top">
            <div class="stat-label">Total produk</div>
            <div class="stat-ic" style="background:rgba(79,70,229,0.12);color:#4f46e5">
                <i class="bi bi-box-seam"></i>
            </div>
        </div>
        <div class="stat-val">{{ $totalProduk }}</div>
        <div class="stat-sub" style="color:var(--text3)">Semua produk</div>
    </div>
    <div class="stat">
        <div class="stat-top">
            <div class="stat-label">Transaksi hari ini</div>
            <div class="stat-ic" style="background:rgba(16,185,129,0.12);color:#10b981">
                <i class="bi bi-receipt"></i>
            </div>
        </div>
        <div class="stat-val">{{ $transaksiHariIni }}</div>
        <div class="stat-sub" style="color:var(--text3)">Transaksi hari ini</div>
    </div>
    <div class="stat">
        <div class="stat-top">
            <div class="stat-label">Kasir aktif</div>
            <div class="stat-ic" style="background:rgba(245,158,11,0.12);color:#f59e0b">
                <i class="bi bi-people"></i>
            </div>
        </div>
        <div class="stat-val">{{ $totalKasir }}</div>
        <div class="stat-sub" style="color:var(--text3)">Kasir terdaftar</div>
    </div>
</div>

{{-- Row 2: Chart + Stok --}}
<div class="r2">
    <div class="gc">
        <div class="card-head">
            <div class="card-title">Grafik penjualan minggu ini</div>
            <a href="{{ route('admin.laporan.index') }}" class="card-link">Lihat detail ↗</a>
        </div>
        <div class="bars" id="chart-bars"></div>
        <div style="display:flex;justify-content:center;gap:8px;margin-top:8px" id="chart-labels"></div>
    </div>
    <div class="gc">
        <div class="card-head">
            <div class="card-title">Stok hampir habis</div>
            <a href="{{ route('admin.stok.index') }}" class="card-link">Kelola ↗</a>
        </div>
        <div class="table-responsive">
            @if($produkHampirHabis->isEmpty())
                <div style="text-align:center;color:var(--text3);font-size:12px;padding:20px 0">
                    <i class="bi bi-check-circle" style="font-size:24px;display:block;margin-bottom:8px"></i>
                    Stok aman semua
                </div>
            @else
                <table class="table table-hover">
                    <tbody>
                        @foreach($produkHampirHabis as $produk)
                        <tr style="transition:background .2s">
                            <td style="padding:12px 12px;font-size:14px;color:var(--text)">{{ $produk->nama }}</td>
                            <td style="padding:12px 12px;font-size:14px;color:#f59e0b;font-weight:600">{{ $produk->stok }}</td>
                            <td style="padding:12px 12px;font-size:14px;color:var(--text3)">stok</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
</div>

{{-- Row 3: Transaksi + Quick Action --}}
<div class="r3">
    <div class="gc">
        <div class="card-head">
            <div class="card-title">Transaksi terbaru</div>
            <a href="{{ route('admin.transaksi.index') }}" class="card-link">Lihat semua ↗</a>
        </div>
        <div class="table-responsive">
            @if($transaksiTerbaru->isEmpty())
                <div style="text-align:center;color:var(--text3);font-size:12px;padding:20px 0">
                    <i class="bi bi-clock-history" style="font-size:24px;display:block;margin-bottom:8px"></i>
                    Belum ada transaksi
                </div>
            @else
                <table class="table table-hover">
                    <tbody>
                        @foreach($transaksiTerbaru as $transaksi)
                        <tr style="transition:background .2s">
                            <td style="padding:12px 12px;font-size:14px;color:var(--text)">
                                <div style="font-weight:600">{{ $transaksi->kasir->name }}</div>
                                <div style="font-size:12px;color:var(--text3)">{{ $transaksi->created_at->locale('id')->isoFormat('DD MMM YYYY HH:mm') }}</div>
                            </td>
                            <td style="padding:12px 12px;font-size:14px;color:#10b981;font-weight:600">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                            <td style="padding:12px 12px;font-size:14px;color:var(--text3)">{{ $transaksi->metode_pembayaran }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>
    <div class="gc">
        <div class="card-head"><div class="card-title">Aksi cepat</div></div>
        <div class="qg">
            <a href="{{ route('admin.produk.create') }}" class="qb"><i class="bi bi-plus-circle" style="font-size:13px"></i> Tambah produk</a>
            <a href="{{ route('admin.kategori.create') }}" class="qb"><i class="bi bi-tag" style="font-size:13px"></i> Kategori baru</a>
            <a href="{{ route('admin.kasir.create') }}" class="qb"><i class="bi bi-person-plus" style="font-size:13px"></i> Tambah kasir</a>
            <a href="{{ route('admin.stok.index') }}" class="qb"><i class="bi bi-box-seam" style="font-size:13px"></i> Kelola stok</a>
            <a href="{{ route('kasir.transaksi') }}" class="qb"><i class="bi bi-cart-plus" style="font-size:13px"></i> Transaksi baru</a>
            <a href="{{ route('admin.laporan.index') }}" class="qb"><i class="bi bi-bar-chart" style="font-size:13px"></i> Lihat laporan</a>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    try {
        const days = ['Sen','Sel','Rab','Kam','Jum','Sab','Min'];
        const vals = [{{ $grafikPenjualan->pluck('total')->join(', ') }}];
        const mx = Math.max(...vals) || 1;
        const bc = document.getElementById('chart-bars');
        const bl = document.getElementById('chart-labels');
        
        if (bc && bl) {
            days.forEach((d,i) => {
                const h = Math.max(Math.round((vals[i]/mx)*80), 4);
                bc.innerHTML += `<div class="bw"><div class="br" style="height:${h}px;opacity:${vals[i]?1:0.3}"></div></div>`;
                bl.innerHTML += `<div class="bl" style="flex:1;text-align:center">${d}</div>`;
            });
        }
    } catch (e) {
        console.error('Chart error:', e);
        // Jangan tampilkan error ke pengguna
    }
});
</script>

@endsection