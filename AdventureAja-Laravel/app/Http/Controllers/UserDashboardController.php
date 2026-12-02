<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $orders = $user->transactions()->with('details.product')->latest('created_at')->get();

        return view('user.dashboard', [
            'user' => $user,
            'products' => Product::with('category')->where('status', 'active')->where('stock', '>', 0)->latest()->get(),
            'orders' => $orders,
            'totalOrders' => $orders->count(),
            'processingOrders' => $orders->whereIn('status', ['pending', 'active'])->count(),
            'completedOrders' => $orders->where('status', 'completed')->count(),
        ]);
    }
}
