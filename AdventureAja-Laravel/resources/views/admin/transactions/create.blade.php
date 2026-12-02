@extends('layouts.admin', ['title' => 'AdventureAja | Tambah Transaksi', 'heading' => 'Tambah Transaksi'])

@section('content')
<section class="form-intro"><p class="eyebrow">PESANAN PELANGGAN</p><h2>Buat Transaksi Manual</h2><p>Pilih pengguna, produk, dan periode sewa.</p></section>
<section class="form-card"><div class="form-card-heading"><div class="form-heading-icon">&#128203;</div><div><h2>Detail Penyewaan</h2><p>Stok akan diperiksa untuk tanggal yang dipilih.</p></div></div>
    <form method="POST" action="{{ route('admin.transactions.store') }}">@csrf
        <div class="form-group"><label for="user_id">Pengguna *</label><select id="user_id" name="user_id" required><option value="">Pilih pengguna</option>@foreach ($users as $user)<option value="{{ $user->id }}" @selected(old('user_id') == $user->id)>{{ $user->name }} — {{ $user->email }}</option>@endforeach</select>@error('user_id')<small>{{ $message }}</small>@enderror</div>
        <div class="form-group"><label for="product_id">Produk *</label><select id="product_id" name="product_id" required><option value="">Pilih produk</option>@foreach ($products as $product)<option value="{{ $product->id }}" @selected(old('product_id') == $product->id)>{{ $product->name }} — Rp{{ number_format((float) $product->price_per_day, 0, ',', '.') }}/hari (stok {{ $product->stock }})</option>@endforeach</select>@error('product_id')<small>{{ $message }}</small>@enderror</div>
        <div class="form-group"><label for="quantity">Jumlah *</label><input type="number" id="quantity" name="quantity" min="1" value="{{ old('quantity', 1) }}" required>@error('quantity')<small>{{ $message }}</small>@enderror</div>
        <div class="form-group"><label for="rental_start_date">Tanggal mulai *</label><input type="date" id="rental_start_date" name="rental_start_date" min="{{ now()->toDateString() }}" value="{{ old('rental_start_date') }}" required></div>
        <div class="form-group"><label for="rental_end_date">Tanggal selesai *</label><input type="date" id="rental_end_date" name="rental_end_date" min="{{ now()->toDateString() }}" value="{{ old('rental_end_date') }}" required></div>
        <div class="form-actions"><a href="{{ route('admin.transactions.index') }}" class="secondary-button">Batal</a><button type="submit" class="primary-button form-submit">Simpan Transaksi</button></div>
    </form>
</section>
@endsection
