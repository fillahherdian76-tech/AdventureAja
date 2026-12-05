<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Produk AdventureAja</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1f2933; font-size: 11px; }
        h1 { margin: 0 0 4px; text-align: center; font-size: 20px; }
        .subtitle, .printed-at { text-align: center; color: #52616b; }
        .summary { margin: 22px 0 10px; }
        table { width: 100%; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th { background: #172b3b; color: #fff; text-align: left; }
        th, td { border: 1px solid #cbd2d9; padding: 7px 8px; }
        td.number, th.number { text-align: center; }
        td.price, th.price { text-align: right; }
        .printed-at { margin-top: 18px; text-align: right; font-size: 9px; }
    </style>
</head>
<body>
    <h1>LAPORAN DATA PRODUK</h1>
    <p class="subtitle">AdventureAja — Perlengkapan Camping</p>
    <p class="summary">Jumlah produk: {{ $products->count() }}</p>

    <table>
        <thead>
            <tr>
                <th class="number" style="width: 5%">No.</th>
                <th style="width: 27%">Nama Produk</th>
                <th style="width: 22%">Kategori</th>
                <th class="price" style="width: 18%">Harga/Hari</th>
                <th class="number" style="width: 12%">Stok</th>
                <th style="width: 16%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td class="number">{{ $loop->iteration }}</td>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category?->name ?? '-' }}</td>
                    <td class="price">Rp{{ number_format((float) $product->price_per_day, 0, ',', '.') }}</td>
                    <td class="number">{{ $product->stock }}</td>
                    <td>{{ $product->status === 'active' ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada data produk.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="printed-at">Dicetak pada: {{ $printedAt->format('d-m-Y H:i') }}</p>
</body>
</html>
