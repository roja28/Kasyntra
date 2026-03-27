@extends('layouts.app')
@section('title', 'Kategori')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
    <div>
        <div style="font-size:18px;font-weight:600;color:var(--text)">Manajemen Kategori</div>
        <div style="font-size:12px;color:var(--text3);margin-top:2px">Kelola kategori produk</div>
    </div>
    <a href="{{ route('admin.kategori.create') }}"
        style="display:flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;background:var(--accent);color:#fff;text-decoration:none;font-size:13px;font-weight:500">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</div>

@if(session('success'))
<div style="padding:12px 16px;border-radius:10px;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.3);color:#059669;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

<div class="gc">
    @if($kategoris->isEmpty())
    <div style="text-align:center;padding:40px 0;color:var(--text3)">
        <i class="bi bi-tag" style="font-size:32px;display:block;margin-bottom:10px"></i>
        Belum ada kategori. Tambahkan sekarang!
    </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:0.5px solid var(--glass-border)">
                <th style="text-align:left;padding:10px 14px;font-size:12px;color:var(--text3);font-weight:500">#</th>
                <th style="text-align:left;padding:10px 14px;font-size:12px;color:var(--text3);font-weight:500">Kategori</th>
                <th style="text-align:left;padding:10px 14px;font-size:12px;color:var(--text3);font-weight:500">Deskripsi</th>
                <th style="text-align:center;padding:10px 14px;font-size:12px;color:var(--text3);font-weight:500">Jumlah Produk</th>
                <th style="text-align:center;padding:10px 14px;font-size:12px;color:var(--text3);font-weight:500">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($kategoris as $kategori)
            <tr style="border-bottom:0.5px solid var(--glass-border);transition:background .15s"
                onmouseover="this.style.background='var(--glass-hover)'"
                onmouseout="this.style.background='transparent'">
                <td style="padding:12px 14px;font-size:13px;color:var(--text3)">{{ $loop->iteration }}</td>
                <td style="padding:12px 14px">
                    <div style="display:flex;align-items:center;gap:10px">
                        <div style="width:36px;height:36px;border-radius:10px;background:{{ $kategori->warna }}80;border:1px solid {{ $kategori->warna }}60;display:flex;align-items:center;justify-content:center;color:{{ $kategori->warna }};font-size:16px;flex-shrink:0">
                            <i class="bi {{ $kategori->ikon }}"></i>
                        </div>
                        <div style="font-size:13px;font-weight:500;color:var(--text)">{{ $kategori->nama }}</div>
                    </div>
                </td>
                <td style="padding:12px 14px;font-size:13px;color:var(--text2)">
                    {{ $kategori->deskripsi ?? '-' }}
                </td>
                <td style="padding:12px 14px;text-align:center">
                    <span style="background:rgba(124,58,237,0.1);color:var(--accent);padding:4px 12px;border-radius:20px;font-size:12px;font-weight:500">
                        {{ $kategori->produks_count }} produk
                    </span>
                </td>
                <td style="padding:12px 14px;text-align:center">
                    <div style="display:flex;align-items:center;justify-content:center;gap:6px">
                        <a href="{{ route('admin.kategori.edit', $kategori) }}"
                            style="width:32px;height:32px;border-radius:8px;background:rgba(245,158,11,0.1);color:#f59e0b;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px;transition:all .15s"
                            onmouseover="this.style.background='rgba(245,158,11,0.2)'"
                            onmouseout="this.style.background='rgba(245,158,11,0.1)'">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST"
                            onsubmit="return confirm('Yakin hapus kategori {{ $kategori->nama }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                style="width:32px;height:32px;border-radius:8px;background:rgba(239,68,68,0.1);color:#ef4444;border:none;cursor:pointer;font-size:14px;transition:all .15s"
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
    @endif
</div>

@endsection