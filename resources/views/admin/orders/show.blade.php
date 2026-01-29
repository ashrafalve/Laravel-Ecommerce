@extends('admin.layouts.resource')

@section('title', $order->order_number)

@section('header')
<h2 class="h4">{{ $order->order_number }}</h2>
@endsection

@section('actions')
<div class="btn-group">
    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Orders
    </a>
    <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-primary">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <form action="{{ route('admin.orders.destroy', $order) }}" 
          method="POST" 
          class="d-inline"
          onsubmit="return confirm('Are you sure you want to delete this order?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">
            <i class="bi bi-trash"></i> Delete
        </button>
    </form>
</div>
@endsection

@section('details')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">Order Items</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($order->items as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td>${{ number_format($item->price, 2) }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center">No items in this order</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <td>${{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Tax:</th>
                                <td>${{ number_format($order->tax_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Shipping:</th>
                                <td>${{ number_format($order->shipping_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Discount:</th>
                                <td>-${{ number_format($order->discount_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th>${{ number_format($order->total_amount, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">Order Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>Order Number:</th>
                        <td>{{ $order->order_number }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-{{ $order->status === 'completed' ? 'success' : ($order->status === 'pending' ? 'warning' : 'info') }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Payment Status:</th>
                        <td>
                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : ($order->payment_status === 'pending' ? 'warning' : 'danger') }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Customer:</th>
                        <td>{{ $order->user->name ?? 'Guest' }}</td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td>{{ $order->user->email ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Created At:</th>
                        <td>{{ $order->created_at->format('F j, Y g:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Updated At:</th>
                        <td>{{ $order->updated_at->format('F j, Y g:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">Shipping Address</h5>
            </div>
            <div class="card-body">
                @if($order->shipping_address)
                    <p class="mb-1">{{ $order->shipping_address['first_name'] ?? '' }} {{ $order->shipping_address['last_name'] ?? '' }}</p>
                    <p class="mb-1">{{ $order->shipping_address['address'] ?? '' }}</p>
                    <p class="mb-1">{{ $order->shipping_address['city'] ?? '' }}, {{ $order->shipping_address['state'] ?? '' }} {{ $order->shipping_address['zip'] ?? '' }}</p>
                    <p class="mb-1">{{ $order->shipping_address['country'] ?? '' }}</p>
                    <p class="mb-1">Phone: {{ $order->shipping_address['phone'] ?? '' }}</p>
                @else
                    <p class="text-muted">No shipping address provided</p>
                @endif
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Billing Address</h5>
            </div>
            <div class="card-body">
                @if($order->billing_address)
                    <p class="mb-1">{{ $order->billing_address['first_name'] ?? '' }} {{ $order->billing_address['last_name'] ?? '' }}</p>
                    <p class="mb-1">{{ $order->billing_address['address'] ?? '' }}</p>
                    <p class="mb-1">{{ $order->billing_address['city'] ?? '' }}, {{ $order->billing_address['state'] ?? '' }} {{ $order->billing_address['zip'] ?? '' }}</p>
                    <p class="mb-1">{{ $order->billing_address['country'] ?? '' }}</p>
                    <p class="mb-1">Phone: {{ $order->billing_address['phone'] ?? '' }}</p>
                @else
                    <p class="text-muted">No billing address provided</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection