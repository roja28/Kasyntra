@extends('layouts.app')
@section('title', 'Detail Produk')
@section('content')

<div style="max-width:720px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
        <a href="{{ route('admin.produk.index') }}"
            style="width:36px;height:36px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <div style="font-size:17px;font-weight:600;color:var(--text)">Detail Produk</div>
            <div style="font-size:12px;color:var(--text3)">{{ $produk->sku }}</div>
        </div>
        <a href="{{ route('admin.produk.edit', $produk) }}"
            style="margin-left:auto;display:flex;align-items:center;gap:6px;padding:8px 16px;border-radius:10px;background:#f59e0b;color:#fff;text-decoration:none;font-size:13px;font-weight:500">
            <i class="bi bi-pencil"></i> Edit
        </a>
    </div>

    {{-- Foto --}}
    @if($produk->fotos->count() > 0)
    <div class="gc" style="margin-bottom:16px">
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            @foreach($produk->fotos as $foto)
            <img src="{{ Storage::url($foto->path) }}"
                style="width:{{ $foto->is_utama ? '160px' : '80px' }};height:{{ $foto->is_utama ? '160px' : '80px' }};object-fit:cover;border-radius:12px;border:{{ $foto->is_utama ? '2px solid var(--accent)' : '0.5px solid var(--glass-border)' }}">
            @endforeach
        </div>
    </div>
    @endif

    <div class="gc" style="margin-bottom:16px">
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div>
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Nama Produk</div>
                <div style="font-size:15px;font-weight:600;color:var(--text)">{{ $produk->nama }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Kategori</div>
                <span style="background:{{ $produk->kategori->warna }}25;color:{{ $produk->kategori->warna }};border:0.5px solid {{ $produk->kategori->warna }}50;padding:4px 12px;border-radius:20px;font-size:13px">
                    {{ $produk->kategori->nama }}
                </span>
            </div>
            <div>
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Harga Beli</div>
                <div style="font-size:15px;font-weight:500;color:var(--text)">Rp {{ number_format($produk->harga_beli, 0, ',', '.') }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Harga Jual</div>
                <div style="font-size:15px;font-weight:600;color:var(--accent)">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Margin</div>
                <div style="font-size:15px;font-weight:500;color:#10b981">Rp {{ number_format($produk->margin, 0, ',', '.') }}</div>
            </div>
            <div>
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Stok</div>
                <div style="font-size:15px;font-weight:600;color:{{ $produk->stok <= 5 ? '#ef4444' : ($produk->stok <= 20 ? '#f59e0b' : '#10b981') }}">
                    {{ $produk->stok }} unit
                </div>
            </div>
            <div>
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Status</div>
                <span style="background:{{ $produk->status === 'aktif' ? 'rgba(16,185,129,0.1)' : 'rgba(107,114,128,0.1)' }};color:{{ $produk->status === 'aktif' ? '#10b981' : '#6b7280' }};padding:4px 12px;border-radius:20px;font-size:13px;font-weight:500">
                    {{ ucfirst($produk->status) }}
                </span>
            </div>
            <div>
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Ditambahkan</div>
                <div style="font-size:13px;color:var(--text2)">{{ $produk->created_at->format('d M Y') }}</div>
            </div>
            @if($produk->deskripsi)
            <div style="grid-column:1/-1">
                <div style="font-size:11px;color:var(--text3);margin-bottom:4px;text-transform:uppercase;letter-spacing:.05em">Deskripsi</div>
                <div style="font-size:13px;color:var(--text2);line-height:1.6">{{ $produk->deskripsi }}</div>
            </div>
            @endif
        </div>
    </div>
</div>

@endsection