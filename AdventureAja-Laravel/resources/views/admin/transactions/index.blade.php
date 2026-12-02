@extends('layouts.admin', ['title' => 'AdventureAja | Transaksi', 'heading' => 'Transaksi Penyewaan'])

@section('content')
<section class="welcome-section"><div class="welcome-text"><p class="eyebrow">PESANAN PELANGGAN</p><h2>Kelola Transaksi</h2><p>Periksa pesanan, ketersediaan, dan status penyewaan.</p></div></section>
<section class="category-section"><div class="section-heading"><div><h2>Data Transaksi</h2><p>{{ $transactions->count() }} transaksi</p></div><a href="{{ route('admin.transactions.create') }}" class="primary-button">+ Tambah Manual</a></div>
    <div class="table-container"><table class="transaction-table"><thead><tr><th>Kode</th><th>Pelanggan</th><th>Produk</th><th>Periode Sewa</th><th>Total</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
        @forelse ($transactions as $transaction)
            <tr><td>{{ $transaction->transaction_code }}</td><td>{{ $transaction->user?->name ?? '-' }}</td><td>{{ $transaction->details->map(fn ($detail) => ($detail->product?->name ?? 'Produk dihapus').' × '.$detail->quantity)->join(', ') }}</td><td>{{ $transaction->rental_start_date->format('d-m-Y') }} – {{ $transaction->rental_end_date->format('d-m-Y') }}</td><td>Rp{{ number_format((float) $transaction->total_amount, 0, ',', '.') }}</td>
                <td><form method="POST" action="{{ route('admin.transactions.status', $transaction) }}">@csrf @method('PATCH')<select name="status" onchange="this.form.submit()"><option value="pending" @selected($transaction->status === 'pending')>Menunggu</option><option value="active" @selected($transaction->status === 'active')>Aktif</option><option value="completed" @selected($transaction->status === 'completed')>Selesai</option><option value="cancelled" @selected($transaction->status === 'cancelled')>Dibatalkan</option></select></form></td>
                <td><form method="POST" action="{{ route('admin.transactions.destroy', $transaction) }}" onsubmit="return confirm('Hapus transaksi ini?')">@csrf @method('DELETE')<button class="action-button delete-button" type="submit">Hapus</button></form></td></tr>
        @empty
            <tr><td colspan="7">Belum ada transaksi.</td></tr>
        @endforelse
    </tbody></table></div>
</section>
@endsection
