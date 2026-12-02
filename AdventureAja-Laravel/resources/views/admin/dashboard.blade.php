@extends('layouts.admin', ['title' => 'AdventureAja | Dashboard Admin', 'heading' => 'Dashboard Admin'])

@section('content')
<section class="welcome-section"><div class="welcome-text"><p class="eyebrow">ADMINISTRATOR</p><h2>Selamat datang, {{ auth()->user()->name }}</h2><p>Pantau inventaris dan pesanan AdventureAja dari satu tempat.</p></div></section>
<section class="statistics-section"><div class="statistics-grid">
    @foreach ([['Kategori', $totalCategories, 'Kelola kategori'], ['Produk', $totalProducts, 'Kelola inventaris'], ['Transaksi', $totalTransactions, 'Semua pesanan'], ['Perlu diproses', $totalProcess, 'Pesanan menunggu atau berjalan']] as [$label, $value, $description])
        <article class="stat-card"><div class="stat-card-top"><span class="stat-label">{{ $label }}</span><span class="stat-tag">AdventureAja</span></div><h3>{{ $value }}</h3><p class="stat-description">{{ $description }}</p></article>
    @endforeach
</div></section>
<section class="category-section"><div class="section-heading"><div><h2>Transaksi Terbaru</h2><p>Pesanan pelanggan terkini.</p></div><a class="text-link" href="{{ route('admin.transactions.index') }}">Lihat semua</a></div>
    <div class="table-container"><table class="transaction-table"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Produk</th><th>Tanggal Sewa</th><th>Total</th><th>Status</th></tr></thead><tbody>
        @forelse ($latestTransactions as $transaction)
            <tr><td>{{ $transaction->transaction_code }}</td><td>{{ $transaction->user?->name ?? '-' }}</td><td>{{ $transaction->details->map(fn ($detail) => $detail->product?->name)->filter()->join(', ') }}</td><td>{{ $transaction->rental_start_date->format('d-m-Y') }}</td><td>Rp{{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td><td>{{ ucfirst($transaction->status) }}</td></tr>
        @empty
            <tr><td colspan="6">Belum ada transaksi.</td></tr>
        @endforelse
    </tbody></table></div>
</section>
@endsection
