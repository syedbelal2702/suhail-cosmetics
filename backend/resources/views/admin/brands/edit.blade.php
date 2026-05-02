@extends('layouts.admin')

@section('title', 'Edit Brand')

@section('content')
<div class="brand-form-card">
    <div class="brand-form-header">
        <h3><i class="fas fa-edit"></i> Edit Brand</h3>
    </div>
    
    <div class="brand-form-body">
        <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Brand Name <span class="required">*</span></label>
                        <input type="text" name="name" class="input-modern" value="{{ $brand->name }}" required>
                        <small class="text-muted">This will be displayed in the brand list</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Slug</label>
                        <input type="text" name="slug" class="input-modern" value="{{ $brand->slug }}" readonly>
                        <small class="text-muted">Auto-generated from brand name</small>
                    </div>
                </div>
                
                <div class="col-md-12">
                    @if($brand->logo && file_exists(public_path($brand->logo)))
                        <div class="current-logo">
                            <img src="{{ asset($brand->logo) }}" alt="{{ $brand->name }}" style="max-height: 80px;">
                            <div>
                                <p class="mb-0"><strong>Current Logo</strong></p>
                                <small class="text-muted">Upload new logo below to replace</small>
                            </div>
                        </div>
                    @endif
                    
                    <div class="form-group-modern">
                        <label class="form-label-modern">Brand Logo (Upload new to replace)</label>
                        <div class="logo-upload-area" onclick="document.getElementById('logo_input').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload new brand logo</p>
                            <small class="text-muted">Leave empty to keep current logo</small>
                        </div>
                        <input type="file" name="logo" id="logo_input" style="display: none;" accept="image/*">
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Description</label>
                        <textarea name="description" class="input-modern" rows="4" placeholder="Enter brand description (optional)">{{ $brand->description }}</textarea>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Status</label>
                        <div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="status" {{ $brand->status ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                            <span class="ms-2 text-muted">Active brands appear in the brand list and product filters</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary-modern">
                    <i class="fas fa-save"></i> Update Brand
                </button>
                <a href="{{ route('admin.brands.index') }}" class="btn-secondary-modern">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('logo_input').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name;
        if (fileName) {
            const uploadArea = document.querySelector('.logo-upload-area');
            uploadArea.innerHTML = `<i class="fas fa-check-circle" style="color: #10b981;"></i>
                                    <p>${fileName} selected to replace current logo</p>
                                    <small class="text-muted">Click to change</small>`;
        }
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/brands.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endpush
@endsection