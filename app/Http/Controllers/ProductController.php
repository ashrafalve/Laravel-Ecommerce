<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            // Admin view - show all products with search functionality
            $query = Product::with('category');

            // Apply search filters
            if (request('search')) {
                $searchTerm = request('search');
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('sku', 'LIKE', "%{$searchTerm}%");
                });
            }

            if (request('category')) {
                $query->where('category_id', request('category'));
            }

            if (request('status')) {
                $query->where('status', request('status'));
            }

            $products = $query->latest()->paginate(15)->appends(request()->query());

            // Get categories for filter dropdown
            $categories = Category::orderBy('name')->get();

            return view('admin.products.index', compact('products', 'categories'));
        } else {
            // Public view - show only active products with search functionality
            $query = Product::with(['category'])
                ->where('status', 'active')
                ->select('products.*'); // Select only products columns to avoid conflicts

            // Apply search filters for public view
            if (request('search')) {
                $searchTerm = request('search');
                $query->where(function($q) use ($searchTerm) {
                    $q->where('name', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                      ->orWhere('sku', 'LIKE', "%{$searchTerm}%");
                });
            }

            if (request('category')) {
                $query->where('category_id', request('category'));
            }

            if (request('min_price')) {
                $query->where('price', '>=', request('min_price'));
            }

            if (request('max_price')) {
                $query->where('price', '<=', request('max_price'));
            }

            $products = $query
                ->latest()
                ->paginate(12)
                ->appends(request()->query()); // Maintain query parameters for pagination

            // Get categories for filter dropdown
            $categories = Category::whereHas('activeProducts')->orderBy('name')->get();

            return view('products.index', compact('products', 'categories'));
        }
    }

    public function create(): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $categories = Category::orderBy('name')->get();
            return view('admin.products.create', compact('categories'));
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $data = $request->validated();

            // Handle image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('products', 'public');
                $data['image'] = $imagePath;
            }

            $product = Product::create($data);

            return redirect()
                ->route('admin.products.show', $product)
                ->with('success', 'Product created successfully.');
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function show(Product $product): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            return view('admin.products.show', compact('product'));
        } else {
            // Load the product with related data for public view
            $product = $product->loadMissing(['category', 'approvedReviews.user']);

            return view('products.show', compact('product'));
        }
    }

    public function edit(Product $product): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $categories = Category::orderBy('name')->get();
            return view('admin.products.edit', compact('product', 'categories'));
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $data = $request->validated();

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }

                $imagePath = $request->file('image')->store('products', 'public');
                $data['image'] = $imagePath;
            }

            $product->update($data);

            return redirect()
                ->route('admin.products.show', $product)
                ->with('success', 'Product updated successfully.');
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            // Delete product image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }

            $product->delete();

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Product deleted successfully.');
        } else {
            abort(403, 'Unauthorized');
        }
    }
}
