@extends('layouts.app')
@section('title', 'Manajemen Kasir')
@section('content')

<div class="gc">
    <div class="card-head">
        <div class="card-title">Manajemen Kasir</div>
        <a href="{{ route('admin.kasir.create') }}" class="card-link">Tambah Kasir</a>
    </div>

    @if(session('success'))
        <div style="background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);border-radius:10px;padding:12px;margin-bottom:16px;color:#0f766e">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:0.5px solid var(--glass-border)">
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">#</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Nama</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Email</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Status</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Tanggal Dibuat</th>
                <th style="text-align:center;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kasirs as $kasir)
            <tr style="border-bottom:0.5px solid var(--glass-border);transition:background .15s"
                onmouseover="this.style.background='var(--glass-hover)'"
                onmouseout="this.style.background='transparent'">
                <td style="padding:12px 16px;font-size:13px;color:var(--text3)">{{ $loop->iteration }}</td>
                <td style="padding:12px 16px;font-size:13px;color:var(--text)">{{ $kasir->name }}</td>
                <td style="padding:12px 16px;font-size:13px;color:var(--text2)">{{ $kasir->email }}</td>
                <td style="padding:12px 16px">
                    <span style="font-size:11px;color:#10b981;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);padding:3px 10px;border-radius:20px">
                        Aktif
                    </span>
                </td>
                <td style="padding:12px 16px;font-size:13px;color:var(--text3)">{{ $kasir->created_at->format('d M Y H:i') }}</td>
                <td style="padding:12px 16px;text-align:center">
                    <div style="display:flex;align-items:center;justify-content:center;gap:6px">
                        <a href="{{ route('admin.kasir.edit', $kasir) }}"
                            style="width:32px;height:32px;border-radius:8px;background:rgba(107,114,128,0.1);color:#6b7280;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px"
                            onmouseover="this.style.background='rgba(107,114,128,0.2)'"
                            onmouseout="this.style.background='rgba(107,114,128,0.1)'">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="{{ route('admin.kasir.reset-password', $kasir) }}"
                            style="width:32px;height:32px;border-radius:8px;background:rgba(245,158,11,0.1);color:#f59e0b;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px"
                            onmouseover="this.style.background='rgba(245,158,11,0.2)'"
                            onmouseout="this.style.background='rgba(245,158,11,0.1)'">
                            <i class="bi bi-key"></i>
                        </a>
                        <form action="{{ route('admin.kasir.destroy', $kasir) }}" method="POST"
                            onsubmit="return confirm('Yakin hapus kasir ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:32px;height:32px;border-radius:8px;background:rgba(239,68,68,0.1);color:#ef4444;border:none;cursor:pointer;font-size:14px"
                                onmouseover="this.style.background='rgba(239,68,68,0.2)'"
                                onmouseout="this.style.background='rgba(239,68,68,0.1)'">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div style="display:flex;justify-content:flex-end;margin-top:16px">
        <div style="display:flex;gap:6px;align-items:center">
            @if($kasirs->onFirstPage())
                <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text3);font-size:12px">‹</span>
            @else
                <a href="{{ $kasirs->previousPageUrl() }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">‹</a>
            @endif
            
            @for($i = 1; $i <= $kasirs->lastPage(); $i++)
                @if($i == $kasirs->currentPage())
                    <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.15);display:flex;align-items:center;justify-content:center;color:#7c3aed;font-size:12px;font-weight:600">{{ $i }}</span>
                @else
                    <a href="{{ $kasirs->url($i) }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">{{ $i }}</a>
                @endif
            @endfor
            
            @if($kasirs->hasMorePages())
                <a href="{{ $kasirs->nextPageUrl() }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">›</a>
            @else
                <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text3);font-size:12px">›</span>
            @endif
        </div>
    </div>
</div>
@endsection
