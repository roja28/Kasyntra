@extends('layouts.app')
@section('title', 'Manajemen Stok')
@section('content')

<div class="gc">
    <div class="card-head">
        <div class="card-title">Manajemen Stok</div>
        <a href="{{ route('admin.stok.riwayat') }}" class="card-link">Riwayat Stok</a>
    </div>

    @if(session('success'))
        <div style="background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);border-radius:10px;padding:12px;margin-bottom:16px;color:#0f766e">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <!-- Filter -->
    <form action="{{ route('admin.stok.index') }}" method="GET" style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:16px">
        <div>
            <label for="kategori_id" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Kategori</label>
            <select class="form-select" name="kategori_id" id="kategori_id"
                   style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                   onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                   onblur="this.style.borderColor='var(--glass-border)'">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="stok_filter" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Filter Stok</label>
            <select class="form-select" name="stok_filter" id="stok_filter"
                   style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                   onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                   onblur="this.style.borderColor='var(--glass-border)'">
                <option value="">Semua Stok</option>
                <option value="rendah" {{ request('stok_filter') == 'rendah' ? 'selected' : '' }}>Stok Rendah (&le; 5)</option>
                <option value="habis" {{ request('stok_filter') == 'habis' ? 'selected' : '' }}>Stok Habis (0)</option>
            </select>
        </div>
        <div>
            <label class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">&nbsp;</label>
            <button type="submit" style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid rgba(124,58,237,0.3);background:linear-gradient(135deg,#7c3aed,#4f46e5);color:#fff;font-size:14px;font-weight:600;transition:all .2s;border:none;cursor:pointer" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(124,58,237,0.3)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                <i class="bi bi-search" style="font-size:14px;margin-right:6px"></i> Filter
            </button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);width:5%">#</th>
                    <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);width:35%">Produk</th>
                    <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);width:15%">Kategori</th>
                    <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);width:15%">SKU</th>
                    <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);width:10%">Stok</th>
                    <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);width:15%">Harga Jual</th>
                    <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);width:10%">Status</th>
                    <th style="font-size:12px;color:var(--text3);text-transform:uppercase;letter-spacing:0.05em;border-bottom:0.5px solid var(--glass-border);width:10%">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($produks as $produk)
                <tr style="transition:background .2s">
                    <td style="padding:14px 12px;font-size:14px;color:var(--text)">{{ $loop->iteration }}</td>
                    <td style="padding:14px 12px">
                        <div style="display:flex;align-items:center;gap:12px">
                            @if($produk->fotoUtama)
                                <img src="{{ asset('storage/' . $produk->fotoUtama->path) }}" 
                                     alt="{{ $produk->nama }}" style="width:40px;height:40px;border-radius:8px;object-fit:cover;border:0.5px solid var(--glass-border)">
                            @else
                                <div style="width:40px;height:40px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.05);display:flex;align-items:center;justify-content:center;color:var(--text3)">
                                    <i class="bi bi-image" style="font-size:16px"></i>
                                </div>
                            @endif
                            <div>
                                <div style="font-size:14px;font-weight:600;color:var(--text)">{{ $produk->nama }}</div>
                                <small style="font-size:12px;color:var(--text3)">{{ $produk->deskripsi }}</small>
                            </div>
                        </div>
                    </td>
                    <td style="padding:14px 12px;font-size:14px;color:var(--text)">{{ $produk->kategori->nama }}</td>
                    <td style="padding:14px 12px;text-align:center;font-size:13px;color:var(--text)">
                        <span style="font-size:11px;color:#6b7280;background:rgba(107,114,128,0.1);border:0.5px solid rgba(107,114,128,0.2);padding:4px 8px;border-radius:12px">{{ $produk->sku }}</span>
                    </td>
                    <td style="padding:14px 12px;text-align:center">
                        @if($produk->stok <= 0)
                            <span style="font-size:11px;color:#ef4444;background:rgba(239,68,68,0.1);border:0.5px solid rgba(239,68,68,0.2);padding:2px 8px;border-radius:20px">Habis</span>
                        @elseif($produk->stok <= 5)
                            <span style="font-size:11px;color:#f59e0b;background:rgba(245,158,11,0.1);border:0.5px solid rgba(245,158,11,0.2);padding:2px 8px;border-radius:20px">{{ $produk->stok }}</span>
                        @else
                            <span style="font-size:11px;color:#10b981;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);padding:2px 8px;border-radius:20px">{{ $produk->stok }}</span>
                        @endif
                    </td>
                    <td style="padding:14px 12px;text-align:right;font-size:14px;color:#10b981;font-weight:600">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</td>
                    <td style="padding:14px 12px;text-align:center">
                        @if($produk->status == 'aktif')
                            <span style="font-size:11px;color:#10b981;background:rgba(16,185,129,0.1);border:0.5px solid rgba(16,185,129,0.2);padding:4px 8px;border-radius:12px">Aktif</span>
                        @else
                            <span style="font-size:11px;color:#6b7280;background:rgba(107,114,128,0.1);border:0.5px solid rgba(107,114,128,0.2);padding:4px 8px;border-radius:12px">Nonaktif</span>
                        @endif
                    </td>
                    <td style="padding:14px 12px;text-align:center">
                        <button type="button" onclick="openModal('modalStok{{ $produk->id }}')" style="padding:8px 16px;border-radius:10px;border:0.5px solid rgba(124,58,237,0.3);background:linear-gradient(135deg,#7c3aed,#4f46e5);color:#fff;font-size:13px;font-weight:600;transition:all .2s;cursor:pointer;display:inline-flex;align-items:center;gap:8px;min-width:140px;box-shadow:0 2px 8px rgba(124,58,237,0.2)" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 12px rgba(124,58,237,0.3)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='0 2px 8px rgba(124,58,237,0.2)'">
                            <i class="bi bi-pencil" style="font-size:12px"></i> Update Stok
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="display:flex;justify-content:flex-end;margin-top:16px">
        <div style="display:flex;gap:6px;align-items:center">
            @if($produks->onFirstPage())
                <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text3);font-size:12px">‹</span>
            @else
                <a href="{{ $produks->previousPageUrl() }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">‹</a>
            @endif
            
            @for($i = 1; $i <= $produks->lastPage(); $i++)
                @if($i == $produks->currentPage())
                    <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.15);display:flex;align-items:center;justify-content:center;color:#7c3aed;font-size:12px;font-weight:600">{{ $i }}</span>
                @else
                    <a href="{{ $produks->url($i) }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">{{ $i }}</a>
                @endif
            @endfor
            
            @if($produks->hasMorePages())
                <a href="{{ $produks->nextPageUrl() }}" style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text2);text-decoration:none;font-size:12px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">›</a>
            @else
                <span style="width:28px;height:28px;border-radius:6px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;color:var(--text3);font-size:12px">›</span>
            @endif
        </div>
    </div>
</div>

<!-- Modal Update Stok -->
@foreach($produks as $produk)
<div id="modalStok{{ $produk->id }}" class="modal" style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.5);z-index:1000;align-items:center;justify-content:center">
    <div class="modal-dialog" style="max-width:500px;width:90%">
        <div class="modal-content" style="background:var(--glass);border:0.5px solid var(--glass-border);border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,0.3)">
            <div class="modal-header" style="padding:16px;border-bottom:0.5px solid var(--glass-border)">
                <h5 style="margin:0;font-size:16px;font-weight:600;color:var(--text)">Update Stok - {{ $produk->nama }}</h5>
                <button type="button" onclick="closeModal('modalStok{{ $produk->id }}')" style="background:none;border:none;color:var(--text3);font-size:20px;cursor:pointer">&times;</button>
            </div>
            <form action="{{ route('admin.stok.update', $produk) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body" style="padding:16px">
                    <div style="margin-bottom:12px">
                        <label class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.05em">Stok Saat Ini</label>
                        <input type="text" class="form-control" value="{{ $produk->stok }}" readonly
                               style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:rgba(124,58,237,0.05);color:var(--text);font-size:14px;transition:border .2s">
                    </div>
                    <div style="margin-bottom:12px">
                        <label class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.05em">Stok Baru</label>
                        <input type="number" class="form-control @error('stok') is-invalid @enderror" 
                               name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required
                               style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                               onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                               onblur="this.style.borderColor='var(--glass-border)'">
                        @error('stok')
                            <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                        @enderror
                    </div>
                    <div style="margin-bottom:0">
                        <label class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:6px;text-transform:uppercase;letter-spacing:0.05em">Keterangan</label>
                        <textarea class="form-control" name="keterangan" rows="3" placeholder="Catatan perubahan stok..."
                                  style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s;resize:vertical"
                                  onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                                  onblur="this.style.borderColor='var(--glass-border)'">{{ old('keterangan') }}</textarea>
                    </div>
                </div>
                <div class="modal-footer" style="padding:16px;border-top:0.5px solid var(--glass-border);display:flex;justify-content:flex-end;gap:8px">
                    <button type="button" onclick="closeModal('modalStok{{ $produk->id }}')" style="padding:8px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);font-size:14px;transition:all .2s;cursor:pointer" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">Batal</button>
                    <button type="submit" style="padding:8px 12px;border-radius:8px;border:0.5px solid rgba(124,58,237,0.3);background:linear-gradient(135deg,#7c3aed,#4f46e5);color:#fff;font-size:14px;font-weight:600;transition:all .2s;border:none;cursor:pointer" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(124,58,237,0.3)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">Update Stok</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<script>
function openModal(modalId) {
    document.getElementById(modalId).style.display = 'flex';
}

function closeModal(modalId) {
    document.getElementById(modalId).style.display = 'none';
}

// Close modal when clicking outside
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            this.style.display = 'none';
        }
    });
});
</script>
@endsection
