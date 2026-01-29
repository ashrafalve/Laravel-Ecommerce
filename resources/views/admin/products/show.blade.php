@extends('admin.layouts.resource')

@section('title', $product->name)

@section('header')
<h2 class="h4">{{ $product->name }}</h2>
@endsection

@section('actions')
<div class="btn-group">
    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Products
    </a>
    <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-primary">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <form action="{{ route('admin.products.destroy', $product) }}" 
          method="POST" 
          class="d-inline"
          onsubmit="return confirm('Are you sure you want to delete this product?')">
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
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Product Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $product->id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $product->name }}</td>
                    </tr>
                    <tr>
                        <th>Slug:</th>
                        <td>{{ $product->slug }}</td>
                    </tr>
                    <tr>
                        <th>Description:</th>
                        <td>{!! nl2br(e($product->description)) !!}</td>
                    </tr>
                    <tr>
                        <th>Price:</th>
                        <td>${{ number_format($product->price, 2) }}</td>
                    </tr>
                    <tr>
                        <th>Compare Price:</th>
                        <td>
                            @if($product->compare_price)
                                ${{ number_format($product->compare_price, 2) }}
                            @else
                                <span class="text-muted">N/A</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>SKU:</th>
                        <td>{{ $product->sku }}</td>
                    </tr>
                    <tr>
                        <th>Stock:</th>
                        <td>
                            <span class="badge bg-{{ $product->stock > 0 ? 'success' : 'danger' }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Track Stock:</th>
                        <td>
                            @if($product->track_stock)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Category:</th>
                        <td>{{ $product->category->name ?? 'Uncategorized' }}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-{{ $product->status === 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($product->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Featured:</th>
                        <td>
                            @if($product->is_featured)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Created At:</th>
                        <td>{{ $product->created_at->format('F j, Y g:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Updated At:</th>
                        <td>{{ $product->updated_at->format('F j, Y g:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Product Image</h5>
            </div>
            <div class="card-body text-center">
                @if($product->image)
                    @if(str_starts_with($product->image, 'http'))
                        <img src="{{ $product->image }}" alt="{{ $product->name }}" 
                             class="img-fluid rounded">
                    @else
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             class="img-fluid rounded">
                    @endif
                @else
                    <p class="text-muted">No image uploaded</p>
                @endif
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title">Pricing Info</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span>Current Price:</span>
                    <strong>${{ number_format($product->price, 2) }}</strong>
                </div>
                
                @if($product->compare_price && $product->compare_price > $product->price)
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span>Compare Price:</span>
                        <span class="text-decoration-line-through text-muted">${{ number_format($product->compare_price, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span>You Save:</span>
                        <span class="text-success">-${{ number_format($product->compare_price - $product->price, 2) }}</span>
                    </div>
                    <div class="mt-2">
                        <span class="badge bg-success">Save {{ round(($product->compare_price - $product->price) / $product->compare_price * 100) }}%</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection