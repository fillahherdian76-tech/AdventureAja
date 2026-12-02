<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalCategories' => Category::count(),
            'totalProducts' => Product::count(),
            'totalTransactions' => Transaction::count(),
            'totalProcess' => Transaction::whereIn('status', ['pending', 'active'])->count(),
            'latestTransactions' => Transaction::with(['user', 'details.product'])->latest('created_at')->take(5)->get(),
        ]);
    }

    public function productReport(): View
    {
        return view('admin.product-report', [
            'products' => Product::with('category')->orderBy('id')->get(),
        ]);
    }
}
