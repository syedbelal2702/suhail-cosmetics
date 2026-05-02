@extends('layouts.admin')

@section('title', 'Edit Customer')

@section('content')
<div class="customer-edit-card">
    <div class="customer-edit-header">
        <h3><i class="fas fa-user-edit"></i> Edit Customer: {{ $customer->name }}</h3>
    </div>
    
    <div class="customer-edit-body">
        <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="customer-edit-form-group">
                        <label class="customer-edit-label">Full Name <span class="required">*</span></label>
                        <div class="customer-input-wrapper">
                            <i class="fas fa-user customer-input-icon"></i>
                            <input type="text" name="name" class="customer-edit-input" value="{{ $customer->name }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="customer-edit-form-group">
                        <label class="customer-edit-label">Email <span class="required">*</span></label>
                        <div class="customer-input-wrapper">
                            <i class="fas fa-envelope customer-input-icon"></i>
                            <input type="email" name="email" class="customer-edit-input" value="{{ $customer->email }}" required>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="customer-edit-form-group">
                        <label class="customer-edit-label">Phone</label>
                        <div class="customer-input-wrapper">
                            <i class="fas fa-phone customer-input-icon"></i>
                            <input type="text" name="phone" class="customer-edit-input" value="{{ $customer->phone }}">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="customer-edit-form-group">
                        <label class="customer-edit-label">Address</label>
                        <div class="customer-input-wrapper">
                            <i class="fas fa-map-marker-alt customer-textarea-icon"></i>
                            <textarea name="address" class="customer-edit-textarea" rows="2">{{ $customer->address }}</textarea>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="customer-edit-form-group">
                        <label class="customer-edit-label">City</label>
                        <div class="customer-input-wrapper">
                            <i class="fas fa-city customer-input-icon"></i>
                            <input type="text" name="city" class="customer-edit-input" value="{{ $customer->city }}">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="customer-edit-form-group">
                        <label class="customer-edit-label">Postal Code</label>
                        <div class="customer-input-wrapper">
                            <i class="fas fa-mail-bulk customer-input-icon"></i>
                            <input type="text" name="postal_code" class="customer-edit-input" value="{{ $customer->postal_code }}">
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="customer-edit-form-group">
                        <label class="customer-edit-label">Country</label>
                        <div class="customer-input-wrapper">
                            <i class="fas fa-globe customer-input-icon"></i>
                            <input type="text" name="country" class="customer-edit-input" value="{{ $customer->country }}">
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="customer-edit-actions">
                <button type="submit" class="customer-update-btn">
                    <i class="fas fa-save"></i> Update Customer
                </button>
                <a href="{{ route('admin.customers.index') }}" class="customer-cancel-btn">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    /* Edit Card */
    .customer-edit-card {
        background: white;
        border-radius: 24px;
        overflow: hidden;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
    }
    
    .customer-edit-header {
        padding: 20px 30px;
        background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
        border-bottom: 1px solid #eef2f7;
    }
    
    .customer-edit-header h3 {
        font-size: 18px;
        font-weight: 600;
        margin: 0;
        color: #1f2937;
    }
    
    .customer-edit-header h3 i {
        color: #e91e63;
        margin-right: 10px;
    }
    
    .customer-edit-body {
        padding: 30px;
    }
    
    /* Form Groups */
    .customer-edit-form-group {
        margin-bottom: 24px;
    }
    
    .customer-edit-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 8px;
    }
    
    .customer-edit-label .required {
        color: #dc2626;
        margin-left: 4px;
    }
    
    /* Input Wrapper with Icon */
    .customer-input-wrapper {
        position: relative;
    }
    
    .customer-input-icon {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
        font-size: 16px;
        z-index: 1;
    }
    
    .customer-textarea-icon {
        position: absolute;
        left: 14px;
        top: 18px;
        color: #9ca3af;
        font-size: 16px;
        z-index: 1;
    }
    
    .customer-edit-input {
        width: 100%;
        padding: 12px 16px 12px 42px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: 'Inter', sans-serif;
    }
    
    .customer-edit-input:focus {
        outline: none;
        border-color: #e91e63;
        box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
    }
    
    .customer-edit-input:hover {
        border-color: #c7d2fe;
    }
    
    .customer-edit-textarea {
        width: 100%;
        padding: 12px 16px 12px 42px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
        font-family: 'Inter', sans-serif;
        resize: vertical;
        min-height: 80px;
    }
    
    .customer-edit-textarea:focus {
        outline: none;
        border-color: #e91e63;
        box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
    }
    
    .customer-edit-textarea:hover {
        border-color: #c7d2fe;
    }
    
    /* Action Buttons */
    .customer-edit-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #eef2f7;
    }
    
    .customer-update-btn {
        background: linear-gradient(135deg, #e91e63, #c2185b);
        border: none;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 600;
        color: white;
        transition: all 0.3s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .customer-update-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
    }
    
    .customer-cancel-btn {
        background: #f1f5f9;
        border: none;
        padding: 12px 28px;
        border-radius: 12px;
        font-weight: 600;
        color: #1f2937;
        text-decoration: none;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    
    .customer-cancel-btn:hover {
        background: #e2e8f0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .customer-edit-body {
            padding: 20px;
        }
        
        .customer-edit-actions {
            flex-direction: column;
        }
        
        .customer-update-btn,
        .customer-cancel-btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
@endsection