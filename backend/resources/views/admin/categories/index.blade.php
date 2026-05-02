@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="page-header">
    <h1 class="page-title">Categories Management</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary-modern">
        <i class="fas fa-plus"></i> Add New Category
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="categories-table-container">
    <table class="categories-table">
        <thead>
            <tr>
                <th width="50"></th>
                <th>Category</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Products</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody id="sortable">
            @foreach($categories as $category)
            <tr data-id="{{ $category->id }}">
                <td class="drag-handle">
                    <i class="fas fa-grip-vertical"></i>
                </td>
                <td>
                    <div class="category-name">{{ $category->name }}</div>
                    @if($category->description)
                        <div class="category-slug">{{ Str::limit($category->description, 60) }}</div>
                    @endif
                </td>
                <td>
                    <div class="category-slug">{{ $category->slug }}</div>
                </td>
                <td>
                    @if($category->status)
                        <span class="status-badge status-active">Active</span>
                    @else
                        <span class="status-badge status-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    <span class="products-count">{{ $category->products()->count() }} products</span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-action btn-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Delete this category?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($categories->isEmpty())
<div class="empty-state">
    <i class="fas fa-tags"></i>
    <h4>No Categories Yet</h4>
    <p>Create your first category to organize your products</p>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary-modern">Create Category</a>
</div>
@endif

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
<script>
    var el = document.getElementById('sortable');
    if (el) {
        var sortable = Sortable.create(el, {
            handle: '.drag-handle',
            animation: 150,
            onEnd: function() {
                let order = [];
                document.querySelectorAll('#sortable tr').forEach((row, index) => {
                    order.push(row.dataset.id);
                });
                
                fetch('{{ route("admin.categories.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ order: order })
                }).then(response => {
                    if (response.ok) {
                        // Show success message
                        const toast = document.createElement('div');
                        toast.className = 'alert alert-success';
                        toast.innerHTML = 'Order updated successfully';
                        toast.style.position = 'fixed';
                        toast.style.top = '20px';
                        toast.style.right = '20px';
                        toast.style.zIndex = '9999';
                        document.body.appendChild(toast);
                        setTimeout(() => toast.remove(), 2000);
                    }
                });
            }
        });
    }
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/categories.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endpush
@endsection