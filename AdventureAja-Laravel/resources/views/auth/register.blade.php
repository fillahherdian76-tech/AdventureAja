@extends('layouts.user', ['title' => 'Daftar Akun | AdventureAja'])

@push('styles')<link rel="stylesheet" href="{{ asset('css/register.css') }}">@endpush

@section('body')
<main class="register-wrapper">
    <a href="{{ route('home') }}" class="brand">Adventure<span>Aja</span></a>
    <section class="register-card">
        <h1>Buat Akun Baru</h1><p class="subtitle">Bergabunglah dengan AdventureAja dan persiapkan petualanganmu!</p>
        @if ($errors->any())<div class="message error" role="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
        <form id="registerForm" method="POST" action="{{ route('register.store') }}">@csrf
            <div class="form-group"><label for="name">Nama Lengkap</label><div class="input-wrap"><i class="bx bx-user"></i><input type="text" id="name" name="name" placeholder="Masukkan nama lengkap" autocomplete="name" minlength="3" value="{{ old('name') }}" required></div></div>
            <div class="form-group"><label for="email">Email</label><div class="input-wrap"><i class="bx bx-envelope"></i><input type="email" id="email" name="email" placeholder="nama@email.com" autocomplete="email" value="{{ old('email') }}" required></div></div>
            <div class="form-group"><label for="password">Password</label><div class="input-wrap"><i class="bx bx-lock-alt"></i><input type="password" id="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required></div></div>
            <div class="form-group"><label for="password_confirmation">Konfirmasi Password</label><div class="input-wrap"><i class="bx bx-lock"></i><input type="password" id="password_confirmation" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" minlength="8" required></div></div>
            <button type="submit" class="submit-btn">Daftar Sekarang <i class="bx bx-right-arrow-alt"></i></button>
        </form>
        <p class="login-text">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
        <a href="{{ route('home') }}" class="back-link"><i class="bx bx-arrow-back"></i> Kembali ke Beranda</a>
    </section>
</main>
@endsection
