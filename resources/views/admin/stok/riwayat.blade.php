@extends('layouts.app')
@section('title', 'Riwayat Perubahan Stok')
@section('content')

<div class="gc">
    <div class="card-head">
        <div class="card-title">Riwayat Perubahan Stok</div>
        <a href="{{ route('admin.stok.index') }}" class="card-link">Kembali ke Stok</a>
    </div>

    @if($riwayats->isEmpty())
        <div style="text-align:center;color:var(--text3);font-size:12px;padding:20px 0">
            <i class="bi bi-clock-history" style="font-size:24px;display:block;margin-bottom:8px"></i>
            Belum ada riwayat perubahan stok
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">#</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Produk</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Stok Awal</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Stok Akhir</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Selisih</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Keterangan</th>
                        <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border)">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($riwayats as $riwayat)
                    <tr style="transition:background .2s">
                        <td style="padding:14px 12px;font-size:14px;color:var(--text)">{{ $loop->iteration }}</td>
                        <td style="padding:14px 12px;font-size:14px;color:var(--text)">{{ $riwayat->produk_nama }}</td>
                        <td style="padding:14px 12px;text-align:center">
                            @if($riwayat->selisih > 0)
                                <span style="font-size:11px;color:#10b981;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);padding:2px 8px;border-radius:20px">{{ $riwayat->stok_awal }}</span>
                            @else
                                <span style="font-size:11px;color:#ef4444;background:rgba(239,68,68,0.1);border:0.5px solid rgba(239,68,68,0.2);padding:2px 8px;border-radius:20px">{{ $riwayat->stok_awal }}</span>
                            @endif
                        </td>
                        <td style="padding:14px 12px;text-align:center">
                            @if($riwayat->selisih > 0)
                                <span style="font-size:11px;color:#10b981;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);padding:2px 8px;border-radius:20px">{{ $riwayat->stok_akhir }}</span>
                            @else
                                <span style="font-size:11px;color:#ef4444;background:rgba(239,68,68,0.1);border:0.5px solid rgba(239,68,68,0.2);padding:2px 8px;border-radius:20px">{{ $riwayat->stok_akhir }}</span>
                            @endif
                        </td>
                        <td style="padding:14px 12px;text-align:center">
                            @if($riwayat->selisih > 0)
                                <span style="font-size:11px;color:#10b981;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);padding:2px 8px;border-radius:20px">+{{ $riwayat->selisih }}</span>
                            @elseif($riwayat->selisih < 0)
                                <span style="font-size:11px;color:#ef4444;background:rgba(239,68,68,0.1);border:0.5px solid rgba(239,68,68,0.2);padding:2px 8px;border-radius:20px">{{ $riwayat->selisih }}</span>
                            @else
                                <span style="font-size:11px;color:#6b7280;background:rgba(107,114,128,0.1);border:0.5px solid rgba(107,114,128,0.2);padding:2px 8px;border-radius:20px">{{ $riwayat->selisih }}</span>
                            @endif
                        </td>
                        <td style="padding:14px 12px;font-size:14px;color:var(--text)">{{ $riwayat->keterangan }}</td>
                        <td style="padding:14px 12px;font-size:14px;color:var(--text3)">{{ \Carbon\Carbon::parse($riwayat->created_at)->locale('id')->isoFormat('DD MMM YYYY HH:mm') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="display:flex;justify-content:flex-end;margin-top:16px">
            <div style="display:flex;gap:6px;align-items:center">
                @if($riwayats->onFirstPage())
                    <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text3);font-size:12px">‹</span>
                @else
                    <a href="{{ $riwayats->previousPageUrl() }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">‹</a>
                @endif
                
                @for($i = 1; $i <= $riwayats->lastPage(); $i++)
                    @if($i == $riwayats->currentPage())
                        <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.15);display:flex;align-items:center;justify-content:center;color:#7c3aed;font-size:12px;font-weight:600">{{ $i }}</span>
                    @else
                        <a href="{{ $riwayats->url($i) }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">{{ $i }}</a>
                    @endif
                @endfor
                
                @if($riwayats->hasMorePages())
                    <a href="{{ $riwayats->nextPageUrl() }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">›</a>
                @else
                    <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text3);font-size:12px">›</span>
                @endif
            </div>
        </div>
    @endif
</div>

@endsection
