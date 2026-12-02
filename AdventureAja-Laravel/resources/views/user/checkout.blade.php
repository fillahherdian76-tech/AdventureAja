@extends('layouts.user', ['title' => 'AdventureAja | Checkout'])

@push('styles')<link rel="stylesheet" href="{{ asset('css/checkout.css') }}">@endpush

@section('body')
<div class="checkout-container">
    <div class="checkout-header"><a href="{{ route('user.dashboard') }}">← Kembali ke Dashboard</a><h1>Checkout Penyewaan</h1><p>Pilih perlengkapan camping dan periode sewa.</p></div>
    <div class="checkout-card">
        @if ($errors->any())<div class="message error">{{ $errors->first() }}</div>@endif
        @if ($products->isEmpty())<div class="empty">Belum ada produk dengan stok tersedia. Silakan hubungi administrator.</div>
        @else
            <form method="POST" action="{{ route('user.checkout.store') }}">@csrf
                <div class="form-group"><label for="product_id">Pilih Perlengkapan</label><select name="product_id" id="product_id" required><option value="">-- Pilih Produk --</option>@foreach ($products as $product)<option value="{{ $product->id }}" data-price="{{ $product->price_per_day }}" data-stock="{{ $product->stock }}" @selected(old('product_id', $selectedProductId) == $product->id)>{{ $product->name }} - Rp{{ number_format((float) $product->price_per_day, 0, ',', '.') }}/hari (Stok: {{ $product->stock }})</option>@endforeach</select></div>
                <div class="product-info" id="productInfo">Pilih produk untuk melihat informasi harga dan stok.</div>
                <div class="form-group"><label for="quantity">Jumlah Barang</label><input type="number" name="quantity" id="quantity" min="1" value="{{ old('quantity', 1) }}" required></div>
                <div class="form-grid"><div class="form-group"><label for="rental_start_date">Tanggal Mulai Sewa</label><input type="date" name="rental_start_date" id="rental_start_date" min="{{ now()->toDateString() }}" value="{{ old('rental_start_date') }}" required></div><div class="form-group"><label for="rental_end_date">Tanggal Pengembalian</label><input type="date" name="rental_end_date" id="rental_end_date" min="{{ now()->toDateString() }}" value="{{ old('rental_end_date') }}" required></div></div>
                <div class="total-box"><p>Estimasi Total Biaya</p><h2 id="totalDisplay">Rp 0</h2><small id="durationDisplay">Durasi: 0 hari</small></div><button type="submit" class="btn-submit">Buat Pesanan</button>
            </form>
        @endif
    </div>
</div>
<script>
const productSelect = document.getElementById('product_id');
const quantityInput = document.getElementById('quantity');
const startInput = document.getElementById('rental_start_date');
const endInput = document.getElementById('rental_end_date');
const totalDisplay = document.getElementById('totalDisplay');
const durationDisplay = document.getElementById('durationDisplay');
const productInfo = document.getElementById('productInfo');
function updateEstimate() {
    if (!productSelect || !totalDisplay) return;
    const option = productSelect.options[productSelect.selectedIndex];
    const price = Number(option?.dataset.price || 0);
    const stock = Number(option?.dataset.stock || 0);
    const quantity = Math.max(1, Number(quantityInput.value || 1));
    const start = startInput.value ? new Date(startInput.value + 'T00:00:00') : null;
    const end = endInput.value ? new Date(endInput.value + 'T00:00:00') : null;
    const days = start && end ? Math.max(1, Math.floor((end - start) / 86400000)) : 0;
    totalDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(price * quantity * days);
    durationDisplay.textContent = 'Durasi: ' + days + ' hari';
    productInfo.textContent = option?.value ? `Stok tersedia: ${stock} · Harga: Rp ${new Intl.NumberFormat('id-ID').format(price)} per hari` : 'Pilih produk untuk melihat informasi harga dan stok.';
    quantityInput.max = stock || '';
}
[productSelect, quantityInput, startInput, endInput].forEach((element) => element?.addEventListener('change', updateEstimate));
quantityInput?.addEventListener('input', updateEstimate);
updateEstimate();
</script>
@endsection
