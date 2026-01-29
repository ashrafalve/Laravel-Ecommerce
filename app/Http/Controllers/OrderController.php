<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class OrderController extends Controller
{
    public function index(): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            // Admin view - show all orders with search functionality
            $query = Order::with(['user', 'items.product']);

            // Apply search filters
            if (request('search')) {
                $searchTerm = request('search');
                $query->where(function($q) use ($searchTerm) {
                    $q->where('order_number', 'LIKE', "%{$searchTerm}%")
                      ->orWhereHas('user', function($userQuery) use ($searchTerm) {
                          $userQuery->where('name', 'LIKE', "%{$searchTerm}%")
                                    ->orWhere('email', 'LIKE', "%{$searchTerm}%");
                      })
                      ->orWhere('total_amount', 'LIKE', "%{$searchTerm}%");
                });
            }

            if (request('status')) {
                $query->where('status', request('status'));
            }

            if (request('payment_status')) {
                $query->where('payment_status', request('payment_status'));
            }

            $orders = $query->latest()->paginate(15)->appends(request()->query());

            return view('admin.orders.index', compact('orders'));
        } else {
            // Regular user view - show only their orders
            $orders = Order::with(['user', 'items.product'])
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate(10);

            return view('orders.index', compact('orders'));
        }
    }

    public function create(): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            abort(404); // Admins shouldn't create orders directly
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function store(Request $request): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            abort(404); // Admins shouldn't create orders directly
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function show(Order $order): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            // Admin view - can see any order
            $order->load(['user', 'items.product']);

            return view('admin.orders.show', compact('order'));
        } else {
            // Regular user view - can only see their own orders
            if ($order->user_id !== auth()->id()) {
                abort(403);
            }

            $order->load(['items.product', 'user']);

            return view('orders.show', compact('order'));
        }
    }

    public function edit(Order $order): View
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            return view('admin.orders.edit', compact('order'));
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function update(Request $request, Order $order): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $validated = $request->validate([
                'status' => ['required', 'string', 'in:pending,processing,shipped,delivered,cancelled'],
                'payment_status' => ['sometimes', 'string', 'in:pending,paid,failed,refunded'],
            ]);

            $order->update($validated);

            return redirect()
                ->route('admin.orders.show', $order)
                ->with('success', 'Order updated successfully.');
        } else {
            abort(403, 'Unauthorized');
        }
    }

    public function destroy(Order $order): RedirectResponse
    {
        // Check if this is an admin request
        if (request()->route()->getName() && str_starts_with(request()->route()->getName(), 'admin.')) {
            $order->delete();

            return redirect()
                ->route('admin.orders.index')
                ->with('success', 'Order deleted successfully.');
        } else {
            abort(403, 'Unauthorized');
        }
    }
}
