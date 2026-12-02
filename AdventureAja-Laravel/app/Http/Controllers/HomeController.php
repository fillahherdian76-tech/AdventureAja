<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home', [
            'products' => Product::with('category')->where('status', 'active')->where('stock', '>', 0)->latest()->get(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}
