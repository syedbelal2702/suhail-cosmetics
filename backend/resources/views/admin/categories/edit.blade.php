@extends('layouts.admin')

@section('title', 'Edit Category')

@section('content')
<div class="category-form-card">
    <div class="category-form-header">
        <h3><i class="fas fa-edit"></i> Edit Category</h3>
    </div>
    
    <div class="category-form-body">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Category Name <span class="required">*</span></label>
                        <input type="text" name="name" class="input-modern" value="{{ $category->name }}" required>
                        <small class="text-muted">This will be used as the display name</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Slug</label>
                        <input type="text" name="slug" class="input-modern" value="{{ $category->slug }}" readonly>
                        <small class="text-muted">Auto-generated from category name</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Order Position</label>
                        <div class="order-input-wrapper">
                            <input type="number" name="order" class="input-modern" value="{{ $category->order }}">
                            <span>Lower numbers appear first</span>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Description</label>
                        <textarea name="description" class="input-modern" rows="4" placeholder="Enter category description (optional)">{{ $category->description }}</textarea>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Status</label>
                        <div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="status" {{ $category->status ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                            <span class="ms-2 text-muted">Active categories appear in the navigation menu</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary-modern">
                    <i class="fas fa-save"></i> Update Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn-secondary-modern">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/categories.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endpush
@endsection