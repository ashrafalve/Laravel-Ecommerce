<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request): View
    {
        // Get latest products with pagination
        $products = Product::with('category')
            ->where('status', 'active')
            ->latest()
            ->paginate(12);

        // Get featured products (limit to 8 for the featured section)
        $featuredProducts = Product::with('category')
            ->where('status', 'active')
            ->where('is_featured', true)
            ->latest()
            ->limit(8)
            ->get();

        // Get all active categories
        $categories = Category::where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('home', compact('products', 'featuredProducts', 'categories'));
    }
}
