@extends('layouts.app')
@section('title', 'Produk')
@section('content')

<div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
    <div>
        <div style="font-size:18px;font-weight:600;color:var(--text)">Manajemen Produk</div>
        <div style="font-size:12px;color:var(--text3);margin-top:2px">Kelola semua produk toko</div>
    </div>
    <a href="{{ route('admin.produk.create') }}"
        style="display:flex;align-items:center;gap:8px;padding:10px 18px;border-radius:10px;background:var(--accent);color:#fff;text-decoration:none;font-size:13px;font-weight:500">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

@if(session('success'))
<div style="padding:12px 16px;border-radius:10px;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.3);color:#059669;font-size:13px;margin-bottom:16px;display:flex;align-items:center;gap:8px">
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

<div class="gc" style="padding:0;overflow:hidden">
    @if($produks->isEmpty())
    <div style="text-align:center;padding:48px 0;color:var(--text3)">
        <i class="bi bi-box-seam" style="font-size:36px;display:block;margin-bottom:12px"></i>
        Belum ada produk. Tambahkan sekarang!
    </div>
    @else
    <table style="width:100%;border-collapse:collapse">
        <thead>
            <tr style="border-bottom:0.5px solid var(--glass-border)">
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">#</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Produk</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">SKU</th>
                <th style="text-align:left;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Kategori</th>
                <th style="text-align:right;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Harga Jual</th>
                <th style="text-align:center;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Stok</th>
                <th style="text-align:center;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Status</th>
                <th style="text-align:center;padding:14px 16px;font-size:12px;color:var(--text3);font-weight:500">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($produks as $produk)
            <tr style="border-bottom:0.5px solid var(--glass-border);transition:background .15s"
                onmouseover="this.style.background='var(--glass-hover)'"
                onmouseout="this.style.background='transparent'">
                <td style="padding:12px 16px;font-size:13px;color:var(--text3)">{{ $loop->iteration }}</td>
                <td style="padding:12px 16px">
                    <div style="display:flex;align-items:center;gap:10px">
                        @if($produk->fotoUtama)
                            <img src="{{ Storage::url($produk->fotoUtama->path) }}"
                                style="width:40px;height:40px;border-radius:10px;object-fit:cover;border:0.5px solid var(--glass-border)">
                        @else
                            <div style="width:40px;height:40px;border-radius:10px;background:rgba(124,58,237,0.1);display:flex;align-items:center;justify-content:center;color:var(--accent);flex-shrink:0">
                                <i class="bi bi-image" style="font-size:16px"></i>
                            </div>
                        @endif
                        <div>
                            <div style="font-size:13px;font-weight:500;color:var(--text)">{{ $produk->nama }}</div>
                            <div style="font-size:11px;color:var(--text3)">
                                Margin: Rp {{ number_format($produk->margin, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </td>
                <td style="padding:12px 16px;font-size:12px;color:var(--text2);font-family:monospace">
                    {{ $produk->sku }}
                </td>
                <td style="padding:12px 16px">
                    <span style="background:{{ $produk->kategori->warna }}25;color:{{ $produk->kategori->warna }};border:0.5px solid {{ $produk->kategori->warna }}50;padding:3px 10px;border-radius:20px;font-size:12px">
                        {{ $produk->kategori->nama }}
                    </span>
                </td>
                <td style="padding:12px 16px;text-align:right;font-size:13px;font-weight:500;color:var(--text)">
                    Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}
                </td>
                <td style="padding:12px 16px;text-align:center">
                    @if($produk->stok <= 5)
                        <span style="background:rgba(239,68,68,0.1);color:#ef4444;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:500">
                            {{ $produk->stok }}
                        </span>
                    @elseif($produk->stok <= 20)
                        <span style="background:rgba(245,158,11,0.1);color:#f59e0b;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:500">
                            {{ $produk->stok }}
                        </span>
                    @else
                        <span style="background:rgba(16,185,129,0.1);color:#10b981;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:500">
                            {{ $produk->stok }}
                        </span>
                    @endif
                </td>
                <td style="padding:12px 16px;text-align:center">
                    @if($produk->status === 'aktif')
                        <span style="background:rgba(16,185,129,0.1);color:#10b981;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:500">
                            Aktif
                        </span>
                    @else
                        <span style="background:rgba(107,114,128,0.1);color:#6b7280;padding:3px 10px;border-radius:20px;font-size:12px;font-weight:500">
                            Nonaktif
                        </span>
                    @endif
                </td>
                <td style="padding:12px 16px;text-align:center">
                    <div style="display:flex;align-items:center;justify-content:center;gap:6px">
                        <a href="{{ route('admin.produk.show', $produk) }}"
                            style="width:32px;height:32px;border-radius:8px;background:rgba(124,58,237,0.1);color:var(--accent);display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px"
                            onmouseover="this.style.background='rgba(124,58,237,0.2)'"
                            onmouseout="this.style.background='rgba(124,58,237,0.1)'">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('admin.produk.edit', $produk) }}"
                            style="width:32px;height:32px;border-radius:8px;background:rgba(245,158,11,0.1);color:#f59e0b;display:flex;align-items:center;justify-content:center;text-decoration:none;font-size:14px"
                            onmouseover="this.style.background='rgba(245,158,11,0.2)'"
                            onmouseout="this.style.background='rgba(245,158,11,0.1)'">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('admin.produk.destroy', $produk) }}" method="POST"
                            onsubmit="return confirm('Yakin hapus produk {{ $produk->nama }}?')">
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
    @endif
</div>

@endsection