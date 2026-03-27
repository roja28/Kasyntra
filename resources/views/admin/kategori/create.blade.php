@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')

<div style="max-width:560px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
        <a href="{{ route('admin.kategori.index') }}"
            style="width:36px;height:36px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <div style="font-size:17px;font-weight:600;color:var(--text)">Tambah Kategori</div>
            <div style="font-size:12px;color:var(--text3)">Isi form di bawah</div>
        </div>
    </div>

    <div class="gc">
        <form action="{{ route('admin.kategori.store') }}" method="POST">
            @csrf

            <div style="margin-bottom:18px">
                <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Nama Kategori</label>
                <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Makanan"
                    style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                    onfocus="this.style.borderColor='var(--accent)'"
                    onblur="this.style.borderColor='var(--glass-border)'">
                @error('nama')<div style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</div>@enderror
            </div>

            <div style="margin-bottom:18px">
                <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Deskripsi</label>
                <textarea name="deskripsi" rows="3" placeholder="Deskripsi kategori (opsional)"
                    style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none;resize:vertical"
                    onfocus="this.style.borderColor='var(--accent)'"
                    onblur="this.style.borderColor='var(--glass-border)'">{{ old('deskripsi') }}</textarea>
            </div>

            <div style="margin-bottom:18px">
                <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Ikon Bootstrap</label>
                <input type="text" name="ikon" value="{{ old('ikon', 'bi-tag') }}" placeholder="Contoh: bi-tag"
                    style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                    onfocus="this.style.borderColor='var(--accent)'"
                    onblur="this.style.borderColor='var(--glass-border)'">
                <div style="font-size:11px;color:var(--text3);margin-top:4px">
                    Cari ikon di <a href="https://icons.getbootstrap.com" target="_blank" style="color:var(--accent)">icons.getbootstrap.com</a>
                </div>
            </div>

            <div style="margin-bottom:24px">
                <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Warna</label>
                <div style="display:flex;align-items:center;gap:10px">
                    <input type="color" name="warna" value="{{ old('warna', '#7c3aed') }}"
                        style="width:44px;height:44px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);cursor:pointer;padding:2px">
                    <div style="font-size:12px;color:var(--text2)">Pilih warna untuk ikon kategori</div>
                </div>
            </div>

            <button type="submit"
                style="width:100%;padding:12px;border-radius:10px;background:var(--accent);color:#fff;border:none;font-size:14px;font-weight:500;cursor:pointer;transition:opacity .15s"
                onmouseover="this.style.opacity='.85'"
                onmouseout="this.style.opacity='1'">
                <i class="bi bi-check-lg me-1"></i> Simpan Kategori
            </button>
        </form>
    </div>
</div>

@endsection