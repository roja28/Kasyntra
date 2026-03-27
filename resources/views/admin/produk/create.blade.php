@extends('layouts.app')
@section('title', 'Tambah Produk')
@section('content')

<div style="max-width:720px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
        <a href="{{ route('admin.produk.index') }}"
            style="width:36px;height:36px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <div style="font-size:17px;font-weight:600;color:var(--text)">Tambah Produk</div>
            <div style="font-size:12px;color:var(--text3)">Isi form di bawah</div>
        </div>
    </div>

    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Info Dasar --}}
        <div class="gc" style="margin-bottom:16px">
            <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:16px;padding-bottom:10px;border-bottom:0.5px solid var(--glass-border)">
                <i class="bi bi-info-circle" style="color:var(--accent)"></i> Informasi Dasar
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="grid-column:1/-1">
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Nama Produk</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Nama produk"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                    @error('nama')<div style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">SKU / Kode Produk</label>
                    <input type="text" name="sku" value="{{ old('sku') }}" placeholder="Contoh: PRD-001"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none;font-family:monospace"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                    @error('sku')<div style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Kategori</label>
                    <select name="kategori_id"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id')<div style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</div>@enderror
                </div>

                <div style="grid-column:1/-1">
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" placeholder="Deskripsi produk (opsional)"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none;resize:vertical"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">{{ old('deskripsi') }}</textarea>
                </div>
            </div>
        </div>

        {{-- Harga & Stok --}}
        <div class="gc" style="margin-bottom:16px">
            <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:16px;padding-bottom:10px;border-bottom:0.5px solid var(--glass-border)">
                <i class="bi bi-cash-coin" style="color:#10b981"></i> Harga & Stok
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:14px">
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" value="{{ old('harga_beli', 0) }}" min="0"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                    @error('harga_beli')<div style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual', 0) }}" min="0"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                    @error('harga_jual')<div style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Stok Awal</label>
                    <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                    @error('stok')<div style="color:#ef4444;font-size:11px;margin-top:4px">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Status</label>
                    <select name="status"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                        <option value="aktif" {{ old('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Upload Foto --}}
        <div class="gc" style="margin-bottom:20px">
            <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:16px;padding-bottom:10px;border-bottom:0.5px solid var(--glass-border)">
                <i class="bi bi-images" style="color:#f59e0b"></i> Foto Produk
            </div>
            <div id="drop-area"
                style="border:1.5px dashed var(--glass-border);border-radius:12px;padding:32px;text-align:center;cursor:pointer;transition:all .2s"
                onclick="document.getElementById('foto-input').click()"
                ondragover="event.preventDefault();this.style.borderColor='var(--accent)'"
                ondragleave="this.style.borderColor='var(--glass-border)'"
                ondrop="handleDrop(event)">
                <i class="bi bi-cloud-upload" style="font-size:28px;color:var(--text3);display:block;margin-bottom:8px"></i>
                <div style="font-size:13px;font-weight:500;color:var(--text)">Klik atau drag foto ke sini</div>
                <div style="font-size:11px;color:var(--text3);margin-top:4px">JPG, PNG, WEBP — maks 2MB per foto. Foto pertama jadi foto utama.</div>
            </div>
            <input type="file" id="foto-input" name="fotos[]" multiple accept="image/*"
                style="display:none" onchange="previewFotos(this)">
            <div id="foto-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px"></div>
        </div>

        <button type="submit"
            style="width:100%;padding:13px;border-radius:10px;background:var(--accent);color:#fff;border:none;font-size:14px;font-weight:500;cursor:pointer;transition:opacity .15s"
            onmouseover="this.style.opacity='.85'"
            onmouseout="this.style.opacity='1'">
            <i class="bi bi-check-lg"></i> Simpan Produk
        </button>
    </form>
</div>

<script>
function previewFotos(input) {
    const preview = document.getElementById('foto-preview');
    preview.innerHTML = '';
    Array.from(input.files).forEach((file, i) => {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML += `
                <div style="position:relative">
                    <img src="${e.target.result}" style="width:80px;height:80px;object-fit:cover;border-radius:10px;border:0.5px solid var(--glass-border)">
                    ${i === 0 ? '<div style="position:absolute;bottom:4px;left:50%;transform:translateX(-50%);background:var(--accent);color:#fff;font-size:9px;padding:1px 6px;border-radius:6px;white-space:nowrap">Utama</div>' : ''}
                </div>`;
        };
        reader.readAsDataURL(file);
    });
}

function handleDrop(e) {
    e.preventDefault();
    document.getElementById('drop-area').style.borderColor = 'var(--glass-border)';
    const input = document.getElementById('foto-input');
    const dt = new DataTransfer();
    Array.from(e.dataTransfer.files).forEach(f => dt.items.add(f));
    input.files = dt.files;
    previewFotos(input);
}
</script>

@endsection