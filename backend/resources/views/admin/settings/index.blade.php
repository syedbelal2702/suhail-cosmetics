@extends('layouts.admin')

@section('title', 'General Settings')

@section('content')
<div class="settings-card">
    <div class="settings-header">
        <h3><i class="fas fa-cog"></i> General Settings</h3>
        <p>Configure your store information and branding</p>
    </div>
    
    <div class="settings-body">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6">
                    <div class="settings-form-group">
                        <label class="settings-label">
                            <i class="fas fa-store"></i> Store Name <span class="required">*</span>
                        </label>
                        <div class="settings-input-wrapper">
                            <i class="fas fa-building settings-input-icon"></i>
                            <input type="text" name="store_name" class="settings-input" 
                                   value="{{ $settings['store_name'] }}" required>
                        </div>
                        <small class="settings-help-text">This appears in browser tab and website header</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="settings-form-group">
                        <label class="settings-label">
                            <i class="fas fa-envelope"></i> Store Email <span class="required">*</span>
                        </label>
                        <div class="settings-input-wrapper">
                            <i class="fas fa-envelope settings-input-icon"></i>
                            <input type="email" name="store_email" class="settings-input" 
                                   value="{{ $settings['store_email'] }}" required>
                        </div>
                        <small class="settings-help-text">Customer support email address</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="settings-form-group">
                        <label class="settings-label">
                            <i class="fas fa-phone"></i> Store Phone
                        </label>
                        <div class="settings-input-wrapper">
                            <i class="fas fa-phone settings-input-icon"></i>
                            <input type="text" name="store_phone" class="settings-input" 
                                   value="{{ $settings['store_phone'] }}">
                        </div>
                        <small class="settings-help-text">Contact number for customers</small>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="settings-form-group">
                        <label class="settings-label">
                            <i class="fas fa-map-marker-alt"></i> Store Address
                        </label>
                        <textarea name="store_address" class="settings-textarea" rows="3">{{ $settings['store_address'] }}</textarea>
                        <small class="settings-help-text">Physical store address for customers</small>
                    </div>
                </div>
                
                <div class="col-md-12">
                    <div class="settings-form-group">
                        <label class="settings-label">
                            <i class="fas fa-image"></i> Store Logo
                        </label>
                        
                        <div class="settings-logo-section">
                            @if($settings['store_logo'] && file_exists(public_path($settings['store_logo'])))
                            <div class="settings-current-logo">
                                <img src="{{ asset($settings['store_logo']) }}" alt="Store Logo">
                                <div class="settings-current-logo-info">
                                    <h6>Current Logo</h6>
                                    <p>Upload a new logo below to replace</p>
                                </div>
                            </div>
                            @endif
                            
                            <div class="settings-upload-area" onclick="document.getElementById('logo_input').click()">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <p>Click to upload store logo</p>
                                <small class="text-muted">JPG, PNG, JPEG (Max 2MB)</small>
                            </div>
                            <input type="file" name="store_logo" id="logo_input" style="display: none;" accept="image/*">
                        </div>
                        <small class="settings-help-text">Recommended size: 200x60px. Leave empty to keep current logo.</small>
                    </div>
                </div>
            </div>
            
            <!-- Preview Section -->
            <div class="settings-preview-row">
                <div class="settings-preview-title">
                    <i class="fas fa-eye"></i> Preview
                </div>
                <div class="settings-preview-box">
                    <div id="logo_preview_container">
                        @if($settings['store_logo'] && file_exists(public_path($settings['store_logo'])))
                            <img id="logo_preview" src="{{ asset($settings['store_logo']) }}" class="settings-preview-logo" alt="Logo Preview">
                        @else
                            <img id="logo_preview" src="#" style="display: none;" class="settings-preview-logo" alt="Logo Preview">
                        @endif
                    </div>
                    <div class="settings-preview-name" id="store_name_preview">{{ $settings['store_name'] }}</div>
                    <div class="settings-preview-email" id="store_email_preview">{{ $settings['store_email'] }}</div>
                </div>
            </div>
            
            <div class="settings-actions">
                <button type="submit" class="settings-save-btn">
                    <i class="fas fa-save"></i> Save Settings
                </button>
                <a href="{{ route('admin.dashboard') }}" class="settings-cancel-btn">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Real-time preview for store name
    document.querySelector('input[name="store_name"]').addEventListener('input', function() {
        document.getElementById('store_name_preview').textContent = this.value || 'Store Name';
    });
    
    // Real-time preview for store email
    document.querySelector('input[name="store_email"]').addEventListener('input', function() {
        document.getElementById('store_email_preview').textContent = this.value || 'store@example.com';
    });
    
    // Logo preview
    document.getElementById('logo_input').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                const preview = document.getElementById('logo_preview');
                preview.src = event.target.result;
                preview.style.display = 'block';
            };
            reader.readAsDataURL(file);
            
            // Update upload area text
            const uploadArea = document.querySelector('.settings-upload-area');
            uploadArea.innerHTML = `<i class="fas fa-check-circle" style="color: #10b981;"></i>
                                    <p>${file.name} selected</p>
                                    <small class="text-muted">Click to change</small>`;
        }
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/settings.css') }}">
@endpush
@endsection