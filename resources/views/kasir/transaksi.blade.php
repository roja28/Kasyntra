@extends('layouts.kasir')

@section('title', 'Transaksi Baru — Kasyntra')

@section('content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
<div class="r2">
    <!-- Kolom Kiri: Pencarian & Produk -->
    <div class="gc" style="display:flex;flex-direction:column;gap:16px">
        <!-- Pencarian Produk -->
        <div class="gc" style="flex:0 0 auto">
            <div class="card-head">
                <div class="card-title">Pencarian Produk</div>
            </div>
            <div style="display:grid;grid-template-columns:3fr 1fr;gap:16px;margin-bottom:16px">
                <div style="position:relative">
                    <input type="text" id="search-input" class="form-control" placeholder="Cari produk berdasarkan nama, SKU, atau barcode..." style="height:42px;font-size:14px;border-color:var(--glass-border)">
                    <button class="btn btn-outline-secondary" style="position:absolute;right:8px;top:50%;transform:translateY(-50%);border:none;background:none" id="btn-clear-search">
                        <i class="bi bi-x"></i>
                    </button>
                </div>
                <select id="category-filter" class="form-select" style="border-color:var(--glass-border);height:42px;font-size:14px">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $kategori)
                        <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div id="search-results" style="max-height:200px;overflow-y:auto;border:0.5px solid var(--glass-border);border-radius:12px;display:none"></div>
        </div>

        <!-- Daftar Produk -->
        <div class="gc" style="flex:1;min-height:0">
            <div class="card-head">
                <div class="card-title">Daftar Produk</div>
                <div style="display:flex;gap:8px;align-items:center">
                    <span id="product-count" style="font-size:12px;color:var(--text3)">Memuat...</span>
                    <div style="display:flex;gap:4px">
                        <button class="btn btn-sm btn-outline-primary" id="btn-sort-terbaru" onclick="sortProducts('terbaru')" style="padding:4px 8px;border-radius:8px">Terbaru</button>
                        <button class="btn btn-sm btn-outline-primary" id="btn-sort-termurah" onclick="sortProducts('termurah')" style="padding:4px 8px;border-radius:8px">Termurah</button>
                        <button class="btn btn-sm btn-outline-primary" id="btn-sort-termahal" onclick="sortProducts('termahal')" style="padding:4px 8px;border-radius:8px">Termahal</button>
                        <button class="btn btn-sm btn-outline-secondary" onclick="resetSort()" style="padding:4px 8px;border-radius:8px">Reset</button>
                    </div>
                </div>
            </div>
            <div id="product-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:12px;overflow-y:auto;max-height:65vh">
                <!-- Produk akan dimuat di sini -->
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Keranjang & Pembayaran -->
    <div class="gc" style="display:flex;flex-direction:column;gap:16px">
        <!-- Ringkasan Keranjang -->
        <div class="gc" style="flex:0 0 auto">
            <div class="card-head">
                <div class="card-title">Ringkasan Keranjang</div>
                <div style="font-size:12px;color:var(--text3)">Total: <span id="total-items">0</span> produk</div>
            </div>
            <div style="background:rgba(8,145,178,0.08);border:1px solid rgba(8,145,178,0.2);border-radius:12px;padding:12px;margin-bottom:12px">
                <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                    <span style="color:var(--text2)">Subtotal</span>
                    <span id="subtotal-display">Rp 0</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                    <span style="color:var(--text2)">Diskon</span>
                    <div style="display:flex;gap:8px;align-items:center">
                        <input type="number" id="diskon-input" class="form-control" style="width:140px;border-color:var(--glass-border)" placeholder="Diskon">
                        <select id="diskon-type" class="form-select" style="width:120px;border-color:var(--glass-border)">
                            <option value="nominal">Nominal</option>
                            <option value="persen">%</option>
                        </select>
                        <button id="btn-apply-diskon" class="btn btn-sm btn-outline-primary" style="padding:6px 12px;border-radius:8px;border-color:var(--glass-border)" onclick="applyDiskon()">
                            <i class="bi bi-check2"></i> Apply
                        </button>
                    </div>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:6px;border-top:0.5px solid var(--glass-border);padding-top:6px">
                    <span style="color:var(--text2)">Total Bayar</span>
                    <span id="total-display" style="font-weight:700;color:var(--accent)">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Daftar Item Keranjang -->
        <div class="gc" style="flex:1;min-height:0">
            <div class="card-head">
                <div class="card-title">Item dalam Keranjang</div>
                <div style="display:flex;gap:8px">
                    <button id="btn-batal" class="qb" style="padding:8px 12px;border-radius:8px">
                        <i class="bi bi-x-circle" style="color:#ef4444"></i>
                        <span style="color:var(--text)">Batal</span>
                    </button>
                    <a href="{{ route('kasir.transaksi.riwayat') }}" class="qb" style="padding:8px 12px;border-radius:8px">
                        <i class="bi bi-clock-history" style="color:var(--accent2)"></i>
                        <span style="color:var(--text)">Riwayat</span>
                    </a>
                </div>
            </div>
            <div id="cart-items" style="overflow-y:auto;max-height:250px;border:0.5px solid var(--glass-border);border-radius:12px;padding:8px">
                <!-- Item keranjang akan dimuat di sini -->
            </div>
        </div>

        <!-- Form Pembayaran -->
        <div class="gc" style="flex:0 0 auto">
            <div class="card-head">
                <div class="card-title">Form Pembayaran</div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div style="display:flex;flex-direction:column;gap:8px">
                    <label class="form-label" style="font-weight:600;color:var(--text)">Metode Pembayaran</label>
                    <select id="metode-pembayaran" class="form-select" style="border-color:var(--glass-border);height:42px;font-size:14px;border-radius:12px">
                        <option value="tunai">Tunai</option>
                        <option value="debit">Debit</option>
                        <option value="kredit">Kredit</option>
                        <option value="qris">QRIS</option>
                        <option value="ewallet">E-Wallet</option>
                    </select>
                </div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <label class="form-label" style="font-weight:600;color:var(--text)">Uang Diterima</label>
                    <input type="number" id="uang-diterima" class="form-control" placeholder="Masukkan jumlah uang" style="border-color:var(--glass-border);height:42px;font-size:14px;border-radius:12px">
                </div>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div style="display:flex;flex-direction:column;gap:8px">
                    <label class="form-label" style="font-weight:600;color:var(--text)">Nama Pelanggan</label>
                    <input type="text" id="nama-pelanggan" class="form-control" placeholder="Opsional" style="border-color:var(--glass-border);height:42px;font-size:14px;border-radius:12px">
                </div>
                <div style="display:flex;flex-direction:column;gap:8px">
                    <label class="form-label" style="font-weight:600;color:var(--text)">Kembalian</label>
                    <input type="text" id="kembalian-display" class="form-control" readonly style="border-color:var(--glass-border);height:42px;font-size:14px;background:#f8fafc;border-radius:12px">
                </div>
            </div>

            <div style="margin-bottom:16px">
                <label class="form-label" style="font-weight:600;color:var(--text)">Catatan Transaksi</label>
                <textarea id="catatan-transaksi" class="form-control" rows="4" placeholder="Catatan tambahan..." style="border-color:var(--glass-border);font-size:14px;border-radius:12px;min-height:120px;max-height:160px;resize:vertical"></textarea>
            </div>

            <div style="display:flex;gap:12px;justify-content:flex-end">
                <button id="btn-simpan-draft" class="qb" style="padding:12px 24px;border-radius:12px;background:rgba(167,139,250,0.15);color:var(--accent2);border:0.5px solid rgba(167,139,250,0.3);font-weight:600;justify-content:center;gap:8px;font-size:14px">
                    <i class="bi bi-save"></i>
                    <span>Simpan Draft</span>
                </button>
                <button id="btn-bayar" class="qb" style="padding:12px 24px;border-radius:12px;background:var(--accent);color:#fff;border:none;font-weight:600;justify-content:center;gap:8px;font-size:14px" disabled>
                    <i class="bi bi-cash-stack"></i>
                    <span>Bayar</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Pembayaran -->
<div id="pembayaran-overlay" onclick="hidePembayaranModal()"
    style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);backdrop-filter:blur(4px);z-index:999;align-items:center;justify-content:center">
    <div onclick="event.stopPropagation()"
        style="background:var(--bg1);border:0.5px solid var(--glass-border);border-radius:20px;padding:32px;width:90%;max-width:700px;max-height:80vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,0.2)">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px">
            <div style="font-size:17px;font-weight:600;color:var(--text)">Konfirmasi Pembayaran</div>
            <button onclick="hidePembayaranModal()" style="width:32px;height:32px;border-radius:8px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);cursor:pointer;display:flex;align-items:center;justify-content:center">
                <i class="bi bi-x-lg" style="font-size:14px"></i>
            </button>
        </div>
        <div id="pembayaran-content">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:12px">Ringkasan Transaksi</div>
                    <div style="border:0.5px solid var(--glass-border);border-radius:10px;padding:12px">
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                            <span style="font-size:12px;color:var(--text2)">Subtotal</span>
                            <span id="modal-subtotal" style="font-size:12px;font-weight:500">Rp 0</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                            <span style="font-size:12px;color:var(--text2)">Diskon</span>
                            <span id="modal-diskon" style="font-size:12px;font-weight:500">Rp 0</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px;padding-top:8px;border-top:0.5px solid var(--glass-border)">
                            <span style="font-size:13px;font-weight:600;color:var(--text)">Total</span>
                            <span id="modal-total" style="font-size:13px;font-weight:700;color:var(--accent)">Rp 0</span>
                        </div>
                        <div style="display:flex;justify-content:space-between;margin-bottom:8px">
                            <span style="font-size:12px;color:var(--text2)">Uang Diterima</span>
                            <span id="modal-uang" style="font-size:12px;font-weight:500">Rp 0</span>
                        </div>
                        <div style="display:flex;justify-content:space-between">
                            <span style="font-size:13px;font-weight:600;color:#10b981">Kembalian</span>
                            <span id="modal-kembalian" style="font-size:13px;font-weight:700;color:#10b981">Rp 0</span>
                        </div>
                    </div>
                </div>
                <div>
                    <div style="font-size:13px;font-weight:600;color:var(--text);margin-bottom:12px">Detail Produk</div>
                    <div id="modal-items" style="border:0.5px solid var(--glass-border);border-radius:10px;padding:12px;max-height:200px;overflow-y:auto"></div>
                </div>
            </div>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                <div>
                    <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Metode Pembayaran</div>
                    <div id="modal-metode" style="font-size:14px;font-weight:600;color:var(--text)">Tunai</div>
                </div>
                <div>
                    <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Nama Pelanggan</div>
                    <div id="modal-pelanggan" style="font-size:14px;color:var(--text)">-</div>
                </div>
            </div>
            <div style="margin-bottom:16px">
                <div style="font-size:12px;color:var(--text3);margin-bottom:4px">Catatan</div>
                <div id="modal-catatan" style="font-size:14px;color:var(--text)">-</div>
            </div>
            <div style="display:flex;gap:12px;justify-content:flex-end">
                <button onclick="hidePembayaranModal()" style="padding:10px 20px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);cursor:pointer;font-size:14px">
                    Batal
                </button>
                <button onclick="konfirmasiBayar()" style="padding:10px 20px;border-radius:10px;border:none;background:var(--accent);color:#fff;cursor:pointer;font-size:14px;font-weight:600">
                    Konfirmasi & Cetak Struk
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    const cart = [];
    let diskon = 0;
    let diskonType = 'nominal';
    let allProducts = [];
    let filteredProducts = [];
    let originalProducts = [];
    let currentSort = null;

    // Format Rupiah
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(angka);
    }

    // Hitung Total
    function hitungTotal() {
        const subtotal = cart.reduce((sum, item) => sum + (item.harga_satuan * item.qty), 0);
        let totalDiskon = 0;
        
        if (diskon > 0) {
            if (diskonType === 'persen') {
                totalDiskon = subtotal * (diskon / 100);
            } else {
                totalDiskon = diskon;
            }
        }
        
        const totalBayar = subtotal - totalDiskon;
        const uangDiterima = parseInt(document.getElementById('uang-diterima').value) || 0;
        const kembalian = Math.max(0, uangDiterima - totalBayar);

        const subtotalDisplay = document.getElementById('subtotal-display');
        const diskonDisplay = document.getElementById('diskon-display');
        const totalDisplay = document.getElementById('total-display');
        const kembalianDisplay = document.getElementById('kembalian-display');
        const totalItemsDisplay = document.getElementById('total-items');

        if (subtotalDisplay) subtotalDisplay.textContent = formatRupiah(subtotal);
        if (diskonDisplay) diskonDisplay.textContent = formatRupiah(totalDiskon);
        if (totalDisplay) totalDisplay.textContent = formatRupiah(totalBayar);
        if (kembalianDisplay) kembalianDisplay.value = formatRupiah(kembalian);
        if (totalItemsDisplay) totalItemsDisplay.textContent = cart.length;

        // Enable/disable tombol bayar
        const btnBayar = document.getElementById('btn-bayar');
        if (btnBayar) {
            btnBayar.disabled = cart.length === 0 || totalBayar <= 0;
        }
    }

    // Apply Diskon (hanya saat klik tombol)
    function applyDiskon() {
        diskon = parseFloat(document.getElementById('diskon-input').value) || 0;
        diskonType = document.getElementById('diskon-type').value;
        hitungTotal();
    }

    // Tampilkan Produk di Keranjang
    function renderCart() {
        const container = document.getElementById('cart-items');
        container.innerHTML = '';
        
        if (cart.length === 0) {
            container.innerHTML = `
                <div style="text-align:center;padding:40px;color:var(--text3)">
                    <i class="bi bi-cart-x" style="font-size:48px;opacity:0.3"></i>
                    <div style="margin-top:8px;font-size:14px">Keranjang kosong</div>
                    <div style="margin-top:4px;font-size:12px">Cari produk di kolom pencarian</div>
                </div>
            `;
            return;
        }

        cart.forEach((item, index) => {
            const div = document.createElement('div');
            div.className = 'ti';
            div.style.borderBottom = '0.5px solid var(--glass-border)';
            div.style.marginBottom = '8px';
            div.style.paddingBottom = '8px';
            
            if (cart.length > 1 && index === cart.length - 1) {
                div.style.borderBottom = 'none';
                div.style.marginBottom = '0';
                div.style.paddingBottom = '0';
            }

            div.innerHTML = `
                <div class="tic" style="background:rgba(8,145,178,0.15);color:var(--accent)">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div style="flex:1">
                    <div class="tn">${item.nama}</div>
                    <div class="tt">${item.sku} • Rp ${item.harga_satuan.toLocaleString()}</div>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <button class="btn btn-sm btn-outline-danger" style="padding:4px 8px;border-radius:8px" onclick="kurangiQty(${index})">
                        <i class="bi bi-dash"></i>
                    </button>
                    <input type="number" class="form-control" style="width:80px;text-align:center;border-color:var(--glass-border)" value="${item.qty}" min="1" onchange="updateQty(${index}, this.value)">
                    <button class="btn btn-sm btn-outline-primary" style="padding:4px 8px;border-radius:8px" onclick="tambahQty(${index})">
                        <i class="bi bi-plus"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" style="padding:4px 8px;border-radius:8px" onclick="hapusItem(${index})">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            `;
            container.appendChild(div);
        });
    }

    // Tampilkan Produk di Grid
    function renderProductGrid() {
        const container = document.getElementById('product-grid');
        container.innerHTML = '';
        
        if (filteredProducts.length === 0) {
            container.innerHTML = `
                <div style="text-align:center;padding:40px;color:var(--text3);grid-column:1/-1">
                    <i class="bi bi-search" style="font-size:48px;opacity:0.3"></i>
                    <div style="margin-top:8px;font-size:14px">Produk tidak ditemukan</div>
                    <div style="margin-top:4px;font-size:12px">Coba cari dengan kata kunci lain</div>
                </div>
            `;
            return;
        }

        filteredProducts.forEach(produk => {
            const card = document.createElement('div');
            card.className = 'gc';
            card.style.padding = '12px';
            card.style.cursor = 'pointer';
            card.style.transition = 'all 0.2s';
            card.style.position = 'relative';
            card.onclick = () => tambahItem(produk);
            
            card.onmouseover = () => {
                card.style.background = 'rgba(8,145,178,0.05)';
                card.style.transform = 'translateY(-2px)';
            };
            card.onmouseout = () => {
                card.style.background = 'var(--glass)';
                card.style.transform = 'translateY(0)';
            };

            const stokClass = produk.stok <= 5 ? 'style="color:#ef4444;font-weight:600"' : 'style="color:var(--text2)"';

            card.innerHTML = `
                <div style="text-align:center;margin-bottom:8px">
                    <div style="width:80px;height:80px;border-radius:12px;background:rgba(8,145,178,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 8px">
                        <i class="bi bi-box-seam" style="font-size:24px;color:var(--accent)"></i>
                    </div>
                    <div style="font-size:14px;font-weight:600;color:var(--text);margin-bottom:4px">${produk.nama}</div>
                    <div style="font-size:12px;color:var(--text3);margin-bottom:8px">${produk.sku}</div>
                    <div style="font-size:16px;font-weight:700;color:var(--accent);margin-bottom:8px">Rp ${produk.harga_jual.toLocaleString()}</div>
                    <div ${stokClass}>Stok: ${produk.stok}</div>
                </div>
                <button class="qb" style="width:100%;padding:8px;border-radius:8px;background:var(--accent);color:#fff;border:none;font-weight:600;justify-content:center;gap:8px">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah</span>
                </button>
            `;
            container.appendChild(card);
        });

        document.getElementById('product-count').textContent = `${filteredProducts.length} produk tersedia`;
    }

    // Tambah Item ke Keranjang
    function tambahItem(produk) {
        const existing = cart.find(item => item.id === produk.id);
        if (existing) {
            if (existing.qty >= produk.stok) {
                alert('Stok tidak mencukupi!');
                return;
            }
            existing.qty++;
        } else {
            cart.push({
                id: produk.id,
                nama: produk.nama,
                sku: produk.sku,
                harga_satuan: produk.harga_jual,
                qty: 1,
                foto: produk.foto_utama ? produk.foto_utama.path : null
            });
        }
        renderCart();
        hitungTotal();
    }

    // Update Qty
    function updateQty(index, value) {
        const qty = parseInt(value);
        if (qty < 1) {
            cart[index].qty = 1;
        } else {
            cart[index].qty = qty;
        }
        renderCart();
        hitungTotal();
    }

    // Tambah/Kurangi Qty
    function tambahQty(index) {
        const item = cart[index];
        item.qty++;
        renderCart();
        hitungTotal();
    }

    function kurangiQty(index) {
        if (cart[index].qty > 1) {
            cart[index].qty--;
        } else {
            cart.splice(index, 1);
        }
        renderCart();
        hitungTotal();
    }

    function hapusItem(index) {
        cart.splice(index, 1);
        renderCart();
        hitungTotal();
    }

    // Sortir Produk
    function sortProducts(type) {
        currentSort = type;
        let sorted = [...filteredProducts];
        
        switch(type) {
            case 'termurah':
                sorted.sort((a, b) => a.harga_jual - b.harga_jual);
                break;
            case 'termahal':
                sorted.sort((a, b) => b.harga_jual - a.harga_jual);
                break;
            case 'terbaru':
            default:
                // Biarkan sesuai urutan default
                break;
        }
        
        filteredProducts = sorted;
        renderProductGrid();
    }

    // Reset Sort
    function resetSort() {
        currentSort = null;
        filteredProducts = [...originalProducts];
        renderProductGrid();
    }

    // Pencarian Produk
    const searchInput = document.getElementById('search-input');
    const categoryFilter = document.getElementById('category-filter');

    searchInput.addEventListener('input', debounce(async function(e) {
        const q = e.target.value.trim();
        filterProducts(q, categoryFilter.value);
    }, 300));

    categoryFilter.addEventListener('change', function() {
        filterProducts(searchInput.value.trim(), this.value);
    });

    function filterProducts(q, categoryId) {
        let results = [...allProducts];
        
        if (q.length > 0) {
            results = results.filter(p => 
                (p.nama || '').toLowerCase().includes(q.toLowerCase()) ||
                (p.sku || '').toLowerCase().includes(q.toLowerCase()) ||
                (p.barcode || '').toLowerCase().includes(q.toLowerCase())
            );
        }
        
        if (categoryId) {
            results = results.filter(p => p.kategori_id == categoryId);
        }
        
        filteredProducts = results;
        originalProducts = results;
        renderProductGrid();
    }

    // Event Listeners
    document.getElementById('uang-diterima').addEventListener('input', hitungTotal);
    document.getElementById('metode-pembayaran').addEventListener('change', hitungTotal);
    document.getElementById('btn-clear-search').addEventListener('click', () => {
        searchInput.value = '';
        categoryFilter.value = '';
        filterProducts('', '');
    });

    // Modal Pembayaran
    document.getElementById('btn-bayar').addEventListener('click', function() {
        // Update modal content
        const subtotal = cart.reduce((sum, item) => sum + (item.harga_satuan * item.qty), 0);
        let totalDiskon = 0;
        
        if (diskon > 0) {
            if (diskonType === 'persen') {
                totalDiskon = subtotal * (diskon / 100);
            } else {
                totalDiskon = diskon;
            }
        }
        
        const totalBayar = subtotal - totalDiskon;
        const uangDiterima = parseInt(document.getElementById('uang-diterima').value) || 0;
        const kembalian = Math.max(0, uangDiterima - totalBayar);

        document.getElementById('modal-subtotal').textContent = formatRupiah(subtotal);
        document.getElementById('modal-diskon').textContent = formatRupiah(totalDiskon);
        document.getElementById('modal-total').textContent = formatRupiah(totalBayar);
        document.getElementById('modal-uang').textContent = formatRupiah(uangDiterima);
        document.getElementById('modal-kembalian').textContent = formatRupiah(kembalian);

        // Tampilkan detail item di modal
        const modalItems = document.getElementById('modal-items');
        modalItems.innerHTML = cart.map(item => `
            <div style="display:flex;justify-content:space-between;border-bottom:0.5px solid var(--glass-border);padding:8px 0">
                <span style="font-size:13px;color:var(--text)">${item.nama} x ${item.qty}</span>
                <span style="font-size:13px;font-weight:500;color:var(--text)">Rp ${(item.harga_satuan * item.qty).toLocaleString()}</span>
            </div>
        `).join('');

        // Update modal info tambahan
        const metode = document.getElementById('metode-pembayaran').value;
        document.getElementById('modal-metode').textContent = metode.charAt(0).toUpperCase() + metode.slice(1);
        document.getElementById('modal-pelanggan').textContent = document.getElementById('nama-pelanggan').value || '-';
        document.getElementById('modal-catatan').textContent = document.getElementById('catatan-transaksi').value || '-';

        showPembayaranModal();
    });

    function showPembayaranModal() {
        const overlay = document.getElementById('pembayaran-overlay');
        overlay.style.display = 'flex';
    }

    function hidePembayaranModal() {
        const overlay = document.getElementById('pembayaran-overlay');
        overlay.style.display = 'none';
    }

    function konfirmasiBayar() {
        const metode = document.getElementById('metode-pembayaran').value;
        const uang = parseInt(document.getElementById('uang-diterima').value) || 0;
        const pelanggan = document.getElementById('nama-pelanggan').value;
        const catatan = document.getElementById('catatan-transaksi').value;

        // Get CSRF token with fallback
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        
        if (!csrfToken) {
            alert('Token CSRF tidak ditemukan. Silakan refresh halaman.');
            return;
        }

        fetch("{{ route('kasir.transaksi.simpan') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-CSRF-TOKEN': csrfToken
            },
            body: new URLSearchParams({
                items: JSON.stringify(cart.map(i => ({ id: i.id, qty: i.qty }))),
                diskon: diskon,
                diskon_type: diskonType,
                metode_pembayaran: metode,
                uang_diterima: uang,
                nama_pelanggan: pelanggan,
                catatan: catatan
            })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert('Transaksi berhasil!');
                window.location.href = data.redirect || "{{ route('kasir.transaksi.riwayat') }}";
            } else {
                alert('Gagal: ' + (data.message || 'Terjadi kesalahan'));
            }
        })
        .catch(err => {
            console.error('Fetch error:', err);
            alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
        });
    }

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') hidePembayaranModal();
    });

    document.getElementById('btn-batal').addEventListener('click', function() {
        if (confirm('Yakin batalkan transaksi?')) {
            cart.length = 0;
            diskon = 0;
            document.getElementById('diskon-input').value = '';
            document.getElementById('diskon-type').value = 'nominal';
            document.getElementById('uang-diterima').value = '';
            document.getElementById('metode-pembayaran').value = 'tunai';
            document.getElementById('nama-pelanggan').value = '';
            document.getElementById('catatan-transaksi').value = '';
            renderCart();
            hitungTotal();
        }
    });

    // Load Produk Awal
    async function loadProducts() {
        try {
            const res = await fetch("{{ route('kasir.transaksi.produk') }}");
            const data = await res.json();
            allProducts = data;
            filteredProducts = data;
            originalProducts = data;
            renderProductGrid();
        } catch (err) {
            console.error(err);
            document.getElementById('product-count').textContent = 'Gagal memuat produk';
        }
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    // Inisialisasi
    loadProducts();
    renderCart();
    hitungTotal();
</script>
@endsection