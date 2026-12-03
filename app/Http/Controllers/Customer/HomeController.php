<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $latestProducts = Product::with(['category', 'images', 'variants'])
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return view('customer.home', compact('categories', 'latestProducts'));
    }
}