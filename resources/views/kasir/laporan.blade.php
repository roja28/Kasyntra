@extends('layouts.kasir')

@section('title', 'Laporan Harian — Kasyntra')

@section('content')
<div style="display:flex;flex-direction:column;gap:16px">
    <!-- Header -->
    <div class="gc" style="display:flex;justify-content:space-between;align-items:center">
        <div>
            <h1 style="font-size:24px;font-weight:700;color:var(--text);margin:0">Laporan Harian</h1>
            <p style="font-size:14px;color:var(--text3);margin:4px 0 0 0">Ringkasan penjualan dan aktivitas kasir</p>
        </div>
        <div style="display:flex;gap:12px;align-items:center">
            <form action="{{ route('kasir.laporan') }}" method="GET" style="display:flex;gap:8px;align-items:center">
                <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control" style="width:180px;border-color:var(--glass-border)">
                <button type="submit" class="btn btn-primary" style="background:var(--accent);border:none">
                    <i class="bi bi-search"></i> Filter
                </button>
            </form>
        </div>
    </div>

    <!-- Ringkasan Hari Ini -->
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
        <div class="gc" style="text-align:center">
            <div style="font-size:12px;color:var(--text3);margin-bottom:8px">Total Transaksi</div>
            <div style="font-size:28px;font-weight:700;color:var(--accent)">{{ $totalTransaksi }}</div>
        </div>
        <div class="gc" style="text-align:center">
            <div style="font-size:12px;color:var(--text3);margin-bottom:8px">Total Pendapatan</div>
            <div style="font-size:28px;font-weight:700;color:#10b981">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="gc" style="text-align:center">
            <div style="font-size:12px;color:var(--text3);margin-bottom:8px">Rata-rata Transaksi</div>
            <div style="font-size:28px;font-weight:700;color:var(--accent2)">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</div>
        </div>
        <div class="gc" style="text-align:center">
            <div style="font-size:12px;color:var(--text3);margin-bottom:8px">Produk Terjual</div>
            <div style="font-size:28px;font-weight:700;color:#f59e0b">{{ $totalProdukTerjual }}</div>
        </div>
    </div>

    <!-- Perbandingan dengan Hari Sebelumnya -->
    <div class="gc">
        <div style="display:flex;align-items:center;gap:12px">
            @if($persentasePerubahan > 0)
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(16,185,129,0.1);display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-arrow-up" style="color:#10b981;font-size:20px"></i>
                </div>
                <div>
                    <div style="font-size:14px;color:var(--text)">Naik {{ number_format($persentasePerubahan, 1) }}%</div>
                    <div style="font-size:12px;color:var(--text3)">Dibanding hari sebelumnya</div>
                </div>
            @elseif($persentasePerubahan < 0)
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-arrow-down" style="color:#ef4444;font-size:20px"></i>
                </div>
                <div>
                    <div style="font-size:14px;color:var(--text)">Turun {{ number_format(abs($persentasePerubahan), 1) }}%</div>
                    <div style="font-size:12px;color:var(--text3)">Dibanding hari sebelumnya</div>
                </div>
            @else
                <div style="width:40px;height:40px;border-radius:10px;background:rgba(245,158,11,0.1);display:flex;align-items:center;justify-content:center">
                    <i class="bi bi-dash" style="color:#f59e0b;font-size:20px"></i>
                </div>
                <div>
                    <div style="font-size:14px;color:var(--text)">Tidak ada perubahan</div>
                    <div style="font-size:12px;color:var(--text3)">Dibanding hari sebelumnya</div>
                </div>
            @endif
        </div>
    </div>

    <!-- Grafik Penjualan Per Jam -->
    <div class="gc">
        <div class="card-head">
            <div class="card-title">Penjualan Per Jam</div>
        </div>
        <div style="display:flex;align-items:flex-end;gap:4px;height:150px;margin-top:16px">
            @foreach($penjualanPerJam as $data)
                @php
                    $maxPendapatan = collect($penjualanPerJam)->max('pendapatan');
                    $tinggi = $maxPendapatan > 0 ? ($data['pendapatan'] / $maxPendapatan) * 100 : 0;
                @endphp
                <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:4px">
                    <div style="width:100%;height:{{ $tinggi }}%;background:linear-gradient(180deg,var(--accent),var(--accent2));border-radius:4px 4px 0 0;min-height:{{ $data['pendapatan'] > 0 ? '8px' : '2px' }}"></div>
                    <div style="font-size:9px;color:var(--text3);writing-mode:vertical-lr;transform:rotate(180deg)">{{ $data['jam'] }}</div>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Produk Terlaris & Metode Pembayaran -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
        <!-- Produk Terlaris -->
        <div class="gc">
            <div class="card-head">
                <div class="card-title">Produk Terlaris</div>
            </div>
            @if($produkTerlaris->isEmpty())
                <div style="text-align:center;padding:20px;color:var(--text3)">
                    <i class="bi bi-box" style="font-size:32px;opacity:0.3"></i>
                    <div style="margin-top:8px;font-size:14px">Belum ada penjualan</div>
                </div>
            @else
                @foreach($produkTerlaris as $index => $item)
                    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:0.5px solid var(--glass-border)">
                        <div style="width:28px;height:28px;border-radius:8px;background:var(--accent);color:#fff;display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:600">
                            {{ $index + 1 }}
                        </div>
                        <div style="flex:1">
                            <div style="font-size:14px;font-weight:600;color:var(--text)">{{ $item->produk->nama }}</div>
                            <div style="font-size:12px;color:var(--text3)">{{ $item->total_terjual }} terjual</div>
                        </div>
                        <div style="font-size:14px;font-weight:600;color:#10b981">
                            Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Metode Pembayaran -->
        <div class="gc">
            <div class="card-head">
                <div class="card-title">Metode Pembayaran</div>
            </div>
            @if($metodePembayaran->isEmpty())
                <div style="text-align:center;padding:20px;color:var(--text3)">
                    <i class="bi bi-credit-card" style="font-size:32px;opacity:0.3"></i>
                    <div style="margin-top:8px;font-size:14px">Belum ada transaksi</div>
                </div>
            @else
                @foreach($metodePembayaran as $metode)
                    <div style="display:flex;align-items:center;gap:12px;padding:12px 0;border-bottom:0.5px solid var(--glass-border)">
                        <div style="width:40px;height:40px;border-radius:10px;background:rgba(8,145,178,0.1);display:flex;align-items:center;justify-content:center">
                            @if($metode->metode_pembayaran == 'tunai')
                                <i class="bi bi-cash" style="color:var(--accent);font-size:18px"></i>
                            @elseif($metode->metode_pembayaran == 'debit')
                                <i class="bi bi-credit-card" style="color:var(--accent);font-size:18px"></i>
                            @elseif($metode->metode_pembayaran == 'kredit')
                                <i class="bi bi-credit-card-2-front" style="color:var(--accent);font-size:18px"></i>
                            @else
                                <i class="bi bi-qr-code" style="color:var(--accent);font-size:18px"></i>
                            @endif
                        </div>
                        <div style="flex:1">
                            <div style="font-size:14px;font-weight:600;color:var(--text)">{{ ucfirst($metode->metode_pembayaran) }}</div>
                            <div style="font-size:12px;color:var(--text3)">{{ $metode->jumlah }} transaksi</div>
                        </div>
                        <div style="font-size:14px;font-weight:600;color:#10b981">
                            Rp {{ number_format($metode->total, 0, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="gc">
        <div class="card-head">
            <div class="card-title">Transaksi Terbaru</div>
            <a href="{{ route('kasir.transaksi.riwayat') }}" class="card-link">Lihat Semua</a>
        </div>
        @if($transaksiTerbaru->isEmpty())
            <div style="text-align:center;padding:40px;color:var(--text3)">
                <i class="bi bi-receipt" style="font-size:48px;opacity:0.3"></i>
                <div style="margin-top:8px;font-size:14px">Belum ada transaksi hari ini</div>
            </div>
        @else
            <table style="width:100%;border-collapse:collapse">
                <thead>
                    <tr style="border-bottom:0.5px solid var(--glass-border)">
                        <th style="text-align:left;padding:12px;font-size:12px;color:var(--text3);font-weight:500">Nomor</th>
                        <th style="text-align:left;padding:12px;font-size:12px;color:var(--text3);font-weight:500">Waktu</th>
                        <th style="text-align:left;padding:12px;font-size:12px;color:var(--text3);font-weight:500">Metode</th>
                        <th style="text-align:right;padding:12px;font-size:12px;color:var(--text3);font-weight:500">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksiTerbaru as $trx)
                        <tr style="border-bottom:0.5px solid var(--glass-border)">
                            <td style="padding:12px">
                                <span style="font-size:12px;color:var(--accent);background:rgba(8,145,178,0.1);padding:2px 8px;border-radius:12px">
                                    {{ $trx->nomor_transaksi }}
                                </span>
                            </td>
                            <td style="padding:12px;font-size:13px;color:var(--text)">
                                {{ $trx->created_at->format('H:i:s') }}
                            </td>
                            <td style="padding:12px">
                                <span style="font-size:12px;color:var(--accent2);background:rgba(6,182,212,0.1);padding:2px 8px;border-radius:12px">
                                    {{ ucfirst($trx->metode_pembayaran) }}
                                </span>
                            </td>
                            <td style="padding:12px;text-align:right;font-size:13px;font-weight:600;color:#10b981">
                                Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection