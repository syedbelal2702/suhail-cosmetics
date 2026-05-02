@extends('layouts.admin')

@section('title', 'Bulk Stock Update')

@section('content')
<div class="page-header">
    <h1 class="page-title">Bulk Stock Update</h1>
    <a href="{{ route('admin.products.index') }}" class="btn-secondary-modern">
        <i class="fas fa-arrow-left"></i> Back to Products
    </a>
</div>

<div class="form-card">
    <div class="form-header">
        <h3><i class="fas fa-boxes"></i> Update Multiple Products Stock</h3>
    </div>
    <div class="form-body">
        <form action="{{ route('admin.products.bulk-stock.update') }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="table-responsive">
                <table class="products-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Current Stock</th>
                            <th>Add / Subtract</th>
                            <th>New Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->sku }}</td>
                            <td>
                                <span class="stock-badge {{ $product->getStockBadgeClassAttribute() }}">
                                    {{ $product->stock }} units
                                </span>
                            </td>
                            <td>
                                <input type="number" name="adjustment[{{ $product->id }}]" 
                                       class="form-control stock-adjustment" 
                                       data-stock="{{ $product->stock }}"
                                       style="width: 120px;" 
                                       placeholder="+ or - quantity">
                            </td>
                            <td>
                                <span class="new-stock" id="new-stock-{{ $product->id }}">
                                    {{ $product->stock }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="form-actions mt-4">
                <button type="submit" class="btn-primary-modern">
                    <i class="fas fa-save"></i> Update Stock
                </button>
                <a href="{{ route('admin.products.index') }}" class="btn-secondary-modern">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.stock-adjustment').forEach(input => {
        input.addEventListener('input', function() {
            const currentStock = parseInt(this.dataset.stock);
            const adjustment = parseInt(this.value) || 0;
            const newStock = currentStock + adjustment;
            const productId = this.id.split('-').pop();
            const newStockSpan = document.getElementById(`new-stock-${productId}`);
            newStockSpan.textContent = newStock;
            
            if (newStock < 0) {
                newStockSpan.style.color = 'red';
            } else {
                newStockSpan.style.color = 'green';
            }
        });
    });
</script>
@endpush
@endsection