@extends('layouts.user', ['title' => 'Dashboard User | AdventureAja'])

@push('styles')<link rel="stylesheet" href="{{ asset('css/user-dashboard.css') }}">@endpush

@section('body')
<aside class="sidebar" id="userDashboardSidebar"><a href="{{ route('user.dashboard') }}" class="logo">Adventure<span>Aja</span></a><p class="nav-label">MENU PENGGUNA</p>
    <a href="#dashboard" class="nav-link active"><i class="bx bx-grid-alt"></i><span>Dashboard</span></a><a href="#katalog" class="nav-link"><i class="bx bx-backpack"></i><span>Katalog Camping</span></a><a href="#pesanan" class="nav-link"><i class="bx bx-receipt"></i><span>Pesanan Saya</span></a><a href="#profil" class="nav-link"><i class="bx bx-user"></i><span>Profil Saya</span></a>
    <div class="sidebar-bottom"><form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-link" type="submit"><i class="bx bx-log-out"></i><span>Keluar</span></button></form></div>
</aside>
<div class="main">
    <header class="topbar"><div class="topbar-start"><button class="sidebar-toggle" type="button" aria-label="Buka menu"><i class="bx bx-menu"></i></button><div><h2>Dashboard Pengguna</h2><p>Selamat datang kembali di AdventureAja.</p></div></div><div class="account"><span class="avatar"><i class="bx bx-user"></i></span><div><strong>{{ $user->name }}</strong><small>{{ $user->email }}</small></div></div></header>
    @if (session('success'))<div class="content-card profile-description">{{ session('success') }}</div>@endif
    <section id="dashboard" class="hero"><div><span class="eyebrow">ADVENTURE STARTS HERE</span><h1>Hai, {{ $user->name }}!</h1><p>Siapkan petualangan berikutnya dengan perlengkapan camping pilihan.</p><a class="primary-btn" href="#katalog">Jelajahi Katalog <i class="bx bx-right-arrow-alt"></i></a></div><i class="bx bx-compass hero-icon"></i></section>
    <section class="stats"><article class="stat-card"><div class="stat-top"><span>Total Pesanan</span><i class="bx bx-receipt"></i></div><div class="stat-number">{{ $totalOrders }}</div><p class="stat-desc">Semua transaksi akunmu</p></article><article class="stat-card"><div class="stat-top"><span>Dalam Proses</span><i class="bx bx-time-five"></i></div><div class="stat-number">{{ $processingOrders }}</div><p class="stat-desc">Menunggu konfirmasi atau aktif</p></article><article class="stat-card"><div class="stat-top"><span>Selesai</span><i class="bx bx-check-circle"></i></div><div class="stat-number">{{ $completedOrders }}</div><p class="stat-desc">Pesanan yang selesai</p></article></section>
    <section class="content-card" id="pesanan"><div class="card-heading"><h3>Pesanan Saya</h3><a href="#katalog">Lihat Katalog</a></div>
        @forelse ($orders as $order)
            <article class="order-item"><span class="order-icon"><i class="bx bx-receipt"></i></span><div class="order-info"><strong>{{ $order->transaction_code }}</strong><p>{{ $order->details->map(fn ($detail) => ($detail->product?->name ?? 'Produk').' × '.$detail->quantity)->join(', ') }}<br>{{ $order->rental_start_date->format('d-m-Y') }} – {{ $order->rental_end_date->format('d-m-Y') }} · Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}</p></div><span class="status {{ $order->status }}">{{ ['pending' => 'Menunggu Konfirmasi', 'active' => 'Sedang Diproses', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'][$order->status] ?? ucfirst($order->status) }}</span></article>
        @empty
            <div class="empty-state"><i class="bx bx-receipt"></i>Belum ada pesanan. Yuk, mulai pilih perlengkapan camping!</div>
        @endforelse
    </section>
    <section class="catalog-page" id="katalog"><div class="catalog-heading"><div><span class="eyebrow">PERLENGKAPAN PILIHAN</span><h2>Katalog Camping</h2><p>Pilih perlengkapan untuk perjalananmu.</p></div><span class="catalog-count">{{ $products->count() }} produk tersedia</span></div>
        <div class="catalog-grid">
            @forelse ($products as $product)
                <article class="catalog-product"><img src="{{ $product->image_url }}" alt="{{ $product->name }}"><div class="catalog-product-info"><span>{{ $product->category?->name ?? 'Perlengkapan' }}</span><h3>{{ $product->name }}</h3><p>Rp{{ number_format((float) $product->price_per_day, 0, ',', '.') }} <small>/ hari</small></p><p class="catalog-stock">Stok: {{ $product->stock }}</p><a href="{{ route('user.checkout', ['product_id' => $product->id]) }}" class="catalog-button"><i class="bx bx-cart"></i> Sewa Sekarang</a></div></article>
            @empty
                <p class="empty-state">Belum ada produk dengan stok tersedia.</p>
            @endforelse
        </div>
    </section>
    <section class="content-card" id="profil"><div class="card-heading"><h3>Profil Saya</h3></div><div class="profile-description"><strong>{{ $user->name }}</strong><br>{{ $user->email }}<br>{{ $user->phone ?: 'Nomor telepon belum diisi' }}<br>{{ $user->address ?: 'Alamat belum diisi' }}</div></section>
    <footer class="footer">&copy; {{ date('Y') }} AdventureAja</footer>
</div>
@push('scripts')<script>
document.querySelector('.sidebar-toggle')?.addEventListener('click', () => {
    document.body.classList.toggle(window.innerWidth <= 650 ? 'menu-open' : 'sidebar-collapsed');
});
</script>@endpush
@endsection
