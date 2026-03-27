@extends('layouts.app')
@section('title', 'Reset Password Kasir')
@section('content')

<div class="gc">
    <div class="card-head">
        <div class="card-title">Reset Password Kasir</div>
        <a href="{{ route('admin.kasir.index') }}" class="card-link">Kembali</a>
    </div>

    <div style="background:rgba(245,158,11,0.1);border:0.5px solid rgba(245,158,11,0.2);border-radius:10px;padding:12px;margin-bottom:16px;color:#92400e">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>Peringatan:</strong> Password kasir akan direset. Pastikan kasir mengetahui password baru ini.
    </div>

    <form action="{{ route('admin.kasir.update-password', $kasir) }}" method="POST" style="display:grid;gap:16px">
        @csrf
        @method('PUT')

        <div>
            <label for="password" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Password Baru</label>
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

        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:8px">
            <a href="{{ route('admin.kasir.index') }}" style="display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);text-decoration:none;font-size:14px;transition:all .2s" onmouseover="this.style.background='var(--glass-hover)';this.color='var(--text)'" onmouseout="this.style.background='var(--glass)';this.color='var(--text2)'">
                <i class="bi bi-arrow-left" style="font-size:14px"></i> Kembali
            </a>
            <button type="submit" style="display:flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;border:0.5px solid rgba(245,158,11,0.3);background:linear-gradient(135deg,#f59e0b,#f97316);color:#fff;font-size:14px;font-weight:600;transition:all .2s;border:none;cursor:pointer" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(245,158,11,0.3)'" onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                <i class="bi bi-key" style="font-size:14px"></i> Reset Password
            </button>
        </div>
    </form>
</div>
@endsection
