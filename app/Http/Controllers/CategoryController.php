<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class CategoryController extends Controller
{
    public function index(): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            // Admin view - show all categories
            $categories = Category::withCount('products') // Count products instead of loading all
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(15);

            return view('admin.categories.index', compact('categories'));
        } else {
            // Public view - show only active categories with optimized query
            $categories = Category::where('status', 'active')
                ->orderBy('sort_order')
                ->orderBy('name')
                ->withCount(['products as active_products_count' => function($query) {
                    $query->where('status', 'active');
                }])
                ->get();

            return view('categories.index', compact('categories'));
        }
    }

    public function create(): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            return view('admin.categories.create');
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function store(StoreCategoryRequest $request): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $category = Category::create($request->validated());

            return redirect()
                ->route('admin.categories.show', $category)
                ->with('success', 'Category created successfully.');
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function show(Category $category): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            return view('admin.categories.show', compact('category'));
        } else {
            // Load category with active products for public view
            $category->load('products');

            // Get active products with pagination
            $activeProducts = Product::where('category_id', $category->id)
                              ->where('status', 'active')
                              ->with(['category'])
                              ->latest()
                              ->paginate(12);

            return view('categories.show', compact('category', 'activeProducts'));
        }
    }

    public function edit(Category $category): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            return view('admin.categories.edit', compact('category'));
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function update(UpdateCategoryRequest $request, Category $category): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $category->update($request->validated());

            return redirect()
                ->route('admin.categories.show', $category)
                ->with('success', 'Category updated successfully.');
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function destroy(Category $category): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $category->delete();

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Category deleted successfully.');
        } else {
            abort(403, 'Unauthorized');
        }
    }
}
