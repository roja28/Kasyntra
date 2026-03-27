@extends('layouts.app')
@section('title', 'Edit Produk')
@section('content')

<div style="max-width:720px">
    <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px">
        <a href="{{ route('admin.produk.index') }}"
            style="width:36px;height:36px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none">
            <i class="bi bi-arrow-left"></i>
        </a>
        <div>
            <div style="font-size:17px;font-weight:600;color:var(--text)">Edit Produk</div>
            <div style="font-size:12px;color:var(--text3)">Mengubah: {{ $produk->nama }}</div>
        </div>
    </div>

    <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="gc" style="margin-bottom:16px">
            <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:16px;padding-bottom:10px;border-bottom:0.5px solid var(--glass-border)">
                <i class="bi bi-info-circle" style="color:var(--accent)"></i> Informasi Dasar
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px">
                <div style="grid-column:1/-1">
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Nama Produk</label>
                    <input type="text" name="nama" value="{{ old('nama', $produk->nama) }}"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $produk->sku) }}"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none;font-family:monospace"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Kategori</label>
                    <select name="kategori_id"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none">
                        @foreach($kategoris as $kat)
                            <option value="{{ $kat->id }}" {{ $produk->kategori_id == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div style="grid-column:1/-1">
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Deskripsi</label>
                    <textarea name="deskripsi" rows="3"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none;resize:vertical"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>
            </div>
        </div>

        <div class="gc" style="margin-bottom:16px">
            <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:16px;padding-bottom:10px;border-bottom:0.5px solid var(--glass-border)">
                <i class="bi bi-cash-coin" style="color:#10b981"></i> Harga & Stok
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr 1fr;gap:14px">
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" value="{{ old('harga_beli', $produk->harga_beli) }}" min="0"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" value="{{ old('harga_jual', $produk->harga_jual) }}" min="0"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $produk->stok) }}" min="0"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none"
                        onfocus="this.style.borderColor='var(--accent)'"
                        onblur="this.style.borderColor='var(--glass-border)'">
                </div>
                <div>
                    <label style="display:block;font-size:13px;font-weight:500;color:var(--text);margin-bottom:6px">Status</label>
                    <select name="status"
                        style="width:100%;padding:10px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:13px;outline:none">
                        <option value="aktif" {{ $produk->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ $produk->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Foto yang sudah ada --}}
        @if($produk->fotos->count() > 0)
        <div class="gc" style="margin-bottom:16px">
            <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:16px;padding-bottom:10px;border-bottom:0.5px solid var(--glass-border)">
                <i class="bi bi-images" style="color:#f59e0b"></i> Foto Saat Ini
            </div>
            <div style="display:flex;flex-wrap:wrap;gap:10px">
                @foreach($produk->fotos as $foto)
                <div style="position:relative">
                    <img src="{{ Storage::url($foto->path) }}"
                        style="width:80px;height:80px;object-fit:cover;border-radius:10px;border:0.5px solid var(--glass-border)">
                    @if($foto->is_utama)
                    <div style="position:absolute;bottom:4px;left:50%;transform:translateX(-50%);background:var(--accent);color:#fff;font-size:9px;padding:1px 6px;border-radius:6px;white-space:nowrap">Utama</div>
                    @endif
                    <button type="button"
                        onclick="hapusFoto('{{ route('admin.produk.hapusFoto', [$produk, $foto]) }}', '{{ csrf_token() }}')"
                        style="position:absolute;top:-6px;right:-6px;width:20px;height:20px;border-radius:50%;background:#ef4444;color:#fff;border:none;cursor:pointer;font-size:10px;display:flex;align-items:center;justify-content:center">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Upload Foto Baru --}}
        <div class="gc" style="margin-bottom:20px">
            <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:16px;padding-bottom:10px;border-bottom:0.5px solid var(--glass-border)">
                <i class="bi bi-cloud-upload" style="color:#f59e0b"></i> Tambah Foto Baru
            </div>
            <div style="border:1.5px dashed var(--glass-border);border-radius:12px;padding:24px;text-align:center;cursor:pointer"
                onclick="document.getElementById('foto-input').click()">
                <i class="bi bi-plus-circle" style="font-size:24px;color:var(--text3);display:block;margin-bottom:6px"></i>
                <div style="font-size:13px;color:var(--text2)">Klik untuk tambah foto</div>
            </div>
            <input type="file" id="foto-input" name="fotos[]" multiple accept="image/*"
                style="display:none" onchange="previewFotos(this)">
            <div id="foto-preview" style="display:flex;flex-wrap:wrap;gap:10px;margin-top:12px"></div>
        </div>

        <button type="submit"
            style="width:100%;padding:13px;border-radius:10px;background:#f59e0b;color:#fff;border:none;font-size:14px;font-weight:500;cursor:pointer;transition:opacity .15s"
            onmouseover="this.style.opacity='.85'"
            onmouseout="this.style.opacity='1'">
            <i class="bi bi-check-lg"></i> Update Produk
        </button>
    </form>
</div>

<script>
function hapusFoto(url, token) {
    if (!confirm('Hapus foto ini?')) return;
    fetch(url, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: '_method=DELETE&_token=' + token
    }).then(() => location.reload());
}

function previewFotos(input) {
    const preview = document.getElementById('foto-preview');
    preview.innerHTML = '';
    Array.from(input.files).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            preview.innerHTML += `<img src="${e.target.result}"
                style="width:80px;height:80px;object-fit:cover;border-radius:10px;border:0.5px solid var(--glass-border)">`;
        };
        reader.readAsDataURL(file);
    });
}
</script>

@endsection