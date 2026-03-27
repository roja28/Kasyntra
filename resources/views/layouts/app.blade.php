<!DOCTYPE html>
<html lang="id" id="html-root">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kasyntra')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        :root{
            --accent:#7c3aed;--accent2:#a78bfa;
            --bg1:#f5f3ff;
            --glass:rgba(255,255,255,0.55);--glass-border:rgba(124,58,237,0.18);
            --glass-hover:rgba(255,255,255,0.72);
            --text:#1e1b4b;--text2:#6d6a8a;--text3:#a5a3c0;
            --card-shadow:0 4px 24px rgba(124,58,237,0.08);
            --orb-opacity:.35;
        }
        html.dark{
            --bg1:#0d0b1a;
            --glass:rgba(255,255,255,0.05);--glass-border:rgba(167,139,250,0.15);
            --glass-hover:rgba(255,255,255,0.09);
            --text:#ede9fe;--text2:#a5a3c0;--text3:#6d6a8a;
            --card-shadow:0 4px 24px rgba(0,0,0,0.5);
            --orb-opacity:.15;
        }
        body{font-family:'Segoe UI',sans-serif;background:var(--bg1);color:var(--text);font-size:15px;transition:background .4s,color .4s;min-height:100vh;overflow:hidden;position:relative}
        .orbs{position:fixed;inset:0;pointer-events:none;z-index:0;overflow:hidden}
        .orb{position:absolute;border-radius:50%;filter:blur(80px);opacity:var(--orb-opacity);transition:opacity .4s}
        .o1{width:500px;height:500px;background:#7c3aed;top:-100px;left:-80px}
        .o2{width:350px;height:350px;background:#4f46e5;bottom:0;right:80px}
        .o3{width:250px;height:250px;background:#a78bfa;top:40%;left:35%}
        .layout{display:flex;height:100vh;position:relative;z-index:1}
        /* Sidebar */
        .sidebar{width:260px;flex-shrink:0;background:var(--glass);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border-right:0.5px solid var(--glass-border);display:flex;flex-direction:column;transition:all .3s ease;position:relative;z-index:100}
        .sidebar.collapsed{width:70px}
        .sidebar.collapsed .logo-s,.sidebar.collapsed .ns,.sidebar.collapsed .ni span,.sidebar.collapsed .un,.sidebar.collapsed .ur{display:none}
        .sidebar.collapsed .logo{padding:18px 12px;justify-content:center}
        .sidebar.collapsed .logo-t{display:none}
        .sidebar.collapsed .ni{justify-content:center;padding:10px;margin:2px 8px}
        .sidebar.collapsed .ni i{margin:0;font-size:18px}
        .sidebar.collapsed .uc{justify-content:center}
        .sidebar.collapsed .uav{margin:0}
        .sidebar-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:99}
        @media(max-width:1024px){
            .sidebar{position:fixed;left:0;top:0;height:100vh;transform:translateX(-100%);width:260px}
            .sidebar.open{transform:translateX(0)}
            .sidebar.collapsed{width:260px}
            .sidebar.collapsed .logo-s,.sidebar.collapsed .ns,.sidebar.collapsed .ni span,.sidebar.collapsed .un,.sidebar.collapsed .ur{display:block}
            .sidebar.collapsed .logo{padding:22px 20px 18px}
            .sidebar.collapsed .logo-t{display:block}
            .sidebar.collapsed .ni{justify-content:flex-start;padding:10px 14px}
            .sidebar.collapsed .ni i{margin-right:9px}
            .sidebar.collapsed .uc{justify-content:flex-start}
            .sidebar-overlay.show{display:block}
        }
        .logo{padding:22px 20px 18px;display:flex;align-items:center;gap:10px;border-bottom:0.5px solid var(--glass-border)}
        .logo-ic{width:34px;height:34px;border-radius:10px;background:var(--accent);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:16px;color:#fff}
        .logo-t{font-size:17px;font-weight:600;color:var(--text)}
        .logo-s{font-size:12px;color:var(--text3);margin-top:1px}
        .ns{padding:14px 14px 4px;font-size:10px;color:var(--text3);letter-spacing:.1em;text-transform:uppercase}
        .ni{display:flex;align-items:center;gap:9px;padding:10px 14px;margin:1px 8px;border-radius:10px;color:var(--text2);text-decoration:none;font-size:14px;transition:all .15s}
        .ni:hover{background:var(--glass-hover);color:var(--text)}
        .ni.active{background:rgba(124,58,237,0.15);color:var(--accent);border:0.5px solid rgba(124,58,237,0.25)}
        .ni-logout{color:#ef4444 !important}
        .ni-logout:hover{background:rgba(239,68,68,0.1) !important;color:#ef4444 !important}
        html.dark .ni.active{color:#a78bfa;background:rgba(124,58,237,0.2);border-color:rgba(167,139,250,0.25)}
        .nbadge{margin-left:auto;background:var(--accent);color:#fff;font-size:10px;padding:1px 7px;border-radius:20px}
        .sb-bot{margin-top:auto;padding:12px;border-top:0.5px solid var(--glass-border)}
        .uc{display:flex;align-items:center;gap:10px;padding:9px 11px;border-radius:10px;background:var(--glass);border:0.5px solid var(--glass-border)}
        .uav{width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,#7c3aed,#4f46e5);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:600;color:#fff;flex-shrink:0}
        .un{font-size:13px;font-weight:500;color:var(--text)}
        .ur{font-size:11px;color:var(--accent2)}
        /* Main */
        .main{flex:1;display:flex;flex-direction:column;overflow:hidden}
        .topbar{height:60px;padding:0 22px;display:flex;align-items:center;gap:12px;background:var(--glass);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border-bottom:0.5px solid var(--glass-border);flex-shrink:0;transition:background .4s,border .4s}
        .tb-title{font-size:16px;font-weight:600;flex:1;color:var(--text)}
        .tb-date{font-size:13px;color:var(--text3)}
        .pulse{display:inline-block;width:7px;height:7px;border-radius:50%;background:#10b981;margin-right:5px}
        .ib{width:38px;height:38px;border-radius:9px;border:0.5px solid var(--glass-border);background:var(--glass);display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all .15s;color:var(--text2);position:relative;text-decoration:none}
        .ib:hover{background:var(--glass-hover);color:var(--text)}
        .ndot{width:6px;height:6px;border-radius:50%;background:#ef4444;position:absolute;top:5px;right:5px}
        /* Content */
        .content{flex:1;overflow-y:auto;padding:20px 24px}
        /* Glass card */
        .gc{background:var(--glass);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border:0.5px solid var(--glass-border);border-radius:18px;padding:24px;box-shadow:var(--card-shadow);transition:background .4s,border .4s}
        .card-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
        .card-title{font-size:15px;font-weight:600;color:var(--text)}
        .card-link{font-size:13px;color:var(--accent2);cursor:pointer;text-decoration:none}
        /* Stat */
        .stat{background:var(--glass);backdrop-filter:blur(16px);-webkit-backdrop-filter:blur(16px);border:0.5px solid var(--glass-border);border-radius:14px;padding:22px;transition:background .4s,border .4s}
        .stat-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:10px}
        .stat-ic{width:38px;height:38px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:18px}
        .stat-label{font-size:14px;color:var(--text2);margin-bottom:4px}
        .stat-val{font-size:28px;font-weight:600;color:var(--text)}
        .stat-sub{font-size:13px;margin-top:4px}
        .up{color:#10b981}.dn{color:#f43f5e}
        /* Grid */
        .sg{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:12px;margin-bottom:16px}
        .r2{display:grid;grid-template-columns:3fr 2fr;gap:16px;margin-bottom:16px}
        .r3{display:grid;grid-template-columns:1fr 1fr;gap:16px}
        /* Bars */
        .bars{display:flex;align-items:flex-end;gap:5px;height:90px;margin-top:4px}
        .bw{flex:1;display:flex;flex-direction:column;align-items:center;gap:4px}
        .br{border-radius:5px 5px 0 0;width:100%;background:linear-gradient(180deg,#7c3aed,#4f46e5)}
        .bl{font-size:10px;color:var(--text3)}
        /* Txn */
        .ti{display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:0.5px solid var(--glass-border)}
        .ti:last-child{border:none;padding-bottom:0}
        .tic{width:30px;height:30px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:14px}
        .tn{font-size:14px;font-weight:500;color:var(--text)}
        .tt{font-size:12px;color:var(--text3)}
        .ta{font-size:14px;font-weight:600;color:#10b981;margin-left:auto}
        /* Stock */
        .si{display:flex;align-items:center;gap:8px;margin-bottom:10px}
        .si:last-child{margin-bottom:0}
        .sin{font-size:11px;color:var(--text);width:76px;flex-shrink:0}
        .sit{flex:1;height:5px;border-radius:3px;background:var(--glass-border);overflow:hidden}
        .sif{height:100%;border-radius:3px}
        .sip{font-size:10px;color:var(--text3);width:30px;text-align:right;flex-shrink:0}
        /* Quick */
        .qg{display:grid;grid-template-columns:1fr 1fr;gap:8px}
        .qb{display:flex;align-items:center;gap:8px;padding:12px 14px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);text-decoration:none;font-size:14px;transition:all .2s}
        .qb:hover{background:rgba(124,58,237,0.12);color:var(--accent);border-color:rgba(124,58,237,0.3)}
        html.dark .qb:hover{color:#a78bfa;background:rgba(124,58,237,0.22)}
        .pill{font-size:11px;color:var(--accent2);background:rgba(124,58,237,0.1);border:0.5px solid rgba(124,58,237,0.2);padding:4px 12px;border-radius:20px}
        /* Responsive */
        @media(max-width:1024px){
            .sg{grid-template-columns:repeat(2,minmax(0,1fr))}
            .r2,.r3{grid-template-columns:1fr}
            .qg{grid-template-columns:repeat(2,minmax(0,1fr))}
            .content{padding:16px}
        }
        @media(max-width:768px){
            .sg{grid-template-columns:1fr}
            .qg{grid-template-columns:1fr}
            .topbar{padding:0 16px}
            .content{padding:12px}
            .stat{padding:16px}
            .gc{padding:16px}
        }
        /* Table Responsive */
        .gc{overflow-x:auto}
        .gc table{min-width:800px}
    </style>
</head>
<body>

<div class="orbs">
    <div class="orb o1"></div>
    <div class="orb o2"></div>
    <div class="orb o3"></div>
</div>

<div class="layout">
    {{-- Sidebar Overlay --}}
    <div class="sidebar-overlay" id="sidebar-overlay"></div>
    
    {{-- Sidebar --}}
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <div class="logo-ic"><i class="bi bi-display"></i></div>
            <div>
                <div class="logo-t">Kasyntra</div>
                <div class="logo-s">Kasir Sentral</div>
            </div>
        </div>

        <div class="ns">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="ni {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> <span>Dashboard</span>
        </a>
        <a href="{{ route('admin.produk.index') }}" class="ni {{ request()->routeIs('admin.produk*') ? 'active' : '' }}">
            <i class="bi bi-box-seam"></i> <span>Produk</span>
        </a>
        <a href="{{ route('admin.kategori.index') }}" class="ni {{ request()->routeIs('admin.kategori*') ? 'active' : '' }}">
            <i class="bi bi-tag"></i> <span>Kategori</span>
        </a>
        <a href="{{ route('admin.stok.index') }}" class="ni {{ request()->routeIs('admin.stok*') ? 'active' : '' }}">
            <i class="bi bi-boxes"></i> <span>Stok</span>
        </a>
        <a href="{{ route('admin.transaksi.index') }}" class="ni {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
            <i class="bi bi-cart3"></i> <span>Transaksi</span>
        </a>

        <div class="ns">Laporan</div>
        <a href="{{ route('admin.laporan.index') }}" class="ni {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}"><i class="bi bi-bar-chart-line"></i> <span>Laporan</span></a>
        <a href="{{ route('admin.export.index') }}" class="ni {{ request()->routeIs('admin.export*') ? 'active' : '' }}"><i class="bi bi-file-earmark-arrow-down"></i> <span>Export</span></a>

        <div class="ns">Manajemen</div>
        <a href="{{ route('admin.kasir.index') }}" class="ni {{ request()->routeIs('admin.kasir*') ? 'active' : '' }}">
            <i class="bi bi-people"></i> <span>Kelola Kasir</span>
        </a>
        <a href="#" class="ni"><i class="bi bi-gear"></i> <span>Pengaturan</span></a>

        <div class="sb-bot" style="border-top:none;padding-top:0">
            <div onclick="showLogoutModal()" class="ni ni-logout"
                style="cursor:pointer;margin-bottom:8px;margin-left:0;margin-right:0;border-radius:10px">
                <i class="bi bi-box-arrow-right"></i> <span>Logout</span>
            </div>
            <div class="uc">
                <div class="uav">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</div>
                <div style="flex:1">
                    <div class="un">{{ auth()->user()->name }}</div>
                    <div class="ur">Super Admin</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Main --}}
    <div class="main">
        <div class="topbar">
            <div class="ib" id="menu-btn" style="cursor:pointer">
                <i class="bi bi-list" style="font-size:18px"></i>
            </div>
            <div class="tb-title">{{ $title ?? 'Dashboard' }}</div>
            <div class="tb-date">
                <span class="pulse"></span>
                {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </div>
            <div class="ib" id="notification-btn" style="position:relative;cursor:pointer">
                <i class="bi bi-bell" style="font-size:16px"></i>
                <div id="notification-badge" class="ndot" style="display:none;position:absolute;top:-2px;right:-2px;width:16px;height:16px;border-radius:50%;background:#ef4444;color:#fff;font-size:10px;display:flex;align-items:center;justify-content:center;border:2px solid #fff;z-index:10000">0</div>
            </div>
            
            <!-- Notification Portal (will be moved to body) -->
            <div id="notification-portal" style="display:none">
                <div id="notification-dropdown" class="gc" style="position:fixed;width:360px;z-index:999999;box-shadow:0 10px 30px rgba(0,0,0,0.35);border:0.5px solid var(--glass-border);background:var(--glass)">
                    <div class="card-head" style="border-bottom:0.5px solid var(--glass-border);padding-bottom:10px;margin-bottom:10px">
                        <div class="card-title" style="font-weight:700;font-size:16px;color:var(--text)">Notifikasi</div>
                        <button id="mark-all-read" class="card-link" style="font-weight:600;font-size:13px;color:var(--accent2);cursor:pointer">Tandai Semua Sudah Dibaca</button>
                    </div>
                    <div id="notification-list" style="max-height:320px;overflow-y:auto">
                        <!-- Notifications will be loaded here -->
                    </div>
                </div>
            </div>
            <div class="ib" onclick="toggleDark()" title="Toggle tema" id="theme-btn">
                <i class="bi bi-sun" id="theme-ico" style="font-size:15px"></i>
            </div>
        </div>

        <div class="content">
            @yield('content')
            
            <!-- Footer Credit -->
            <div style="text-align:center;padding:20px 0 10px;font-size:12px;color:var(--text3);margin-top:20px">
                Made with ❤️ by <strong style="color:var(--accent)">Roja Firmanda</strong>
            </div>
        </div>
    </div>
</div>

{{-- Modal Logout --}}
<div id="logout-overlay" onclick="hideLogoutModal()"
    style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);backdrop-filter:blur(4px);z-index:999;align-items:center;justify-content:center">
    <div onclick="event.stopPropagation()"
        style="background:var(--bg1);border:0.5px solid var(--glass-border);border-radius:20px;padding:32px;width:360px;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.2)">
        <div style="width:56px;height:56px;border-radius:16px;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
            <i class="bi bi-box-arrow-right" style="font-size:24px;color:#ef4444"></i>
        </div>
        <div style="font-size:17px;font-weight:600;color:var(--text);margin-bottom:8px">Keluar dari Kasyntra?</div>
        <div style="font-size:13px;color:var(--text2);margin-bottom:24px;line-height:1.6">
            Kamu akan keluar dari sesi ini.<br>Pastikan semua pekerjaan sudah tersimpan.
        </div>
        <div style="display:flex;gap:10px">
            <button onclick="hideLogoutModal()"
                style="flex:1;padding:11px;border-radius:10px;border:0.5px solid var(--glass-border);background:var(--glass);color:var(--text2);font-size:13px;cursor:pointer;transition:all .15s"
                onmouseover="this.style.background='var(--glass-hover)'"
                onmouseout="this.style.background='var(--glass)'">
                Batal
            </button>
            <form method="POST" action="{{ route('logout') }}" style="flex:1">
                @csrf
                <button type="submit"
                    style="width:100%;padding:11px;border-radius:10px;border:none;background:#ef4444;color:#fff;font-size:13px;font-weight:600;cursor:pointer;transition:all .15s"
                    onmouseover="this.style.background='#dc2626'"
                    onmouseout="this.style.background='#ef4444'">
                    Ya, Logout
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const html = document.getElementById('html-root');
    const saved = localStorage.getItem('kasyntra-theme');
    if (saved === 'dark') { html.classList.add('dark'); document.getElementById('theme-ico').className = 'bi bi-moon'; }

    function toggleDark() {
        const isDark = html.classList.toggle('dark');
        localStorage.setItem('kasyntra-theme', isDark ? 'dark' : 'light');
        document.getElementById('theme-ico').className = isDark ? 'bi bi-moon' : 'bi bi-sun';
    }
    function showLogoutModal() {
        const overlay = document.getElementById('logout-overlay');
        overlay.style.display = 'flex';
    }

    function hideLogoutModal() {
        const overlay = document.getElementById('logout-overlay');
        overlay.style.display = 'none';
    }

    // Tutup modal dengan tombol Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') hideLogoutModal();
    });

    // Sidebar toggle functionality
    document.addEventListener('DOMContentLoaded', function() {
        const menuBtn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebar-overlay');

        if (menuBtn && sidebar && sidebarOverlay) {
            menuBtn.addEventListener('click', function() {
                const isMobile = window.innerWidth <= 1024;
                
                if (isMobile) {
                    sidebar.classList.toggle('open');
                    sidebarOverlay.classList.toggle('show');
                } else {
                    sidebar.classList.toggle('collapsed');
                }
            });

            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.remove('open');
                sidebarOverlay.classList.remove('show');
            });

            // Close sidebar on window resize to desktop
            window.addEventListener('resize', function() {
                if (window.innerWidth > 1024) {
                    sidebar.classList.remove('open');
                    sidebarOverlay.classList.remove('show');
                }
            });
        }
    });

    // Notification functionality
    document.addEventListener('DOMContentLoaded', function() {
        const notificationBtn = document.getElementById('notification-btn');
        const notificationDropdown = document.getElementById('notification-dropdown');
        const notificationBadge = document.getElementById('notification-badge');
        const notificationList = document.getElementById('notification-list');
        const markAllReadBtn = document.getElementById('mark-all-read');

        // Portal setup - move dropdown to body
        const portal = document.getElementById('notification-portal');
        if (portal && notificationDropdown) {
            document.body.appendChild(notificationDropdown);
            portal.remove();
        }

        // Calculate position relative to button
        function calculatePosition() {
            if (!notificationBtn || !notificationDropdown) return;
            
            const btnRect = notificationBtn.getBoundingClientRect();
            const dropdownWidth = 360; // Fixed width from inline style
            const dropdownHeight = notificationDropdown.offsetHeight;
            
            // Position dropdown below the button, aligned to the right
            let left = btnRect.left + btnRect.width - dropdownWidth;
            let top = btnRect.bottom + 8;

            // Adjust if dropdown would go off screen
            if (left < 20) left = 20;
            if (left + dropdownWidth > window.innerWidth - 20) {
                left = window.innerWidth - dropdownWidth - 20;
            }

            // Adjust vertical position if near bottom
            if (top + dropdownHeight > window.innerHeight - 20) {
                top = btnRect.top - dropdownHeight - 8;
            }

            notificationDropdown.style.left = left + 'px';
            notificationDropdown.style.top = top + 'px';
        }

        // Toggle notification dropdown
        if (notificationBtn) {
            notificationBtn.addEventListener('click', function(e) {
                e.preventDefault();
                console.log('Notification button clicked');
                console.log('Dropdown element:', notificationDropdown);
                console.log('Dropdown classList:', notificationDropdown.style.display);
                
                if (notificationDropdown.style.display === 'none' || !notificationDropdown.style.display) {
                    calculatePosition();
                    notificationDropdown.style.display = 'block';
                } else {
                    notificationDropdown.style.display = 'none';
                }
                
                console.log('Dropdown display after toggle:', notificationDropdown.style.display);
            });

            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!notificationDropdown.contains(e.target) && !notificationBtn.contains(e.target)) {
                    notificationDropdown.style.display = 'none';
                }
            });

            // Recalculate position on window resize
            window.addEventListener('resize', function() {
                if (notificationDropdown.style.display === 'block') {
                    calculatePosition();
                }
            });
        }

        // Mark all as read
        if (markAllReadBtn) {
            markAllReadBtn.addEventListener('click', function() {
                fetch('/api/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json'
                    }
                }).then(response => response.json())
                  .then(data => {
                      if (data.success) {
                          // Reload notifications
                          loadNotifications();
                      }
                  });
            });
        }

        // Load notifications
        function loadNotifications() {
            fetch('/api/notifications')
                .then(response => response.json())
                .then(data => {
                    updateNotificationBadge(data.unread_count);
                    updateNotificationList(data.notifications);
                })
                .catch(error => console.error('Error loading notifications:', error));
        }

        // Update notification badge
        function updateNotificationBadge(count) {
            if (notificationBadge) {
                if (count > 0) {
                    notificationBadge.style.display = 'block';
                    notificationBadge.textContent = count;
                } else {
                    notificationBadge.style.display = 'none';
                }
            }
        }

        // Update notification list
        function updateNotificationList(notifications) {
            if (notificationList) {
                notificationList.innerHTML = '';
                
                if (notifications.length === 0) {
                    const emptyState = document.createElement('div');
                    emptyState.className = 'gc';
                    emptyState.style.padding = '24px';
                    emptyState.style.textAlign = 'center';
                    emptyState.innerHTML = `
                        <div style="font-size:24px;margin-bottom:8px;opacity:0.6">🔔</div>
                        <div style="font-size:14px;font-weight:600;color:var(--text)">Tidak ada notifikasi</div>
                        <div style="font-size:12px;margin-top:4px;color:var(--text3)">Semua notifikasi telah dibaca</div>
                    `;
                    notificationList.appendChild(emptyState);
                    return;
                }

                notifications.forEach(notification => {
                    const notificationItem = document.createElement('div');
                    notificationItem.className = 'gc';
                    notificationItem.style.padding = '16px';
                    notificationItem.style.marginBottom = '8px';
                    notificationItem.style.cursor = 'pointer';
                    notificationItem.style.transition = 'all 0.2s ease';
                    notificationItem.style.opacity = notification.is_read ? '0.7' : '1';
                    
                    // Hover effect
                    notificationItem.addEventListener('mouseenter', function() {
                        if (!notification.is_read) {
                            this.style.transform = 'translateY(-1px)';
                            this.style.boxShadow = '0 8px 24px rgba(124,58,237,0.15)';
                        }
                    });
                    notificationItem.addEventListener('mouseleave', function() {
                        this.style.transform = 'translateY(0)';
                        this.style.boxShadow = 'var(--card-shadow)';
                    });
                    
                    const header = document.createElement('div');
                    header.style.display = 'flex';
                    header.style.alignItems = 'center';
                    header.style.justifyContent = 'space-between';
                    header.style.marginBottom = '8px';
                    
                    const title = document.createElement('div');
                    title.className = 'card-title';
                    title.style.fontSize = '14px';
                    title.style.fontWeight = '600';
                    title.style.color = 'var(--text)';
                    title.textContent = notification.title;
                    
                    const time = document.createElement('div');
                    time.className = 'card-link';
                    time.style.fontSize = '11px';
                    time.style.color = 'var(--text3)';
                    time.textContent = new Date(notification.created_at).toLocaleString('id-ID');
                    
                    header.appendChild(title);
                    header.appendChild(time);

                    const content = document.createElement('div');
                    content.style.marginBottom = '12px';
                    
                    const message = document.createElement('div');
                    message.className = 'card-link';
                    message.style.fontSize = '13px';
                    message.style.color = 'var(--text2)';
                    message.style.lineHeight = '1.5';
                    message.textContent = notification.message;

                    const actions = document.createElement('div');
                    actions.style.display = 'flex';
                    actions.style.alignItems = 'center';
                    actions.style.justifyContent = 'flex-end';
                    actions.style.gap = '8px';
                    
                    if (notification.action_url) {
                        const actionBtn = document.createElement('a');
                        actionBtn.href = notification.action_url;
                        actionBtn.className = 'qb';
                        actionBtn.style.padding = '8px 12px';
                        actionBtn.style.fontSize = '12px';
                        actionBtn.style.fontWeight = '600';
                        actionBtn.style.borderRadius = '8px';
                        actionBtn.style.textDecoration = 'none';
                        actionBtn.textContent = 'Lihat';
                        actions.appendChild(actionBtn);
                    }

                    if (!notification.is_read) {
                        const readBtn = document.createElement('button');
                        readBtn.className = 'qb';
                        readBtn.style.padding = '8px 12px';
                        readBtn.style.fontSize = '12px';
                        readBtn.style.fontWeight = '600';
                        readBtn.style.borderRadius = '8px';
                        readBtn.style.backgroundColor = 'var(--glass)';
                        readBtn.style.borderColor = 'var(--glass-border)';
                        readBtn.style.border = '1px solid';
                        readBtn.style.transition = 'all 0.2s ease';
                        readBtn.textContent = 'Tandai Dibaca';
                        readBtn.addEventListener('click', function(e) {
                            e.stopPropagation();
                            markAsRead(notification.id);
                        });
                        actions.appendChild(readBtn);
                    }

                    content.appendChild(message);
                    
                    notificationItem.appendChild(header);
                    notificationItem.appendChild(content);
                    notificationItem.appendChild(actions);
                    
                    // Add click handler to open notification
                    notificationItem.addEventListener('click', function() {
                        if (notification.action_url) {
                            window.location.href = notification.action_url;
                        } else {
                            markAsRead(notification.id);
                        }
                    });
                    
                    notificationList.appendChild(notificationItem);
                });
            }
        }

        // Mark notification as read
        function markAsRead(id) {
            fetch(`/api/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            }).then(response => response.json())
              .then(data => {
                  if (data.success) {
                      // Reload notifications
                      loadNotifications();
                  }
              });
        }

        // Load notifications on page load
        loadNotifications();

        // Update notifications every 30 seconds
        setInterval(loadNotifications, 30000);
    });
</script>
</body>
</html>
    });
</script>
</body>
</html>