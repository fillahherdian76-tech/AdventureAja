<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Admin | AdventureAja' }}</title>
    <link rel="icon" href="{{ asset('assets/AdventureAja.png') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css">
    @stack('styles')
</head>
<body>
<div class="dashboard">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo"><h2>Adventure<span>Aja</span></h2><p>ADMIN PANEL</p></div>
        <nav class="sidebar-nav">
            <p class="menu-label">MENU UTAMA</p>
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="nav-icon">&#8962;</span><span>Dashboard</span></a>
            <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"><span class="nav-icon">&#9638;</span><span>Kategori</span></a>
            <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}"><span class="nav-icon">&#9635;</span><span>Produk</span></a>
            <a href="{{ route('admin.transactions.index') }}" class="nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}"><span class="nav-icon">&#128203;</span><span>Transaksi</span></a>
        </nav>
        <div class="sidebar-bottom">
            <div class="admin-avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</div>
            <div class="admin-info"><h4>{{ auth()->user()->name }}</h4><p>Administrator</p>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="admin-logout" type="submit">Keluar</button></form>
            </div>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div class="topbar-left"><button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Buka atau tutup sidebar" aria-controls="sidebar" aria-expanded="true">&#9776;</button>
                <div class="page-heading"><p class="breadcrumb">AdventureAja / Admin</p><h1>{{ $heading ?? 'Dashboard' }}</h1></div>
            </div>
            <div class="topbar-info"><div class="status-indicator"></div><span>Admin Panel</span></div>
        </header>
        @if (session('success'))<p class="form-note" role="status">{{ session('success') }}</p>@endif
        @if (session('error'))<p class="form-note" role="alert">{{ session('error') }}</p>@endif
        @if ($errors->any())<div class="form-note" role="alert">{{ $errors->first() }}</div>@endif
        @yield('content')
        <footer class="dashboard-footer"><p>&copy; {{ date('Y') }} AdventureAja.</p></footer>
    </main>
</div>
<script src="{{ asset('js/script.js') }}"></script>
@stack('scripts')
</body>
</html>
