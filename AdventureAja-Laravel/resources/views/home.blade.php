@extends('layouts.user', ['title' => 'AdventureAja | Temani Petualanganmu'])

@section('body')
<header class="navbar">
    <a href="{{ route('home') }}" class="logo">Adventure<span>Aja</span></a>
    <nav class="nav-menu"><a class="nav-link active" href="{{ route('home') }}">Home</a><a class="nav-link" href="#katalog">Katalog Camping</a><a class="nav-link" href="#tentang">Tentang Kami</a></nav>
    <div class="nav-actions">
        @auth
            <a class="btn-login" href="{{ auth()->user()->role === 'admin' ? route('admin.dashboard') : route('user.dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn-register" type="submit">Keluar</button></form>
        @else
            <a class="btn-login" href="{{ route('login') }}">Masuk</a><a class="btn-register" href="{{ route('register') }}">Daftar</a>
        @endauth
    </div>
</header>
<main>
    <section class="hero">
        <div class="hero-content"><span class="hero-label"><i class="bx bx-compass"></i> EXPLORE THE OUTDOORS</span>
            <h1>Malang Mbois Ilakes Bareng AdventureAja.</h1>
            <p>Mulai petualanganmu tanpa ribet. Sewa perlengkapan camping berkualitas untuk perjalanan menjelajahi alam.</p>
            <div class="hero-buttons"><a href="#katalog" class="btn-primary">Jelajahi Katalog <i class="bx bx-right-arrow-alt"></i></a><a href="#tentang" class="btn-outline">Kenali Kami</a></div>
            <div class="hero-features"><div class="feature-item"><i class="bx bx-check-circle"></i><span>Praktis dan Mudah</span></div><div class="feature-item"><i class="bx bx-check-circle"></i><span>Peralatan Berkualitas</span></div></div>
        </div>
        <div class="hero-image"><img src="{{ asset('assets/backgrounddashboard.jpg') }}" alt="Pemandangan alam"><div class="image-badge"><i class="bx bx-leaf"></i><div><strong>Start Your Adventure</strong><span>Alam menunggu untuk dijelajahi</span></div></div></div>
    </section>
    <section class="catalog-section" id="katalog">
        <div class="section-heading"><div><span class="section-label">PERLENGKAPAN PILIHAN</span><h2>Siapkan Petualanganmu</h2><p>Temukan perlengkapan untuk perjalanan yang lebih nyaman.</p></div></div>
        <div class="catalog-grid">
            @forelse ($products as $product)
                <article class="product-card"><div class="product-image"><img src="{{ $product->image_url }}" alt="{{ $product->name }}"><span class="product-tag">TERSEDIA {{ $product->stock }}</span></div>
                    <div class="product-info"><span class="product-category">{{ $product->category?->name ?? 'Perlengkapan Camping' }}</span><h3>{{ $product->name }}</h3><p>{{ $product->description }}</p>
                        <div class="product-bottom"><p><strong>Rp{{ number_format((float) $product->price_per_day, 0, ',', '.') }}</strong><span>/ hari</span></p>
                            <a class="product-button" href="{{ auth()->check() && auth()->user()->role === 'user' ? route('user.checkout', ['product_id' => $product->id]) : route('login') }}" aria-label="Sewa {{ $product->name }}"><i class="bx bx-plus"></i></a>
                        </div>
                    </div>
                </article>
            @empty
                <p>Belum ada produk yang tersedia.</p>
            @endforelse
        </div>
    </section>
    <section class="about-section" id="tentang"><span class="section-label">TENTANG KAMI</span><h2>Petualangan jadi lebih mudah</h2><p>AdventureAja menyediakan perlengkapan camping untuk menemani perjalananmu menjelajahi alam.</p></section>
</main>
<footer class="footer"><a href="{{ route('home') }}" class="logo">Adventure<span>Aja</span></a><p>&copy; {{ date('Y') }} AdventureAja</p></footer>
@endsection
