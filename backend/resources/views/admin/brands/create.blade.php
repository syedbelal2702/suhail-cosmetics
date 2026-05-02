@extends('layouts.admin')

@section('title', 'Add Brand')

@section('content')
<div class="brand-form-card">
    <div class="brand-form-header">
        <h3><i class="fas fa-plus-circle"></i> Add New Brand</h3>
    </div>
    
    <div class="brand-form-body">
        <form action="{{ route('admin.brands.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Brand Name <span class="required">*</span></label>
                        <input type="text" name="name" class="input-modern" placeholder="Enter brand name" required>
                        <small class="text-muted">This will be displayed in the brand list</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Brand Logo</label>
                        <div class="logo-upload-area" onclick="document.getElementById('logo_input').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload brand logo</p>
                            <small class="text-muted">JPG, PNG, JPEG (Max 2MB)</small>
                        </div>
                        <input type="file" name="logo" id="logo_input" style="display: none;" accept="image/*">
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Description</label>
                        <textarea name="description" class="input-modern" rows="4" placeholder="Enter brand description (optional)"></textarea>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Status</label>
                        <div>
                            <label class="toggle-switch">
                                <input type="checkbox" name="status" checked>
                                <span class="toggle-slider"></span>
                            </label>
                            <span class="ms-2 text-muted">Active brands appear in the brand list and product filters</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary-modern">
                    <i class="fas fa-save"></i> Save Brand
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
                                    <p>${fileName} uploaded</p>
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