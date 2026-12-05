<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\Response;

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

    public function downloadProductReport(): Response
    {
        $pdf = Pdf::loadView('admin.product-report-pdf', [
            'products' => Product::with('category')->orderBy('id')->get(),
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-produk-adventureaja.pdf');
    }
}
