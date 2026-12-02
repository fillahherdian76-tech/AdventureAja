<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminTransactionController extends Controller
{
    public function index(): View
    {
        $transactions = Transaction::with(['user', 'details.product'])->latest('created_at')->latest('id')->get();

        return view('admin.transactions.index', [
            'transactions' => $transactions,
            'statusCounts' => $transactions->countBy('status'),
        ]);
    }

    public function create(): View
    {
        return view('admin.transactions.create', [
            'users' => User::where('role', 'user')->orderBy('name')->get(),
            'products' => Product::where('status', 'active')->where('stock', '>', 0)->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'rental_start_date' => ['required', 'date', 'after_or_equal:today'],
            'rental_end_date' => ['required', 'date', 'after_or_equal:rental_start_date'],
        ]);

        if (! User::whereKey($data['user_id'])->where('role', 'user')->exists()) {
            throw ValidationException::withMessages(['user_id' => 'Pilih akun pengguna yang valid.']);
        }

        $this->createTransaction($data, (int) $data['user_id']);

        return redirect()->route('admin.transactions.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function updateStatus(Request $request, Transaction $transaction): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,active,completed,cancelled'],
        ]);

        if (in_array($data['status'], ['pending', 'active'], true)) {
            DB::transaction(function () use ($transaction, $data): void {
                $lockedTransaction = Transaction::whereKey($transaction->id)->lockForUpdate()->firstOrFail();
                $lockedTransaction->load('details');

                foreach ($lockedTransaction->details as $detail) {
                    $product = Product::withTrashed()->whereKey($detail->product_id)->lockForUpdate()->first();
                    $reserved = TransactionDetail::where('product_id', $detail->product_id)
                        ->where('transaction_id', '<>', $lockedTransaction->id)
                        ->whereHas('transaction', function ($query) use ($lockedTransaction): void {
                            $query->whereIn('status', ['pending', 'active'])
                                ->whereDate('rental_start_date', '<=', $lockedTransaction->rental_end_date)
                                ->whereDate('rental_end_date', '>=', $lockedTransaction->rental_start_date);
                        })->sum('quantity');

                    if (! $product || $reserved + $detail->quantity > $product->stock) {
                        throw ValidationException::withMessages(['status' => 'Stok tidak cukup pada rentang tanggal transaksi tersebut.']);
                    }
                }

                $lockedTransaction->update(['status' => $data['status']]);
            });
        } else {
            $transaction->update(['status' => $data['status']]);
        }

        return back()->with('success', 'Status transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        try {
            $transaction->delete();
        } catch (QueryException) {
            return back()->with('error', 'Transaksi gagal dihapus.');
        }

        return back()->with('success', 'Transaksi berhasil dihapus.');
    }

    private function createTransaction(array $data, int $userId): Transaction
    {
        return DB::transaction(function () use ($data, $userId): Transaction {
            $product = Product::whereKey($data['product_id'])->lockForUpdate()->firstOrFail();
            $reserved = TransactionDetail::where('product_id', $product->id)
                ->whereHas('transaction', function ($query) use ($data): void {
                    $query->whereIn('status', ['pending', 'active'])
                        ->whereDate('rental_start_date', '<=', $data['rental_end_date'])
                        ->whereDate('rental_end_date', '>=', $data['rental_start_date']);
                })->sum('quantity');

            if ($product->status !== 'active' || $data['quantity'] > $product->stock - $reserved) {
                throw ValidationException::withMessages(['product_id' => 'Produk tidak tersedia atau stok tidak cukup pada rentang tanggal tersebut.']);
            }

            $days = max(1, (int) Carbon::parse($data['rental_start_date'])->diffInDays(Carbon::parse($data['rental_end_date'])));
            $subtotal = $product->price_per_day * $data['quantity'] * $days;
            $transaction = Transaction::create([
                'user_id' => $userId,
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
    }
}
