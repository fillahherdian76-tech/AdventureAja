@extends('layouts.user', ['title' => 'Login | AdventureAja'])

@push('styles')<link rel="stylesheet" href="{{ asset('css/auth.css') }}">@endpush

@section('body')
<main class="login-wrapper">
    <a href="{{ route('home') }}" class="brand">Adventure<span>Aja</span></a>
    <section class="login-card">
        <h1>Selamat Datang!</h1><p class="subtitle">Masuk ke akun AdventureAja untuk melanjutkan petualanganmu.</p>
        @if (session('success'))<div class="message success" role="status">{{ session('success') }}</div>@endif
        @if ($errors->any())<div class="message error" role="alert">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('login.store') }}">@csrf
            <div class="form-group"><label for="email">Email</label><div class="input-wrap"><i class="bx bx-envelope"></i><input type="email" id="email" name="email" placeholder="nama@email.com" autocomplete="email" value="{{ old('email') }}" required></div></div>
            <div class="form-group"><label for="password">Password</label><div class="input-wrap"><i class="bx bx-lock-alt"></i><input type="password" id="password" name="password" placeholder="Masukkan password" autocomplete="current-password" required><i class="bx bx-show toggle-password" id="togglePassword" role="button" tabindex="0" aria-label="Tampilkan password"></i></div></div>
            <button type="submit" class="submit-btn">Masuk <i class="bx bx-right-arrow-alt"></i></button>
        </form>
        <p class="register-text">Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a></p>
        <a href="{{ route('home') }}" class="back-link"><i class="bx bx-arrow-back"></i> Kembali ke Beranda</a>
    </section>
</main>
@push('scripts')<script>
const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('password');
togglePassword?.addEventListener('click', () => { passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password'; });
</script>@endpush
@endsection
