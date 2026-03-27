@extends('layouts.kasir')

@section('title', 'Riwayat Transaksi — Kasyntra')

@section('content')
<div class="gc">
    <div class="card-head">
        <div class="card-title">Daftar Transaksi</div>
        <a href="{{ route('kasir.transaksi') }}" class="card-link">Transaksi Baru</a>
    </div>

    @if(session('success'))
        <div style="background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);border-radius:10px;padding:12px;margin-bottom:16px;color:#0f766e">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Filter -->
    <form action="{{ route('kasir.transaksi.riwayat') }}" method="GET" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:16px">
        <div>
            <label for="tanggal" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Tanggal</label>
            <input type="date" class="form-control" name="tanggal" value="{{ request('tanggal') }}"
                   style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                   onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                   onblur="this.style.borderColor='var(--glass-border)'">
        </div>
        <div>
            <label for="metode_pembayaran" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Metode Pembayaran</label>
            <select class="form-select" name="metode_pembayaran" id="metode_pembayaran"
                   style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                   onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                   onblur="this.style.borderColor='var(--glass-border)'">
                <option value="">Semua Metode</option>
                <option value="tunai" {{ request('metode_pembayaran') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="debit" {{ request('metode_pembayaran') == 'debit' ? 'selected' : '' }}>Debit</option>
                <option value="kredit" {{ request('metode_pembayaran') == 'kredit' ? 'selected' : '' }}>Kredit</option>
                <option value="qris" {{ request('metode_pembayaran') == 'qris' ? 'selected' : '' }}>QRIS</option>
            </select>
        </div>
        <div>
            <label class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">&nbsp;</label>
            <button type="submit" style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid rgba(124,58,237,0.3);background:linear-gradient(135deg,#7c3aed,#4f46e5);color:#fff;font-size:14px;font-weight:600;transition:all .2s;border:none;cursor:pointer" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(124,58,237,0.3)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                <i class="bi bi-search" style="font-size:14px;margin-right:6px"></i> Filter
            </button>
        </div>
    </form>

    @if($transaksis->isEmpty())
    <div style="text-align:center;padding:40px;color:var(--text3)">
        <i class="bi bi-receipt" style="font-size:48px;opacity:0.3"></i>
        <div style="margin-top:8px;font-size:14px">Belum ada transaksi</div>
    </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:0.5px solid var(--glass-border)">
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">#</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Nomor Transaksi</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Tanggal</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Metode</th>
                <th style="text-align:right;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Total</th>
                <th style="text-align:right;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Bayar</th>
                <th style="text-align:right;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Kembalian</th>
                <th style="text-align:center;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transaksis as $trx)
            <tr style="border-bottom:0.5px solid var(--glass-border);transition:background .15s"
                onmouseover="this.style.background='var(--glass-hover)'"
                onmouseout="this.style.background='transparent'">
                <td style="padding:12px 16px;font-size:13px;color:var(--text3)">{{ $loop->iteration }}</td>
                <td style="padding:12px 16px">
                    <span style="font-size:11px;color:#7c3aed;background:rgba(124,58,237,0.1);border:0.5px solid rgba(124,58,237,0.2);padding:3px 10px;border-radius:20px">
                        {{ $trx->nomor_transaksi }}
                    </span>
                </td>
                <td style="padding:12px 16px;font-size:13px;color:var(--text)">{{ $trx->created_at->format('d M Y H:i') }}</td>
                <td style="padding:12px 16px">
                    <span style="font-size:11px;color:#4f46e5;background:rgba(79,70,229,0.1);border:0.5px solid rgba(79,70,229,0.2);padding:3px 10px;border-radius:20px">
                        {{ ucfirst($trx->metode_pembayaran) }}
                    </span>
                </td>
                <td style="padding:12px 16px;text-align:right;font-size:13px;font-weight:500;color:#10b981">
                    Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                </td>
                <td style="padding:12px 16px;text-align:right;font-size:13px;font-weight:500;color:#3b82f6">
                    Rp {{ number_format($trx->total_bayar, 0, ',', '.') }}
                </td>
                <td style="padding:12px 16px;text-align:right;font-size:13px;font-weight:500;color:#f59e0b">
                    Rp {{ number_format($trx->kembalian, 0, ',', '.') }}
                </td>
                <td style="padding:12px 16px;text-align:center">
                    <div style="display:flex;align-items:center;justify-content:center;gap:6px">
                        <button style="width:32px;height:32px;border-radius:8px;background:rgba(59,130,246,0.1);color:#3b82f6;border:none;cursor:pointer;font-size:14px" onclick="showDetail({{ $trx->id }})"
                            onmouseover="this.style.background='rgba(59,130,246,0.2)'"
                            onmouseout="this.style.background='rgba(59,130,246,0.1)'">
                            <i class="bi bi-eye"></i>
                        </button>
                        <a href="{{ route('kasir.transaksi.cetak', $trx->id) }}" target="_blank"
                            style="width:32px;height:32px;border-radius:8px;background:rgba(124,58,237,0.1);color:var(--accent);display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px"
                            onmouseover="this.style.background='rgba(124,58,237,0.2)'"
                            onmouseout="this.style.background='rgba(124,58,237,0.1)'">
                            <i class="bi bi-printer"></i>
                        </a>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="display:flex;justify-content:flex-end;margin-top:16px">
        <div style="display:flex;gap:6px;align-items:center">
            @if($transaksis->onFirstPage())
                <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text3);font-size:12px">‹</span>
            @else
                <a href="{{ $transaksis->previousPageUrl() }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">‹</a>
            @endif
            
            @for($i = 1; $i <= $transaksis->lastPage(); $i++)
                @if($i == $transaksis->currentPage())
                    <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.15);display:flex;align-items:center;justify-content:center;color:#7c3aed;font-size:12px;font-weight:600">{{ $i }}</span>
                @else
                    <a href="{{ $transaksis->url($i) }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">{{ $i }}</a>
                @endif
            @endfor
            
            @if($transaksis->hasMorePages())
                <a href="{{ $transaksis->nextPageUrl() }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">›</a>
            @else
                <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text3);font-size:12px">›</span>
            @endif
        </div>
    </div>
    @endif
</div>

<!-- Modal Detail -->
<div id="detail-overlay" onclick="hideDetailModal()"
    style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);backdrop-filter:blur(4px);z-index:999;align-items:center;justify-content:center">
    <div onclick="event.stopPropagation()"
        style="background:var(--bg1);border:0.5px solid var(--glass-border);border-radius:20px;padding:32px;width:90%;max-width:700px;max-height:80vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,0.2)">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <div style="font-size:17px;font-weight:600;color:var(--text)">Detail Transaksi</div>
            <button onclick="hideDetailModal()" style="width:32px;height:32px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);cursor:pointer;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-x-lg" style="font-size:14px"></i>
            </button>
        </div>
        <div id="detail-content">
            <!-- Detail akan dimuat di sini -->
        </div>
    </div>
</div>

<script>
    async function showDetail(id) {
        try {
            const res = await fetch(`/kasir/transaksi/detail/${id}`);
            const data = await res.json();
            
            let html = `
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                    <div>
                        <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Nomor Transaksi</div>
                        <div style="font-size:14px;font-weight:600;color:var(--text)">${data.nomor_transaksi}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Tanggal</div>
                        <div style="font-size:14px;color:var(--text)">${data.created_at}</div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                    <div>
                        <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Kasir</div>
                        <div style="font-size:14px;color:var(--text)">${data.kasir.name}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Metode Pembayaran</div>
                        <div style="font-size:14px;color:var(--text)">${data.metode_pembayaran}</div>
                    </div>
                </div>
                <hr style="border-color:var(--glass-border);margin:16px 0">
                <div style="margin-bottom:16px">
                    <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:12px">Produk yang dibeli:</div>
                    <div style="border:0.5px solid var(--glass-border);border-radius:10px;overflow:hidden">
            `;
            
            data.details.forEach((d, index) => {
                const bgColor = index % 2 === 0 ? 'var(--glass)' : 'transparent';
                html += `
                    <div style="display:flex;justify-content:space-between;padding:10px 14px;background:${bgColor}">
                        <div style="flex:1">
                            <div style="font-size:13px;color:var(--text)">${d.produk.nama}</div>
                            <div style="font-size:11px;color:var(--text3)">Rp ${d.harga_satuan.toLocaleString()} x ${d.jumlah}</div>
                        </div>
                        <div style="font-size:13px;font-weight:500;color:var(--text);text-align:right">
                            Rp ${d.sub_total.toLocaleString()}
                        </div>
                    </div>
                `;
            });

            html += `
                    </div>
                </div>
                <hr style="border-color:var(--glass-border);margin:16px 0">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                    <div>
                        <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Subtotal</div>
                        <div style="font-size:14px;color:var(--text)">Rp ${data.total_harga.toLocaleString()}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Diskon</div>
                        <div style="font-size:14px;color:var(--text)">Rp ${data.diskon.toLocaleString()}</div>
                    </div>
                </div>
                <div style="margin-top:16px;padding:12px;background:rgba(8,145,178,0.1);border-radius:10px">
                    <div style="display:flex;justify-content:space-between;align-items:center">
                        <div style="font-size:14px;font-weight:600;color:var(--text)">Total Bayar</div>
                        <div style="font-size:18px;font-weight:700;color:var(--accent)">Rp ${data.total_bayar.toLocaleString()}</div>
                    </div>
                </div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:16px">
                    <div>
                        <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Uang Diterima</div>
                        <div style="font-size:14px;color:var(--text)">Rp ${data.uang_diterima.toLocaleString()}</div>
                    </div>
                    <div>
                        <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Kembalian</div>
                        <div style="font-size:14px;font-weight:600;color:#10b981">Rp ${data.kembalian.toLocaleString()}</div>
                    </div>
                </div>
            `;

            document.getElementById('detail-content').innerHTML = html;
            showDetailModal();
        } catch (err) {
            console.error(err);
            alert('Gagal memuat detail.');
        }
    }

    function showDetailModal() {
        const overlay = document.getElementById('detail-overlay');
        overlay.style.display = 'flex';
    }

    function hideDetailModal() {
        const overlay = document.getElementById('detail-overlay');
        overlay.style.display = 'none';
    }

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') hideDetailModal();
    });
</script>
@endsection