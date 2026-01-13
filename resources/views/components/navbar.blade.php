<header>
    <nav class="navbar">
        <div class="nav-container">
            <a href="{{ route('welcome') }}" class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="SIPGAR Logo" height="40">
            </a>
            
            <div class="nav-links">
                @auth
                    @php $user = auth()->user(); @endphp
                    
                    @if($user->isPenyediaWisata())
                        <a href="{{ route('penyediaWisata.dashboard') }}" class="nav-link {{ request()->routeIs('penyediaWisata.dashboard') ? 'active' : '' }}">
                            📊 Dashboard
                        </a>
                        <a href="{{ route('penyediaWisata.manage.index') }}" class="nav-link {{ request()->routeIs('penyediaWisata.manage.*') ? 'active' : '' }}">
                            🏞️ Kelola Wisata
                        </a>
                        <a href="{{ route('penyediaWisata.manage.index') }}" class="nav-link {{ request()->routeIs('penyediaWisata.manage.*') ? 'active' : '' }}">
                            📋 Pesanan
                            @php
                                $penyediaWisataOrderCount = \App\Models\Pesanan::where('status', 'paid')->count();
                            @endphp
                            @if($penyediaWisataOrderCount > 0)
                                <span class="nav-badge">{{ $penyediaWisataOrderCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('penyediaWisata.reviews.index') }}" class="nav-link {{ request()->routeIs('penyediaWisata.reviews.*') ? 'active' : '' }}">
                            ⭐ Ulasan
                        </a>
                        <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            👤 Akun
                        </a>
                    @elseif($user->isPenyediaPenginapan())
                        <a href="{{ route('penyediaPenginapan.dashboard') }}" class="nav-link {{ request()->routeIs('penyediaPenginapan.dashboard') ? 'active' : '' }}">
                            📊 Dashboard
                        </a>
                        <a href="{{ route('penyediaPenginapan.manage.index') }}" class="nav-link {{ request()->routeIs('penyediaPenginapan.manage.*') ? 'active' : '' }}">
                            🏞️ Kelola Penginapan
                        </a>
                        <a href="{{ route('penyediaPenginapan.manage.index') }}" class="nav-link {{ request()->routeIs('penyediaPenginapan.manage.*') ? 'active' : '' }}">
                            📋 Pesanan
                            @php
                                $penyediaPenginapanOrderCount = \App\Models\Pesanan::where('status', 'paid')->count();
                            @endphp
                            @if($penyediaPenginapanOrderCount > 0)
                                <span class="nav-badge">{{ $penyediaPenginapanOrderCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('penyediaPenginapan.reviews.index') }}" class="nav-link {{ request()->routeIs('penyediaWisata.reviews.*') ? 'active' : '' }}">
                            ⭐ Ulasan
                        </a>
                        <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            👤 Akun
                        </a>
                    @elseif($user->is())
                        <a href="{{ route('kurir.dashboard') }}" class="nav-link {{ request()->routeIs('kurir.dashboard') ? 'active' : '' }}">
                            📊 Dashboard
                        </a>
                        <a href="{{ route('kurir.deliveries.index') }}" class="nav-link {{ request()->routeIs('kurir.deliveries.index') || request()->routeIs('kurir.deliveries.show') ? 'active' : '' }}">
                            🚚 Pengiriman
                            @php
                                $kurirDeliveryCount = \App\Models\Order::where('kurir_id', auth()->id())->whereIn('status', ['ready_pickup', 'shipped'])->count();
                            @endphp
                            @if($kurirDeliveryCount > 0)
                                <span class="nav-badge">{{ $kurirDeliveryCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('kurir.returns.index') }}" class="nav-link {{ request()->routeIs('kurir.returns.*') ? 'active' : '' }}">
                            🔄 Return
                            @php
                                // Count: pickup/delivering (return flow) + replacement_shipping (replacement flow)
                                $kurirReturnCount = \App\Models\ProductReturn::where(function($q) {
                                    $q->where('kurir_id', auth()->id())->whereIn('status', ['pickup', 'delivering']);
                                })->orWhere(function($q) {
                                    $q->where('replacement_kurir_id', auth()->id())->where('status', 'replacement_shipping');
                                })->count();
                            @endphp
                            @if($kurirReturnCount > 0)
                                <span class="nav-badge">{{ $kurirReturnCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('kurir.deliveries.history') }}" class="nav-link {{ request()->routeIs('kurir.deliveries.history') ? 'active' : '' }}">
                            📜 Riwayat
                        </a>
                        <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            👤 Akun
                        </a>
                    @else
                        <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                            🏠 Beranda
                        </a>
                        <a href="{{ route('shop.index') }}" class="nav-link {{ request()->routeIs('shop.*') ? 'active' : '' }}">
                            🛍️ Belanja
                        </a>
                        <a href="{{ route('cart.index') }}" class="nav-link {{ request()->routeIs('cart.*') ? 'active' : '' }}">
                            🛒 Keranjang
                            @php
                                $cartCount = \App\Models\Cart::where('user_id', auth()->id())->count();
                            @endphp
                            @if($cartCount > 0)
                                <span class="nav-badge">{{ $cartCount }}</span>
                            @endif
                        </a>
                        <a href="{{ route('pembeli.orders.index') }}" class="nav-link {{ request()->routeIs('pembeli.orders.*') ? 'active' : '' }}">
                            📦 Pesanan
                            @php
                                // Count active orders (not completed/cancelled)
                                $orderCount = \App\Models\Order::where('user_id', auth()->id())
                                    ->whereNotIn('status', ['completed', 'cancelled'])
                                    ->count();
                                // Count returns needing buyer confirmation (replacement_delivered or refund_sent)
                                $returnCount = \App\Models\ProductReturn::where('user_id', auth()->id())
                                    ->whereIn('status', ['replacement_delivered', 'refund_sent'])
                                    ->count();
                                $totalNotif = $orderCount + $returnCount;
                            @endphp
                            @if($totalNotif > 0)
                                <span class="nav-badge">{{ $totalNotif }}</span>
                            @endif
                        </a>
                        <a href="{{ route('profile.index') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                            👤 Akun
                        </a>
                    @endif
                    
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-outline btn-sm">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>
</header>
