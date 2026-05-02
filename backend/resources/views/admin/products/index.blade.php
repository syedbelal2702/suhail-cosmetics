@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div class="page-header">
    <h1 class="page-title">Products Management</h1>
    <a href="{{ route('admin.products.create') }}" class="btn-primary-modern">
        <i class="fas fa-plus"></i> Add New Product
    </a>
</div>

<div class="products-table-container">
    <table class="products-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>SKU</th>
                <th>Brand</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div class="product-cell">
                        @if($product->primary_image)
                            <img src="{{ asset($product->primary_image->image_path) }}" class="product-thumb" alt="{{ $product->name }}">
                        @else
                            <div class="product-thumb" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image" style="color: #ccc;"></i>
                            </div>
                        @endif
                        <div class="product-details">
                            <div class="product-name">{{ Str::limit($product->name, 40) }}</div>
                            <div class="product-meta">Added {{ $product->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                </td>
                <td>{{ $product->sku }}</td>
                <td>{{ $product->brand->name ?? '-' }}</td>
                <td>{{ $product->category->name ?? '-' }}</td>
                <td><span class="price-badge">€{{ number_format($product->price, 2) }}</span></td>
                <td>
                    @php
                        $stockClass = 'stock-high';
                        if($product->stock <= 0) {
                            $stockClass = 'stock-out';
                        } elseif($product->stock <= 5) {
                            $stockClass = 'stock-low';
                        } elseif($product->stock <= 20) {
                            $stockClass = 'stock-medium';
                        }
                    @endphp
                    <span class="stock-badge {{ $stockClass }}">
                        @if($product->stock <= 0)
                            Out of Stock
                        @elseif($product->stock <= 5)
                            Low Stock ({{ $product->stock }})
                        @else
                            {{ $product->stock }} units
                        @endif
                    </span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-action btn-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Delete this product?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center py-5">
                    <i class="fas fa-box-open fa-3x" style="color: #ccc; margin-bottom: 15px;"></i>
                    <p>No products found</p>
                    <a href="{{ route('admin.products.create') }}" class="btn-primary-modern">Add Your First Product</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
@if(method_exists($products, 'links'))
<div class="pagination-wrapper">
    {{ $products->appends(request()->query())->links() }}
</div>
@endif

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
<style>
    /* Stock Badge Additional Styles */
    .stock-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .stock-high {
        background: #d1fae5;
        color: #059669;
    }

    .stock-medium {
        background: #fef3c7;
        color: #d97706;
    }

    .stock-low {
        background: #fed7aa;
        color: #ea580c;
    }

    .stock-out {
        background: #fee2e2;
        color: #dc2626;
    }
</style>
@endpush