@extends('layouts.admin', ['title' => 'AdventureAja | Produk', 'heading' => 'Produk Perlengkapan'])

@section('content')
<section class="welcome-section"><div class="welcome-text"><p class="eyebrow">MANAJEMEN INVENTARIS</p><h2>Kelola Produk Camping</h2><p>Tambahkan, edit, dan hapus perlengkapan camping AdventureAja.</p></div></section>
<section class="category-section">
    <div class="section-heading"><div><h2>Data Produk</h2><p>Jumlah produk: {{ $products->count() }}</p></div>
        <a href="{{ route('admin.products.create') }}" class="primary-button">+ Tambah Produk</a>
        <a href="{{ route('admin.products.report') }}" class="primary-button" target="_blank">Cetak PDF</a>
    </div>
    <div class="table-container"><table class="transaction-table"><thead><tr><th>No.</th><th>Nama Produk</th><th>Kategori</th><th>Harga/Hari</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($products as $product)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $product->name }}</td><td>{{ $product->category?->name ?? '-' }}</td><td>Rp{{ number_format((float) $product->price_per_day, 0, ',', '.') }}</td><td>{{ $product->stock }}</td><td>{{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}</td>
                <td><div class="action-buttons"><a class="action-button edit-button" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">@csrf @method('DELETE')<button class="action-button delete-button" type="submit">Hapus</button></form>
                </div></td></tr>
        @empty
            <tr><td colspan="7">Belum ada produk.</td></tr>
        @endforelse
        </tbody>
    </table></div><div class="table-footer"><p>Menampilkan {{ $products->count() }} produk.</p></div>
</section>
@endsection
