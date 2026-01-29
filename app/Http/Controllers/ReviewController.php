<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        // Check if user has already reviewed this product
        $existingReview = $product->reviews()->where('user_id', Auth::id())->first();

        if ($existingReview) {
            // Update existing review
            $existingReview->update([
                'rating' => $request->rating,
                'review' => $request->review,
                'approved' => true, // Automatically approve for simplicity
                'approved_at' => now(),
            ]);
        } else {
            // Create new review
            $product->reviews()->create([
                'user_id' => Auth::id(),
                'rating' => $request->rating,
                'review' => $request->review,
                'approved' => true, // Automatically approve for simplicity
                'approved_at' => now(),
            ]);
        }

        return redirect()->back()->with('success', 'Thank you for your review!');
    }

    public function show(Product $product)
    {
        $reviews = $product->reviews()
            ->where('approved', true)
            ->with('user')
            ->latest()
            ->get();

        return response()->json([
            'reviews' => $reviews,
            'average_rating' => $reviews->avg('rating'),
            'total_reviews' => $reviews->count(),
        ]);
    }
}
