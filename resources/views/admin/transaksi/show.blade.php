@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('content')

<div class="gc">
    <div class="card-head">
        <div class="card-title">Detail Transaksi</div>
        <a href="{{ route('admin.transaksi.index') }}" class="card-link">Kembali</a>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
        <div style="background:var(--glass);border:0.5px solid var(--glass-border);border-radius:12px;padding:16px">
            <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:12px">Informasi Transaksi</div>
            <div style="display:grid;gap:8px">
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Nomor:</span>
                    <span style="font-size:12px;color:#7c3aed;background:rgba(124,58,237,0.1);border:0.5px solid rgba(124,58,237,0.2);padding:2px 8px;border-radius:20px">{{ $transaksi->nomor_transaksi }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Tanggal:</span>
                    <span style="font-size:12px;color:var(--text)">{{ $transaksi->created_at->format('d M Y H:i') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Kasir:</span>
                    <span style="font-size:12px;color:var(--text)">{{ $transaksi->kasir->name }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Metode Pembayaran:</span>
                    <span style="font-size:12px;color:#4f46e5;background:rgba(79,70,229,0.1);border:0.5px solid rgba(79,70,229,0.2);padding:2px 8px;border-radius:20px">{{ ucfirst($transaksi->metode_pembayaran) }}</span>
                </div>
            </div>
        </div>
        <div style="background:var(--glass);border:0.5px solid var(--glass-border);border-radius:12px;padding:16px">
            <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:12px">Ringkasan Keuangan</div>
            <div style="display:grid;gap:8px">
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(16,185,129,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Subtotal:</span>
                    <span style="font-size:12px;color:#10b981;font-weight:600">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(245,158,11,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Diskon:</span>
                    <span style="font-size:12px;color:#f59e0b;font-weight:600">Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(59,130,246,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Total Bayar:</span>
                    <span style="font-size:12px;color:#3b82f6;font-weight:600">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Uang Diterima:</span>
                    <span style="font-size:12px;color:#7c3aed;font-weight:600">Rp {{ number_format($transaksi->uang_diterima, 0, ',', '.') }}</span>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(245,158,11,0.05)">
                    <span style="font-size:12px;color:var(--text3)">Kembalian:</span>
                    <span style="font-size:12px;color:#f59e0b;font-weight:600">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div style="margin-bottom:16px">
        <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:12px">Detail Produk</div>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">#</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Produk</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Harga Satuan</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Jumlah</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksi->details as $detail)
                    <tr style="transition:background .2s">
                        <td style="padding:14px 12px;font-size:14px;color:var(--text)">{{ $loop->iteration }}</td>
                        <td style="padding:14px 12px;font-size:14px;color:var(--text)">{{ $detail->produk->nama }}</td>
                        <td style="padding:14px 12px;font-size:14px;color:#10b981;font-weight:600">Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                        <td style="padding:14px 12px;font-size:14px;color:var(--text);text-align:center">{{ $detail->jumlah }}</td>
                        <td style="padding:14px 12px;font-size:14px;color:#10b981;font-weight:600">Rp {{ number_format($detail->sub_total, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:rgba(124,58,237,0.05);border-top:0.5px solid var(--glass-border)">
                        <td colspan="4" style="padding:14px 12px;font-size:14px;color:var(--text);text-align:right;font-weight:600">Total</td>
                        <td style="padding:14px 12px;font-size:14px;color:#10b981;font-weight:600">Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px">
        <a href="{{ route('admin.transaksi.index') }}" style="display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);text-decoration:none;font-size:14px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">
            <i class="bi bi-arrow-left" style="font-size:14px"></i> Kembali
        </a>
        <div style="display:flex;gap:8px;align-items:center">
            <a href="{{ route('admin.transaksi.cetak', $transaksi) }}" target="_blank" style="display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;border:0.5px solid rgba(124,58,237,0.3);background:linear-gradient(135deg,#7c3aed,#4f46e5);color:#fff;font-size:14px;font-weight:600;transition:all .2s;text-decoration:none;border:none;cursor:pointer" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(124,58,237,0.3)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                <i class="bi bi-printer" style="font-size:14px"></i> Cetak Struk
            </a>
            <form action="{{ route('admin.transaksi.destroy', $transaksi) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin batalkan transaksi ini? Stok akan dikembalikan.')">
                @csrf
                @method('DELETE')
                <button type="submit" style="display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;border:0.5px solid rgba(239,68,68,0.3);background:linear-gradient(135deg,#ef4444,#dc2626);color:#fff;font-size:14px;font-weight:600;transition:all .2s;border:none;cursor:pointer" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(239,68,68,0.3)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                    <i class="bi bi-x-circle" style="font-size:14px"></i> Batalkan Transaksi
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
