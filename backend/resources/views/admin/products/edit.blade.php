@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="form-card">
    <div class="form-header">
        <h3><i class="fas fa-edit"></i> Edit Product</h3>
    </div>
    
    <div class="form-body">
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Product Name <span class="required">*</span></label>
                        <div class="input-group-modern">
                            <span class="input-icon"><i class="fas fa-tag"></i></span>
                            <input type="text" name="name" class="input-modern" value="{{ $product->name }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">SKU <span class="required">*</span></label>
                        <div class="input-group-modern">
                            <span class="input-icon"><i class="fas fa-barcode"></i></span>
                            <input type="text" name="sku" class="input-modern" value="{{ $product->sku }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">EAN</label>
                        <div class="input-group-modern">
                            <span class="input-icon"><i class="fas fa-qrcode"></i></span>
                            <input type="text" name="ean" class="input-modern" value="{{ $product->ean }}">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Price <span class="required">*</span> (€)</label>
                        <div class="input-group-modern">
                            <span class="input-icon"><i class="fas fa-euro-sign"></i></span>
                            <input type="number" step="0.01" name="price" class="input-modern" value="{{ $product->price }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Stock <span class="required">*</span></label>
                        <div class="input-group-modern">
                            <span class="input-icon"><i class="fas fa-boxes"></i></span>
                            <input type="number" name="stock" class="input-modern" value="{{ $product->stock }}" required>
                        </div>
                        <small class="text-muted">Current stock quantity</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Minimum Order Quantity</label>
                        <div class="input-group-modern">
                            <span class="input-icon"><i class="fas fa-shopping-cart"></i></span>
                            <input type="number" name="min_order_quantity" class="input-modern" value="{{ $product->min_order_quantity }}">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Brand <span class="required">*</span></label>
                        <select name="brand_id" id="brand_select" class="select-modern" required>
                            <option value="">Select Brand</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>{{ $brand->name }}</option>
                            @endforeach
                            <option value="new">+ Add New Brand</option>
                        </select>
                        <div id="new_brand_div" class="add-new-section" style="display:none;">
                            <input type="text" name="new_brand" id="new_brand" class="input-modern" placeholder="Enter new brand name">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Product Line</label>
                        <select name="product_line_id" id="product_line_select" class="select-modern">
                            <option value="">Select Product Line</option>
                            @foreach($productLines as $line)
                                <option value="{{ $line->id }}" {{ $product->product_line_id == $line->id ? 'selected' : '' }}>{{ $line->name }}</option>
                            @endforeach
                            <option value="new">+ Add New Product Line</option>
                        </select>
                        <div id="new_product_line_div" class="add-new-section" style="display:none;">
                            <input type="text" name="new_product_line" id="new_product_line" class="input-modern" placeholder="Enter new product line name">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Category <span class="required">*</span></label>
                        <select name="category_id" id="category_select" class="select-modern" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                            <option value="new">+ Add New Category</option>
                        </select>
                        <div id="new_category_div" class="add-new-section" style="display:none;">
                            <input type="text" name="new_category" id="new_category" class="input-modern" placeholder="Enter new category name">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Audience</label>
                        <select name="audience_id" id="audience_select" class="select-modern">
                            <option value="">Select Audience</option>
                            @foreach($audiences as $audience)
                                <option value="{{ $audience->id }}" {{ $product->audience_id == $audience->id ? 'selected' : '' }}>{{ $audience->name }}</option>
                            @endforeach
                            <option value="new">+ Add New Audience</option>
                        </select>
                        <div id="new_audience_div" class="add-new-section" style="display:none;">
                            <input type="text" name="new_audience" id="new_audience" class="input-modern" placeholder="Enter new audience name">
                        </div>
                    </div>
                </div>
                
                @if($product->primaryImage)
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Current Image</label>
                        <div class="current-image">
                            <img src="{{ asset($product->primaryImage->image_path) }}" alt="{{ $product->name }}" style="max-width: 100px;">
                            <div>
                                <p class="mb-0">Current product image</p>
                                <small class="text-muted">Upload new image below to replace</small>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
                
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Product Image (Upload new to replace)</label>
                        <div class="image-upload-area" onclick="document.getElementById('image_input').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload new product image</p>
                            <small class="text-muted">Leave empty to keep current image</small>
                        </div>
                        <input type="file" name="image" id="image_input" style="display: none;" accept="image/*">
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="form-group-modern">
                        <label class="form-label-modern">Description</label>
                        <div class="input-group-modern">
                            <span class="input-icon" style="top: 20px;"><i class="fas fa-align-left"></i></span>
                            <textarea name="description" class="input-modern" rows="4" placeholder="Product description..." style="padding-left: 42px;">{{ $product->description }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn-primary-modern">
                    <i class="fas fa-save"></i> Update Product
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
    document.getElementById('image_input').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name;
        if (fileName) {
            const uploadArea = document.querySelector('.image-upload-area');
            uploadArea.innerHTML = `<i class="fas fa-check-circle" style="color: #10b981;"></i>
                                    <p>${fileName} selected to replace current image</p>
                                    <small class="text-muted">Click to change</small>`;
        }
    });
    
    document.getElementById('brand_select').addEventListener('change', function() {
        document.getElementById('new_brand_div').style.display = this.value === 'new' ? 'block' : 'none';
    });
    document.getElementById('product_line_select').addEventListener('change', function() {
        document.getElementById('new_product_line_div').style.display = this.value === 'new' ? 'block' : 'none';
    });
    document.getElementById('category_select').addEventListener('change', function() {
        document.getElementById('new_category_div').style.display = this.value === 'new' ? 'block' : 'none';
    });
    document.getElementById('audience_select').addEventListener('change', function() {
        document.getElementById('new_audience_div').style.display = this.value === 'new' ? 'block' : 'none';
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
<style>
    .input-group-modern {
        position: relative;
    }
    .input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 16px;
        z-index: 1;
    }
    .input-modern {
        padding-left: 42px;
    }
    textarea.input-modern {
        padding-top: 12px;
    }
    .current-image {
        display: flex;
        align-items: center;
        gap: 15px;
        background: #f8f9fa;
        padding: 15px;
        border-radius: 12px;
        margin-top: 10px;
    }
    .image-upload-area {
        border: 2px dashed #e5e7eb;
        border-radius: 12px;
        padding: 30px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        background: #fafafa;
    }
    .image-upload-area:hover {
        border-color: #e91e63;
        background: #fff5f7;
    }
    .add-new-section {
        margin-top: 10px;
        padding: 12px;
        background: #f8f9fa;
        border-radius: 12px;
        border-left: 3px solid #e91e63;
        animation: slideDown 0.3s ease;
    }
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush
@endsection