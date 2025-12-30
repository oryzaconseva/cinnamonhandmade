<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cinnamon Handmade')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

    {{-- Font Awesome untuk Ikon Lonceng --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --cream-bg: #FAF8F1;
            --white-card: #FFFFFF;
            --dark-text: #3D3B30;
            --primary-brown: #A07855;
            --light-border: #EAE0C8;
            --hover-brown: #8a6646;
        }
        body { font-family: 'Montserrat', sans-serif; margin: 0; background-color: var(--cream-bg); color: var(--dark-text); }
        .container { max-width: 1200px; margin: 40px auto; padding: 20px; }

        /* Navbar Styles Desktop */
        .navbar { display: flex; justify-content: space-between; align-items: center; padding: 15px 40px; background-color: var(--white-card); box-shadow: 0 2px 4px rgba(0,0,0,0.05); height: 70px; position: sticky; top: 0; z-index: 1000; }
        .navbar .brand a { font-family: 'Playfair Display', serif; font-size: 1.6rem; font-weight: 700; text-decoration: none; color: var(--dark-text); }
        .navbar .nav-links { display: flex; align-items: center; gap: 20px; }
        .navbar .nav-links a { text-decoration: none; color: var(--dark-text); font-weight: 500; padding: 8px 12px; border-radius: 6px; transition: all 0.3s ease; }
        .navbar .nav-links a.nav-link:hover { background-color: var(--cream-bg); color: var(--primary-brown); }

        /* Profil Dropdown */
        .cart-count { background-color: var(--primary-brown); color: white; border-radius: 50%; padding: 2px 7px; font-size: 0.8rem; vertical-align: top; margin-left: -5px; }
        .profile-dropdown { position: relative; display: inline-block; padding-bottom: 10px; margin-bottom: -10px; }
        .profile-button { background-color: transparent; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; font-family: 'Montserrat', sans-serif; font-size: 1rem; font-weight: 500; padding: 8px 12px; }
        .profile-button img { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }

        .dropdown-content { display: none; position: absolute; right: 0; background-color: var(--white-card); min-width: 220px; box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.1); z-index: 101; border-radius: 8px; overflow: hidden; margin-top: 5px; }
        .profile-dropdown:hover .dropdown-content { display: block; }

        .dropdown-header { padding: 15px; border-bottom: 1px solid var(--light-border); background: #fdfdfd; }
        .dropdown-header strong { display: block; color: var(--primary-brown); }
        .dropdown-header small { display: block; color: #6c757d; font-size: 0.85rem; margin-top: 2px; }

        .dropdown-content a, .dropdown-content .logout-button { color: var(--dark-text); padding: 12px 16px; text-decoration: none; display: block; width: 100%; text-align: left; background: none; border: none; font-family: 'Montserrat', sans-serif; font-size: 0.95rem; cursor: pointer; transition: background 0.2s; }
        .dropdown-content a:hover, .dropdown-content .logout-button:hover { background-color: var(--cream-bg); color: var(--primary-brown); }

        /* === 🔥 CSS KHUSUS NOTIFIKASI LONCENG 🔥 === */
        .notif-wrapper { position: relative; display: inline-block; margin-right: 15px; cursor: pointer; padding-bottom: 10px; margin-bottom: -10px; }

        .notif-icon { color: var(--dark-text); font-size: 1.3rem; padding: 8px; transition: color 0.3s; }
        .notif-wrapper:hover .notif-icon { color: var(--primary-brown); }

        .notif-badge {
            position: absolute; top: 0px; right: 0px;
            background-color: #e74c3c; color: white;
            border-radius: 50%; padding: 2px 5px;
            font-size: 0.65rem; font-weight: bold;
            border: 2px solid var(--white-card);
            min-width: 18px; text-align: center;
        }

        /* Dropdown Notifikasi */
        .notif-content {
            display: none; position: absolute; right: -60px; /* Geser biar pas tengah */
            background-color: var(--white-card); min-width: 320px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
            z-index: 102; border-radius: 8px; margin-top: 5px; overflow: hidden;
        }
        .notif-wrapper:hover .notif-content { display: block; }

        .notif-header-title {
            padding: 12px 15px; background-color: var(--cream-bg);
            border-bottom: 1px solid var(--light-border);
            font-weight: 700; color: var(--primary-brown); font-size: 0.9rem;
            display: flex; justify-content: space-between; align-items: center;
        }

        .notif-item {
            display: block; padding: 15px; border-bottom: 1px solid #f8f8f8;
            text-decoration: none; color: var(--dark-text); transition: background 0.2s;
        }
        .notif-item:hover { background-color: #fafafa; }
        .notif-item:last-child { border-bottom: none; }

        .notif-title { font-weight: 600; font-size: 0.9rem; margin-bottom: 4px; display: block; color: var(--hover-brown); }
        .notif-msg { font-size: 0.85rem; color: #555; display: block; line-height: 1.4; }
        .notif-time { font-size: 0.75rem; color: #999; margin-top: 6px; display: block; }
        .notif-empty { padding: 30px; text-align: center; color: #999; font-size: 0.9rem; font-style: italic; }

        /* Global Styles Restored */
        .hero-text h1 { font-family: 'Playfair Display', serif; font-size: 3rem; text-align: center; }
        .hero-text p { text-align: center; font-size: 1.1rem; color: #6c757d; }
        .hero-image { width: 100%; max-height: 400px; object-fit: cover; border-radius: 12px; margin-bottom: 40px; }

        .products-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 30px; margin-top: 40px; }
        .product-card { background-color: var(--white-card); border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); text-align: center; overflow: hidden; transition: transform 0.3s, box-shadow 0.3s; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .product-card img { max-width: 100%; height: 250px; object-fit: cover; }
        .product-card .info { padding: 20px; }
        .product-card h3 { margin: 0 0 10px 0; font-size: 1.2rem; }
        .product-card p { font-size: 1.1rem; font-weight: 700; color: var(--primary-brown); margin: 0 0 15px 0; }

        .btn, .btn-detail { display: inline-block; background-color: var(--primary-brown); color: white; padding: 10px 20px; border-radius: 6px; text-decoration: none; border: none; cursor: pointer; transition: background-color 0.3s; }
        .btn:hover, .btn-detail:hover { background-color: var(--hover-brown); }

        /* Utils */
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid var(--light-border); border-radius: 6px; font-family: 'Montserrat', sans-serif; font-size: 1rem; box-sizing: border-box; }
        .dropdown-divider { height: 1px; margin: 0.5rem 0; overflow: hidden; background-color: #e9ecef; }
        .pagination-wrapper { margin-top: 30px; display: flex; justify-content: center; }
        .pagination { display: flex; padding-left: 0; list-style: none; }
        .page-item .page-link { padding: .5rem .9rem; margin-left: -1px; color: var(--primary-brown); background-color: #fff; border: 1px solid var(--light-border); text-decoration: none; }
        .page-item.active .page-link { color: #fff; background-color: var(--primary-brown); border-color: var(--primary-brown); }

        /* === 🔥 MEDIA QUERY UNTUK HP (RESPONSIVE) 🔥 === */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: column;
                height: auto; /* Biarkan tinggi menyesuaikan isi */
                padding: 15px 20px;
            }

            .navbar .brand {
                margin-bottom: 15px; /* Jarak antara logo dan menu */
                width: 100%;
                text-align: center;
            }

            .navbar .nav-links {
                width: 100%;
                justify-content: center;
                flex-wrap: wrap; /* Menu turun ke bawah kalau penuh */
                gap: 10px;
            }

            .navbar .nav-links a {
                font-size: 0.9rem; /* Ukuran font lebih kecil */
                padding: 5px 8px;
            }

            .profile-dropdown {
                margin-top: 10px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    @include('layouts.partials.navbar')
    <main>
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
