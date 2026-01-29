@extends('admin.layouts.resource')

@section('title', $category->name)

@section('header')
<h2 class="h4">{{ $category->name }}</h2>
@endsection

@section('actions')
<div class="btn-group">
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left"></i> Back to Categories
    </a>
    <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-primary">
        <i class="bi bi-pencil"></i> Edit
    </a>
    <form action="{{ route('admin.categories.destroy', $category) }}" 
          method="POST" 
          class="d-inline"
          onsubmit="return confirm('Are you sure you want to delete this category?')">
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
                <h5 class="card-title">Category Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <th>ID:</th>
                        <td>{{ $category->id }}</td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td>{{ $category->name }}</td>
                    </tr>
                    <tr>
                        <th>Slug:</th>
                        <td>{{ $category->slug }}</td>
                    </tr>
                    <tr>
                        <th>Description:</th>
                        <td>{!! nl2br(e($category->description)) !!}</td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <span class="badge bg-{{ $category->status === 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($category->status) }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Featured:</th>
                        <td>
                            @if($category->is_featured)
                                <span class="badge bg-success">Yes</span>
                            @else
                                <span class="badge bg-secondary">No</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Sort Order:</th>
                        <td>{{ $category->sort_order }}</td>
                    </tr>
                    <tr>
                        <th>Created At:</th>
                        <td>{{ $category->created_at->format('F j, Y g:i A') }}</td>
                    </tr>
                    <tr>
                        <th>Updated At:</th>
                        <td>{{ $category->updated_at->format('F j, Y g:i A') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">Category Image</h5>
            </div>
            <div class="card-body text-center">
                @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" 
                         class="img-fluid rounded">
                @else
                    <p class="text-muted">No image uploaded</p>
                @endif
            </div>
        </div>
        
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="card-title">Products in Category</h5>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @forelse($category->products as $product)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="{{ route('admin.products.show', $product) }}">{{ $product->name }}</a>
                            <span class="badge bg-primary rounded-pill">{{ $product->status }}</span>
                        </li>
                    @empty
                        <li class="list-group-item">No products in this category</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection