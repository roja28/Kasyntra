@extends('layouts.app')
@section('title', 'Laporan Analitik')
@section('content')

<div class="gc">
    <div class="card-head">
        <div class="card-title">Laporan Analitik</div>
        <a href="{{ route('admin.transaksi.index') }}" class="card-link">Kembali ke Transaksi</a>
    </div>

    <!-- Statistik Utama -->
    <div class="sg">
        <div class="stat">
            <div class="stat-top">
                <div class="stat-ic" style="background:rgba(124,58,237,0.15);color:#7c3aed">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <div>
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-val">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="stat-sub">Semua transaksi</div>
        </div>

        <div class="stat">
            <div class="stat-top">
                <div class="stat-ic" style="background:rgba(16,185,129,0.15);color:#10b981">
                    <i class="bi bi-receipt"></i>
                </div>
                <div>
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-val">{{ $totalTransaksi }}</div>
                </div>
            </div>
            <div class="stat-sub">Semua transaksi</div>
        </div>

        <div class="stat">
            <div class="stat-top">
                <div class="stat-ic" style="background:rgba(59,130,246,0.15);color:#3b82f6">
                    <i class="bi bi-calculator"></i>
                </div>
                <div>
                    <div class="stat-label">Rata-rata Transaksi</div>
                    <div class="stat-val">Rp {{ number_format($rataRataTransaksi, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="stat-sub">Per transaksi</div>
        </div>

        <div class="stat">
            <div class="stat-top">
                <div class="stat-ic" style="background:rgba(245,158,11,0.15);color:#f59e0b">
                    <i class="bi bi-graph-up"></i>
                </div>
                <div>
                    <div class="stat-label" style="margin-left: 15px">Produk Terlaris</div>
                    <div class="stat-val" style="margin-left: 15px">{{ $produkTerlaris->first() ? $produkTerlaris->first()->produk->nama : 'Belum ada' }}</div>
                </div>
            </div>
            <div class="stat-sub">{{ $produkTerlaris->first() ? $produkTerlaris->first()->total_terjual . ' terjual' : 'Data kosong' }}</div>
        </div>
    </div>

    <!-- Grafik Tren Penjualan -->
    <div class="r2">
        <div class="gc">
            <div class="card-head">
                <div class="card-title">Tren Penjualan 7 Hari Terakhir</div>
            </div>
            <div style="height:280px;position:relative">
                <canvas id="trenChart" width="400" height="200"></canvas>
            </div>
        </div>

        <div class="gc">
            <div class="card-head">
                <div class="card-title">Distribusi Metode Pembayaran</div>
            </div>
            <div style="height:280px;position:relative">
                <canvas id="metodeChart" width="400" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Produk Terlaris -->
    <div class="r3">
        <div class="gc">
            <div class="card-head">
                <div class="card-title">Produk Terlaris</div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">No</th>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Produk</th>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Terjual</th>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Stok</th>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produkTerlaris as $index => $produk)
                        <tr style="transition:background .2s">
                            <td style="padding:16px 14px;font-size:14px;color:var(--text)">{{ $loop->iteration }}</td>
                            <td style="padding:16px 14px;font-size:14px;color:var(--text);max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $produk->produk->nama }}">{{ $produk->produk->nama }}</td>
                            <td style="padding:16px 14px;font-size:14px;color:#10b981;font-weight:600">{{ $produk->total_terjual }}</td>
                            <td style="padding:16px 14px;font-size:14px;color:var(--text)">
                                @if($produk->produk->stok <= 0)
                                    <span style="font-size:11px;color:#ef4444;background:rgba(239,68,68,0.1);border:0.5px solid rgba(239,68,68,0.2);padding:2px 8px;border-radius:20px">Habis</span>
                                @elseif($produk->produk->stok <= 5)
                                    <span style="font-size:11px;color:#f59e0b;background:rgba(245,158,11,0.1);border:0.5px solid rgba(245,158,11,0.2);padding:2px 8px;border-radius:20px">{{ $produk->produk->stok }}</span>
                                @else
                                    <span style="font-size:11px;color:#10b981;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);padding:2px 8px;border-radius:20px">{{ $produk->produk->stok }}</span>
                                @endif
                            </td>
                            <td style="padding:16px 14px;font-size:14px;color:var(--text3)">{{ $produk->produk->kategori->nama }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="gc">
            <div class="card-head">
                <div class="card-title">Produk Hampir Habis</div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Produk</th>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Stok</th>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Minimal</th>
                            <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($produkHampirHabis as $produk)
                        <tr style="transition:background .2s">
                            <td style="padding:16px 14px;font-size:14px;color:var(--text)">{{ $produk->nama }}</td>
                            <td style="padding:16px 14px;font-size:14px;color:#f59e0b;font-weight:600">{{ $produk->stok }}</td>
                            <td style="padding:16px 14px;font-size:14px;color:var(--text3)">5</td>
                            <td style="padding:16px 14px;font-size:14px;color:var(--text3)">{{ $produk->kategori->nama }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Performa Kasir -->
    <div class="gc" style="margin-top:16px">
        <div class="card-head">
            <div class="card-title">Performa Kasir</div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Kasir</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Transaksi</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Pendapatan</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);padding:16px 14px">Rata-rata</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($performaKasir as $kasir)
                    <tr style="transition:background .2s">
                        <td style="padding:16px 14px;font-size:14px;color:var(--text)">{{ $kasir->kasir->name }}</td>
                        <td style="padding:16px 14px;font-size:14px;color:#3b82f6;font-weight:600">{{ $kasir->jumlah_transaksi }}</td>
                        <td style="padding:16px 14px;font-size:14px;color:#10b981;font-weight:600">Rp {{ number_format($kasir->total_pendapatan, 0, ',', '.') }}</td>
                        <td style="padding:16px 14px;font-size:14px;color:var(--text3)">
                            Rp {{ number_format($kasir->total_pendapatan / max(1, $kasir->jumlah_transaksi), 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
        // Tren Penjualan Chart
        const ctx1 = document.getElementById('trenChart').getContext('2d');
        const trenChart = new Chart(ctx1, {
            type: 'line',
            data: {
                labels: ['Hari 1', 'Hari 2', 'Hari 3', 'Hari 4', 'Hari 5', 'Hari 6', 'Hari 7'],
                datasets: [{
                    label: 'Pendapatan',
                    data: [{{ collect($trenPenjualan)->pluck('pendapatan')->join(', ') }}],
                    borderColor: '#7c3aed',
                    backgroundColor: 'rgba(124,58,237,0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: '#7c3aed',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(124,58,237,0.1)'
                        },
                        ticks: {
                            color: '#7c3aed'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#7c3aed'
                        }
                    }
                }
            }
        });

        // Metode Pembayaran Chart
        const ctx2 = document.getElementById('metodeChart').getContext('2d');
        const metodeChart = new Chart(ctx2, {
            type: 'doughnut',
            data: {
                labels: ['Tunai', 'Debit', 'Kredit', 'QRIS'],
                datasets: [{
                    data: [{{ $metodePembayaran->pluck('jumlah')->join(', ') }}],
                    backgroundColor: [
                        '#7c3aed', '#4f46e5', '#3b82f6', '#10b981'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            color: '#7c3aed',
                            font: {
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        borderColor: '#7c3aed',
                        borderWidth: 1
                    }
                }
            }
        });
</script>
@endsection