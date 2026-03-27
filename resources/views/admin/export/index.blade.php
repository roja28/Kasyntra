@extends('layouts.app')
@section('title', 'Export Data')
@section('content')

<div class="gc">
    <div class="card-head">
        <div class="card-title">Export Data</div>
        <a href="{{ route('admin.laporan.index') }}" class="card-link">Kembali ke Laporan</a>
    </div>

    <!-- Pilihan Export -->
    <div class="sg">
        <div class="gc">
            <div class="card-head">
                <div class="card-title">Laporan Penjualan</div>
            </div>
            <div style="padding:16px">
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-bottom:16px">
                    <div>
                        <label for="tanggal_awal" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" id="tanggal_awal"
                               style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                               onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                               onblur="this.style.borderColor='var(--glass-border)'">
                    </div>
                    <div>
                        <label for="tanggal_akhir" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" id="tanggal_akhir"
                               style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                               onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                               onblur="this.style.borderColor='var(--glass-border)'">
                    </div>
                </div>
                <div style="display:flex;gap:12px;align-items:center">
                    <button type="button" onclick="exportPenjualanExcel()"
                            style="padding:10px 18px;border-radius:10px;border:0.5px solid rgba(124,58,237,0.3);background:linear-gradient(135deg,#7c3aed,#4f46e5);color:#fff;font-size:13px;font-weight:600;transition:all .2s;border:none;cursor:pointer"
                            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(124,58,237,0.3)'"
                            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <i class="bi bi-file-earmark-excel" style="font-size:14px;margin-right:6px"></i> Export Excel
                    </button>
                    <button type="button" onclick="exportPenjualanPdf()"
                            style="padding:10px 18px;border-radius:10px;border:0.5px solid rgba(16,185,129,0.3);background:linear-gradient(135deg,#10b981,#059669);color:#fff;font-size:13px;font-weight:600;transition:all .2s;border:none;cursor:pointer"
                            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(16,185,129,0.3)'"
                            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <i class="bi bi-file-earmark-pdf" style="font-size:14px;margin-right:6px"></i> Export PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="gc">
            <div class="card-head">
                <div class="card-title">Produk Terlaris</div>
            </div>
            <div style="padding:16px">
                <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-bottom:16px">
                    <div>
                        <label for="tanggal_awal2" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Tanggal Awal</label>
                        <input type="date" name="tanggal_awal" id="tanggal_awal2"
                               style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                               onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                               onblur="this.style.borderColor='var(--glass-border)'">
                    </div>
                    <div>
                        <label for="tanggal_akhir2" class="form-label" style="display:block;font-size:12px;color:var(--text3);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.05em">Tanggal Akhir</label>
                        <input type="date" name="tanggal_akhir" id="tanggal_akhir2"
                               style="width:100%;padding:10px 12px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text);font-size:14px;transition:border .2s"
                               onfocus="this.style.borderColor='rgba(124,58,237,0.5)'"
                               onblur="this.style.borderColor='var(--glass-border)'">
                    </div>
                </div>
                <div style="display:flex;gap:12px;align-items:center">
                    <button type="button" onclick="exportProdukTerlarisExcel()"
                            style="padding:10px 18px;border-radius:10px;border:0.5px solid rgba(245,158,11,0.3);background:linear-gradient(135deg,#f59e0b,#d97706);color:#fff;font-size:13px;font-weight:600;transition:all .2s;border:none;cursor:pointer"
                            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(245,158,11,0.3)'"
                            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <i class="bi bi-file-earmark-excel" style="font-size:14px;margin-right:6px"></i> Export Excel
                    </button>
                    <button type="button" onclick="exportProdukTerlarisPdf()"
                            style="padding:10px 18px;border-radius:10px;border:0.5px solid rgba(59,130,246,0.3);background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-size:13px;font-weight:600;transition:all .2s;border:none;cursor:pointer"
                            onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(59,130,246,0.3)'"
                            onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <i class="bi bi-file-earmark-pdf" style="font-size:14px;margin-right:6px"></i> Export PDF
                    </button>
                </div>
            </div>
        </div>

        <div class="gc">
            <div class="card-head">
                <div class="card-title">Stok Produk</div>
            </div>
            <div style="padding:16px">
                <div style="display:flex;gap:12px;align-items:center">
                    <a href="{{ route('admin.export.stok.excel') }}"
                       style="padding:10px 18px;border-radius:10px;border:0.5px solid rgba(16,185,129,0.3);background:linear-gradient(135deg,#10b981,#059669);color:#fff;font-size:13px;font-weight:600;transition:all .2s;text-decoration:none"
                       onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(16,185,129,0.3)'"
                       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <i class="bi bi-file-earmark-excel" style="font-size:14px;margin-right:6px"></i> Export Excel
                    </a>
                    <a href="{{ route('admin.export.stok.pdf') }}"
                       style="padding:10px 18px;border-radius:10px;border:0.5px solid rgba(59,130,246,0.3);background:linear-gradient(135deg,#3b82f6,#2563eb);color:#fff;font-size:13px;font-weight:600;transition:all .2s;text-decoration:none"
                       onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 8px 24px rgba(59,130,246,0.3)'"
                       onmouseout="this.style.transform='translateY(0)';this.style.boxShadow='none'">
                        <i class="bi bi-file-earmark-pdf" style="font-size:14px;margin-right:6px"></i> Export PDF
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function exportPenjualanExcel() {
    const tanggalAwal = document.getElementById('tanggal_awal').value;
    const tanggalAkhir = document.getElementById('tanggal_akhir').value;
    const params = new URLSearchParams();
    if (tanggalAwal) params.append('tanggal_awal', tanggalAwal);
    if (tanggalAkhir) params.append('tanggal_akhir', tanggalAkhir);
    const url = '{{ route('admin.export.penjualan.excel') }}?' + params.toString();
    window.open(url, '_blank');
}

function exportProdukTerlarisExcel() {
    const tanggalAwal = document.getElementById('tanggal_awal2').value;
    const tanggalAkhir = document.getElementById('tanggal_akhir2').value;
    const params = new URLSearchParams();
    if (tanggalAwal) params.append('tanggal_awal', tanggalAwal);
    if (tanggalAkhir) params.append('tanggal_akhir', tanggalAkhir);
    const url = '{{ route('admin.export.produk-terlaris.excel') }}?' + params.toString();
    window.open(url, '_blank');
}

function exportPenjualanPdf() {
    const tanggalAwal = document.getElementById('tanggal_awal').value;
    const tanggalAkhir = document.getElementById('tanggal_akhir').value;
    const params = new URLSearchParams();
    if (tanggalAwal) params.append('tanggal_awal', tanggalAwal);
    if (tanggalAkhir) params.append('tanggal_akhir', tanggalAkhir);
    const url = '{{ route('admin.export.penjualan.pdf.get') }}?' + params.toString();
    window.open(url, '_blank');
}

function exportProdukTerlarisPdf() {
    const tanggalAwal = document.getElementById('tanggal_awal2').value;
    const tanggalAkhir = document.getElementById('tanggal_akhir2').value;
    const params = new URLSearchParams();
    if (tanggalAwal) params.append('tanggal_awal', tanggalAwal);
    if (tanggalAkhir) params.append('tanggal_akhir', tanggalAkhir);
    const url = '{{ route('admin.export.produk-terlaris.pdf.get') }}?' + params.toString();
    window.open(url, '_blank');
}
</script>
@endsection
