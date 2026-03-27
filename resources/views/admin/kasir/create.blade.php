@extends('layouts.app')
@section('title', 'Tambah Kasir Baru')
@section('content')

<div class="gc">
    <div class="card-head">
        <div class="card-title">Tambah Kasir Baru</div>
        <a href="{{ route('admin.kasir.index') }}" class="card-link">Kembali</a>
    </div>

    <form action="{{ route('admin.kasir.store') }}" method="POST" style="display:grid;gap:16px">
        @csrf

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div>
                <label for="name" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Nama Lengkap</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name') }}" required
                       style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                       onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                       onblur="this.style.borderColor='var(--glass-border)'">
                @error('name')
                    <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="email" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" required
                       style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                       onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                       onblur="this.style.borderColor='var(--glass-border)'">
                @error('email')
                    <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
            <div>
                <label for="password" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       id="password" name="password" required
                       style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                       onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                       onblur="this.style.borderColor='var(--glass-border)'">
                @error('password')
                    <div style="color:#ef4444;font-size:12px;margin-top:4px">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Konfirmasi Password</label>
                <input type="password" class="form-control" id="password_confirmation" 
                       name="password_confirmation" required
                       style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                       onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                       onblur="this.style.borderColor='var(--glass-border)'">
            </div>
        </div>

        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
            <a href="{{ route('admin.kasir.index') }}" style="display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);text-decoration:none;font-size:14px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">
                <i class="bi bi-arrow-left" style="font-size:14px"></i> Kembali
            </a>
            <button type="submit" style="display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;border:0.5px solid rgba(124,58,237,0.3);background:linear-gradient(135deg,#7c3aed,#4f46e5);color:#fff;font-size:14px;font-weight:600;transition:all .2s;border:none;cursor:pointer" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(124,58,237,0.3)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                <i class="bi bi-plus-lg" style="font-size:14px"></i> Simpan Kasir
            </button>
        </div>
    </form>
</div>
@endsection
