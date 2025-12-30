<nav class="navbar">
    <div class="brand">
        <a href="{{ route('home') }}" style="display: flex; align-items: center; gap: 10px; text-decoration: none; color: inherit;">
            <img src="{{ asset('images/logo cinnamon.jpg') }}" alt="Logo" style="height: 40px; width: auto;">
            <span>Cinnamon Handmade</span>
        </a>
    </div>

    <div class="nav-links">
        <a href="{{ route('home') }}" class="nav-link">Home</a>
        <a href="{{ route('products.index') }}" class="nav-link">Katalog</a>
        <a href="{{ route('builder.index') }}" class="nav-link">Custom Order</a>
        <a href="{{ route('gallery.index') }}" class="nav-link">Galeri Cerita</a>
        <a href="{{ route('cart.index') }}" class="nav-link">
            Keranjang
            @if(session('cart') || (Auth::check() && Auth::user()->carts()->count() > 0) )
                <span class="cart-count">
                    {{ session('cart') ? count(session('cart')) : Auth::user()->carts()->count() }}
                </span>
            @endif
        </a>

        @guest
            <a href="{{ route('login') }}" class="nav-link">Login</a>
            <a href="{{ route('register') }}" class="nav-link">Register</a>
        @else
            {{-- ================================================= --}}
            {{-- 🔥 FITUR NOTIFIKASI (CUSTOMER) 🔥                 --}}
            {{-- ================================================= --}}
            <div class="notif-wrapper">
                <i class="fas fa-bell notif-icon"></i>

                {{-- Angka Badge Merah --}}
                @if(Auth::user()->unreadNotifications->count() > 0)
                    <span class="notif-badge">
                        {{ Auth::user()->unreadNotifications->count() }}
                    </span>
                @endif

                {{-- Isi Dropdown Notifikasi --}}
                <div class="notif-content">
                    <div class="notif-header-title">
                        <span>Notifikasi</span>
                        @if(Auth::user()->unreadNotifications->count() > 0)
                            <span style="font-size: 0.7rem; background: rgba(160, 120, 85, 0.1); padding: 2px 6px; border-radius: 4px;">
                                {{ Auth::user()->unreadNotifications->count() }} Baru
                            </span>
                        @endif
                    </div>

                    @forelse(Auth::user()->unreadNotifications->take(5) as $notification)
                        {{-- Link spesial dengan mark_read agar notif hilang saat diklik --}}
                        <a href="{{ $notification->data['link'] ?? '#' }}?mark_read={{ $notification->id }}" class="notif-item">
                            <span class="notif-title">
                                {{-- Ikon Status Biar Cantik --}}
                                @if(Str::contains($notification->data['message'], 'diproses')) 📦
                                @elseif(Str::contains($notification->data['message'], 'dikirim')) 🚚
                                @elseif(Str::contains($notification->data['message'], 'selesai')) ⭐
                                @elseif(Str::contains($notification->data['message'], 'dibatalkan')) ❌
                                @else 🔔 @endif

                                {{-- Judul Status (Bisa disesuaikan) --}}
                                @if(Str::contains($notification->data['message'], 'diproses')) Diproses
                                @elseif(Str::contains($notification->data['message'], 'dikirim')) Dikirim
                                @elseif(Str::contains($notification->data['message'], 'selesai')) Selesai
                                @else Update @endif
                            </span>
                            <span class="notif-msg">{{ $notification->data['message'] }}</span>
                            <span class="notif-time">{{ $notification->created_at->diffForHumans() }}</span>
                        </a>
                    @empty
                        <div class="notif-empty">Belum ada notifikasi baru</div>
                    @endforelse
                </div>
            </div>
            {{-- ================================================= --}}

            {{-- Profil Dropdown --}}
            <div class="profile-dropdown">
                <button class="profile-button">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=A07855&color=fff" alt="Avatar">
                    <span>{{ Auth::user()->name }}</span>
                </button>
                <div class="dropdown-content">
                    <div class="dropdown-header">
                        <strong>{{ Auth::user()->name }}</strong>
                        <small>{{ Auth::user()->email }}</small>
                    </div>
                    <a href="{{ route('orders.index') }}">Pesanan Saya</a>

                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('admin.orders.index') }}" style="color: #A07855; font-weight: bold;">Masuk Admin Panel</a>
                    @endif

                    <div class="dropdown-divider"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="logout-button">Keluar</button>
                    </form>
                </div>
            </div>
        @endguest
    </div>
</nav>
