@extends('layouts.admin', ['title' => 'AdventureAja | Kategori', 'heading' => 'Kategori Produk'])

@section('content')
<section class="welcome-section"><div class="welcome-text"><p class="eyebrow">MANAJEMEN INVENTARIS</p><h2>Kelola Kategori</h2><p>Atur kelompok perlengkapan camping.</p></div></section>
<section class="category-section"><div class="section-heading"><div><h2>Data Kategori</h2><p>Jumlah kategori: {{ $categories->count() }}</p></div><a href="{{ route('admin.categories.create') }}" class="primary-button">+ Tambah Kategori</a></div>
    <div class="table-container"><table class="transaction-table"><thead><tr><th>No.</th><th>Nama</th><th>Deskripsi</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($categories as $category)
            <tr><td>{{ $loop->iteration }}</td><td>{{ $category->name }}</td><td>{{ $category->description ?: '-' }}</td><td>{{ $category->products_count }}</td><td>
                <div class="action-buttons"><a class="action-button edit-button" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">@csrf @method('DELETE')
                        <button class="action-button delete-button" type="submit">Hapus</button>
                    </form>
                </div>
            </td></tr>
        @empty
            <tr><td colspan="5">Belum ada kategori.</td></tr>
        @endforelse
    </tbody></table></div>
</section>
@endsection
