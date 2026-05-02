@extends('layouts.admin')

@section('title', 'Brands')

@section('content')
<div class="page-header">
    <h1 class="page-title">Brands Management</h1>
    <a href="{{ route('admin.brands.create') }}" class="btn-primary-modern">
        <i class="fas fa-plus"></i> Add New Brand
    </a>
</div>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="brands-table-container">
    <table class="brands-table">
        <thead>
            <tr>
                <th>Logo</th>
                <th>Brand</th>
                <th>Slug</th>
                <th>Status</th>
                <th>Products</th>
                <th width="120">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($brands as $brand)
            <tr>
                <td class="brand-logo-cell">
                    @if($brand->logo && file_exists(public_path($brand->logo)))
                        <div class="brand-logo">
                            <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}">
                        </div>
                    @else
                        <div class="brand-logo-placeholder">
                            <i class="fas fa-building"></i>
                        </div>
                    @endif
                </td>
                <td>
                    <div class="brand-name-cell">{{ $brand->name }}</div>
                    @if($brand->description)
                        <div class="brand-description">{{ Str::limit($brand->description, 60) }}</div>
                    @endif
                </td>
                <td>
                    <span class="brand-slug">{{ $brand->slug }}</span>
                </td>
                <td>
                    @if($brand->status)
                        <span class="status-badge status-active">Active</span>
                    @else
                        <span class="status-badge status-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    <span class="brand-products-count">{{ $brand->products_count }} products</span>
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('admin.brands.edit', $brand->id) }}" class="btn-action btn-edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.brands.destroy', $brand->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Delete this brand?')">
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

@if($brands->isEmpty())
<div class="empty-state-brands">
    <i class="fas fa-building"></i>
    <h4>No Brands Yet</h4>
    <p>Create your first brand to start adding products</p>
    <a href="{{ route('admin.brands.create') }}" class="btn-primary-modern">Create Brand</a>
</div>
@endif

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/brands.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endpush
@endsection