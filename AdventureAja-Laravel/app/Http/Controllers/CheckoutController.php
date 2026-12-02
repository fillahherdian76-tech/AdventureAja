<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function create(Request $request): View
    {
        return view('user.checkout', [
            'products' => Product::where('status', 'active')->where('stock', '>', 0)->orderBy('name')->get(),
            'selectedProductId' => $request->integer('product_id'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'rental_start_date' => ['required', 'date', 'after_or_equal:today'],
            'rental_end_date' => ['required', 'date', 'after_or_equal:rental_start_date'],
        ]);

        $transaction = DB::transaction(function () use ($request, $data): Transaction {
            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();

            if ($product->status !== 'active') {
                throw ValidationException::withMessages(['product_id' => 'Produk tidak tersedia.']);
            }

            $reserved = TransactionDetail::where('product_id', $product->id)
                ->whereHas('transaction', function ($query) use ($data): void {
                    $query->whereIn('status', ['pending', 'active'])
                        ->whereDate('rental_start_date', '<=', $data['rental_end_date'])
                        ->whereDate('rental_end_date', '>=', $data['rental_start_date']);
                })->sum('quantity');

            if ($data['quantity'] > $product->stock - $reserved) {
                throw ValidationException::withMessages([
                    'quantity' => 'Stok tidak mencukupi untuk rentang tanggal tersebut. Stok tersedia: '.max(0, $product->stock - $reserved),
                ]);
            }

            $start = Carbon::parse($data['rental_start_date']);
            $end = Carbon::parse($data['rental_end_date']);
            $days = max(1, (int) $start->diffInDays($end));
            $subtotal = $product->price_per_day * $data['quantity'] * $days;

            $transaction = Transaction::create([
                'user_id' => $request->user()->id,
                'transaction_code' => 'TRX-'.now()->format('YmdHis').'-'.strtoupper(bin2hex(random_bytes(2))),
                'rental_start_date' => $data['rental_start_date'],
                'rental_end_date' => $data['rental_end_date'],
                'total_amount' => $subtotal,
                'status' => 'pending',
            ]);

            $transaction->details()->create([
                'product_id' => $product->id,
                'quantity' => $data['quantity'],
                'rental_days' => $days,
                'price_per_day' => $product->price_per_day,
                'subtotal' => $subtotal,
            ]);

            return $transaction;
        });

        return redirect()->route('user.dashboard')->with('success', 'Pesanan berhasil dibuat. Kode transaksi: '.$transaction->transaction_code);
    }
}
