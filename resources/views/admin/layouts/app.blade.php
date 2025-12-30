<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Cinnamon Handmade')</title>
    {{-- Fonts & Icons --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* === PALET WARNA CINNAMON === */
        :root {
            --cream-bg: #FAF8F1;
            --white-card: #FFFFFF;
            --dark-text: #3D3B30;
            --primary-brown: #A07855;
            --primary-brown-dark: #8a6648;
            --sidebar-bg: #3D3B30;
            --light-border: #EAE0C8;
            --soft-brown: #f5efe6;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--cream-bg);
            color: var(--dark-text);
            margin: 0;
            overflow-x: hidden; /* Mencegah scroll samping di HP */
        }

        /* === OVERRIDE BOOTSTRAP === */
        .btn-primary {
            background-color: var(--primary-brown) !important;
            border-color: var(--primary-brown) !important;
        }
        .btn-primary:hover {
            background-color: var(--primary-brown-dark) !important;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-brown);
            box-shadow: 0 0 0 0.25rem rgba(160, 120, 85, 0.25);
        }
        .page-link { color: var(--primary-brown); }
        .page-item.active .page-link {
            background-color: var(--primary-brown);
            border-color: var(--primary-brown);
        }

        /* === LAYOUT === */
        .admin-container { display: flex; min-height: 100vh; position: relative; }

        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: var(--white-card);
            padding: 25px 20px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: sticky;
            top: 0;
            overflow-y: auto;
            z-index: 1050; /* Di atas konten */
            transition: all 0.3s ease;
        }

        .sidebar h2 {
            text-align: center; color: var(--cream-bg); margin-bottom: 40px;
            font-size: 1.4rem; letter-spacing: 1px; font-weight: 700;
        }

        .sidebar ul { list-style: none; padding: 0; flex-grow: 1; }

        .sidebar ul li a {
            color: #d1d1d1; text-decoration: none; display: flex; align-items: center;
            padding: 12px 18px; border-radius: 8px; margin-bottom: 8px;
            transition: all 0.3s; font-size: 0.9rem; font-weight: 500;
        }

        .sidebar ul li a i { width: 28px; text-align: center; margin-right: 10px; font-size: 1.1rem; }

        .sidebar ul li a:hover, .sidebar ul li a.active {
            background-color: var(--primary-brown); color: white; transform: translateX(5px);
        }

        .content { flex-grow: 1; display: flex; flex-direction: column; width: 100%; transition: 0.3s; }

        /* === HEADER BAR === */
        .top-header {
            background-color: var(--white-card);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between; /* Ubah jadi space-between buat tombol menu */
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
            position: sticky; top: 0; z-index: 1000;
        }

        /* Tombol Menu HP (Default Sembunyi) */
        .btn-toggle-sidebar {
            display: none;
            background: none; border: none; font-size: 1.5rem; color: var(--dark-text); cursor: pointer;
        }

        .header-right { display: flex; align-items: center; gap: 20px; margin-left: auto; }

        .notif-wrapper { position: relative; cursor: pointer; }
        .notif-icon { font-size: 1.2rem; color: #666; transition: 0.3s; }
        .notif-wrapper:hover .notif-icon { color: var(--primary-brown); }
        .notif-badge {
            position: absolute; top: -5px; right: -5px;
            background-color: #e74c3c; color: white; border-radius: 50%;
            padding: 2px 5px; font-size: 0.65rem; font-weight: bold;
            border: 2px solid var(--white-card); min-width: 18px; text-align: center;
        }

        .notif-dropdown {
            display: none; position: absolute; right: 0; top: 30px;
            background: white; border-radius: 8px; width: 300px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15); z-index: 1000; overflow: hidden;
        }
        .notif-wrapper:hover .notif-dropdown { display: block; }

        .notif-item {
            padding: 12px 15px; border-bottom: 1px solid #eee; display: block;
            text-decoration: none; color: #333; font-size: 0.85rem;
        }
        .notif-item:hover { background-color: #f9f9f9; }
        .notif-time { display: block; font-size: 0.75rem; color: #999; margin-top: 4px; }

        .main-body { padding: 0 40px 40px 40px; }

        .card {
            background: var(--white-card); border: none; border-radius: 16px;
            box-shadow: 0 5px 20px rgba(160, 120, 85, 0.08); padding: 30px;
        }

        /* === TABLE RESPONSIVE === */
        .table-responsive { overflow-x: auto; }
        .table { margin-top: 10px; white-space: nowrap; /* Biar tabel ga hancur di HP */ }
        .table thead th {
            background-color: var(--soft-brown); color: var(--primary-brown);
            font-weight: 600; border-bottom: 2px solid var(--light-border); padding: 15px;
        }
        .table tbody td { padding: 15px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
        .table-hover tbody tr:hover { background-color: #fafafa; }

        /* === 🔥 MEDIA QUERY (RESPONSIVE HP) 🔥 === */
        @media (max-width: 768px) {
            /* 1. Sidebar Ngumpet ke Kiri */
            .sidebar {
                position: fixed;
                left: -260px; /* Sembunyi */
                height: 100vh;
                box-shadow: 5px 0 15px rgba(0,0,0,0.1);
            }
            .sidebar.show { left: 0; } /* Muncul pas dikasih class 'show' */

            /* 2. Tombol Menu Muncul */
            .btn-toggle-sidebar { display: block; margin-right: 15px; }

            /* 3. Header & Body Menyesuaikan */
            .top-header { padding: 15px 20px; justify-content: flex-start; }
            .header-right { margin-left: auto; } /* Dorong profil ke kanan mentok */
            .main-body { padding: 20px; }

            /* 4. Overlay Gelap pas Menu Buka */
            .sidebar-overlay {
                display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
                background: rgba(0,0,0,0.5); z-index: 1040;
            }
            .sidebar-overlay.show { display: block; }
        }

    </style>
    @stack('styles')
</head>
<body>
    <div class="admin-container">
        {{-- OVERLAY GELAP (Untuk HP) --}}
        <div class="sidebar-overlay" onclick="toggleSidebar()"></div>

        {{-- SIDEBAR --}}
        <aside class="sidebar" id="sidebar">
            <div style="text-align: center; margin-bottom: 30px; position: relative;">
                <h2 style="margin-bottom: 5px;">Cinnamon</h2>
                <small style="letter-spacing: 2px; text-transform: uppercase; opacity: 0.7;">Admin Panel</small>

                {{-- Tombol Tutup di Sidebar (HP Only) --}}
                <button onclick="toggleSidebar()" class="d-md-none" style="position: absolute; top: -10px; right: 0; background: none; border: none; color: #fff; font-size: 1.2rem;">&times;</button>
            </div>

            <ul>
                {{-- DASHBOARD --}}
                <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Dashboard</a></li>

                {{-- GROUP 1: OPERASIONAL --}}
                <li style="margin-top: 25px; font-size: 0.7rem; color: #aaa; padding-left: 18px; letter-spacing: 1px; font-weight: 700;">OPERASIONAL</li>

                <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.index') ? 'active' : '' }}"><i class="fas fa-shopping-bag"></i> Pesanan Online</a></li>
                <li><a href="{{ route('admin.offline-sales.index') }}" class="{{ request()->routeIs('admin.offline-sales.*') ? 'active' : '' }}"><i class="fas fa-cash-register"></i> Kasir Offline</a></li>
                <li><a href="{{ route('admin.orders.shipping') }}" class="{{ request()->routeIs('admin.orders.shipping') ? 'active' : '' }}"><i class="fas fa-truck"></i> Pengiriman</a></li>

                {{-- GROUP 2: GUDANG --}}
                <li style="margin-top: 25px; font-size: 0.7rem; color: #aaa; padding-left: 18px; letter-spacing: 1px; font-weight: 700;">DATA PRODUK</li>
                <li><a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><i class="fas fa-box-open"></i> Katalog Produk</a></li>
                <li><a href="{{ route('admin.raw-materials.index') }}" class="{{ request()->routeIs('admin.raw-materials.*') ? 'active' : '' }}"><i class="fas fa-cubes"></i> Stok Bahan Baku</a></li>

                {{-- GROUP 3: LAPORAN --}}
                <li style="margin-top: 25px; font-size: 0.7rem; color: #aaa; padding-left: 18px; letter-spacing: 1px; font-weight: 700;">PUSAT LAPORAN</li>
                <li><a href="{{ route('admin.reports.financial') }}" class="{{ request()->routeIs('admin.reports.financial') ? 'active' : '' }}"><i class="fas fa-balance-scale"></i> Laba Rugi (All)</a></li>
                <li><a href="{{ route('admin.reports.sales') }}" class="{{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}"><i class="fas fa-laptop"></i> Laporan Online</a></li>
                <li><a href="{{ route('admin.reports.raw-materials') }}" class="{{ request()->routeIs('admin.reports.raw-materials') ? 'active' : '' }}"><i class="fas fa-clipboard-list"></i> Laporan Aset</a></li>

                {{-- PENGATURAN --}}
                <li style="margin-top: 25px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
                     <a href="{{ route('admin.tags.index') }}" class="{{ request()->routeIs('admin.tags.*') ? 'active' : '' }}"><i class="fas fa-tags"></i> Kelola Tags (Filter)</a>
                    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><i class="fas fa-layer-group"></i> Kategori</a>
                    <a href="{{ route('admin.custom-options.index') }}" class="{{ request()->routeIs('admin.custom-options.*') ? 'active' : '' }}"><i class="fas fa-tools"></i> Opsi Custom</a>
                    <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}"><i class="fas fa-users-cog"></i> Admin & User</a>
                    <a href="{{ route('admin.reviews.index') }}" class="{{ request()->routeIs('admin.reviews.*') ? 'active' : '' }}"><i class="fas fa-star"></i> Ulasan</a>
                </li>

                <li style="margin-top: auto; padding-top: 20px;">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" style="background:none; border:none; color:#ff6b6b; width:100%; text-align:left; padding:12px 18px; cursor:pointer; font-weight:600;">
                            <i class="fas fa-sign-out-alt" style="margin-right:10px;"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        {{-- MAIN CONTENT --}}
        <main class="content">
            {{-- 🔥 HEADER BAR ADMIN --}}
            <div class="top-header">
                {{-- TOMBOL MENU HP (Hanya muncul di HP) --}}
                <button class="btn-toggle-sidebar" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>

                <div class="header-right">
                    {{-- Notifikasi Lonceng --}}
                    <div class="notif-wrapper">
                        <i class="fas fa-bell notif-icon"></i>
                        @if(Auth::user()->unreadNotifications->count() > 0)
                            <span class="notif-badge">{{ Auth::user()->unreadNotifications->count() }}</span>
                        @endif

                        <div class="notif-dropdown">
                            <div style="padding: 10px; background: #fafafa; border-bottom: 1px solid #eee; font-weight: bold; font-size: 0.85rem; color: #555;">
                                Notifikasi Baru
                            </div>
                            @forelse(Auth::user()->unreadNotifications->take(5) as $notification)
                                <a href="{{ $notification->data['link'] ?? '#' }}?mark_read={{ $notification->id }}" class="notif-item">
                                    {{ $notification->data['message'] ?? 'Notifikasi baru' }}
                                    <span class="notif-time">{{ $notification->created_at->diffForHumans() }}</span>
                                </a>
                            @empty
                                <div style="padding: 15px; text-align: center; color: #999; font-size: 0.85rem;">Tidak ada notifikasi</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Nama Admin --}}
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-weight: 600; font-size: 0.9rem;" class="d-none d-md-inline">Halo, {{ Auth::user()->name }}</span>
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=A07855&color=fff" style="width: 35px; height: 35px; border-radius: 50%;">
                    </div>
                </div>
            </div>

            <div class="main-body">
                @yield('content')
            </div>
        </main>
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Script untuk Buka/Tutup Sidebar di HP --}}
    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('show');
            document.querySelector('.sidebar-overlay').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>
</html>
