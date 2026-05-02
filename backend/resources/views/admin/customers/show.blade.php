@extends('layouts.admin')

@section('title', 'Customer Details - ' . $customer->name)

@section('content')
<div class="page-header">
    <h1 class="page-title">Customer Details: {{ $customer->name }}</h1>
    <a href="{{ route('admin.customers.index') }}" class="btn-secondary-modern">
        <i class="fas fa-arrow-left"></i> Back to Customers
    </a>
</div>

<div class="row">
    <div class="col-lg-4">
        <!-- Customer Information Card -->
        <div class="customer-detail-card">
            <div class="customer-detail-header">
                <h5><i class="fas fa-user-circle"></i> Customer Information</h5>
                @if($customer->is_active)
                    <span class="customer-status-badge customer-status-active">Active</span>
                @else
                    <span class="customer-status-badge customer-status-inactive">Inactive</span>
                @endif
            </div>
            <div class="customer-detail-body">
                <div class="customer-avatar-large">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                
                <div class="customer-info-grid">
                    <div class="customer-info-row">
                        <span class="customer-info-label"><i class="fas fa-user"></i> Full Name:</span>
                        <span class="customer-info-value">{{ $customer->name }}</span>
                    </div>
                    <div class="customer-info-row">
                        <span class="customer-info-label"><i class="fas fa-envelope"></i> Email Address:</span>
                        <span class="customer-info-value">{{ $customer->email }}</span>
                    </div>
                    <div class="customer-info-row">
                        <span class="customer-info-label"><i class="fas fa-phone"></i> Phone Number:</span>
                        <span class="customer-info-value">{{ $customer->phone ?? 'Not provided' }}</span>
                    </div>
                    <div class="customer-info-row">
                        <span class="customer-info-label"><i class="fas fa-calendar-alt"></i> Registered:</span>
                        <span class="customer-info-value">{{ $customer->created_at->format('M d, Y H:i') }}</span>
                    </div>
                </div>
                
                <div class="customer-divider"></div>
                
                <div class="customer-info-grid">
                    <div class="customer-info-row">
                        <span class="customer-info-label"><i class="fas fa-map-marker-alt"></i> Address:</span>
                        <span class="customer-info-value">{{ $customer->address ?? 'Not provided' }}</span>
                    </div>
                    <div class="customer-info-row">
                        <span class="customer-info-label"><i class="fas fa-city"></i> City:</span>
                        <span class="customer-info-value">{{ $customer->city ?? 'Not provided' }}</span>
                    </div>
                    <div class="customer-info-row">
                        <span class="customer-info-label"><i class="fas fa-mail-bulk"></i> Postal Code:</span>
                        <span class="customer-info-value">{{ $customer->postal_code ?? 'Not provided' }}</span>
                    </div>
                    <div class="customer-info-row">
                        <span class="customer-info-label"><i class="fas fa-globe"></i> Country:</span>
                        <span class="customer-info-value">{{ $customer->country ?? 'Not provided' }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Send Email Card -->
        <div class="customer-detail-card mt-4">
            <div class="customer-detail-header">
                <h5><i class="fas fa-envelope"></i> Send Email</h5>
            </div>
            <div class="customer-detail-body">
                <form action="{{ route('admin.customers.sendEmail', $customer->id) }}" method="POST">
                    @csrf
                    <div class="customer-form-group">
                        <label class="customer-form-label">Subject</label>
                        <input type="text" name="subject" class="customer-form-input" placeholder="Enter email subject" required>
                    </div>
                    <div class="customer-form-group">
                        <label class="customer-form-label">Message</label>
                        <textarea name="message" class="customer-form-textarea" rows="5" placeholder="Type your message here..." required></textarea>
                    </div>
                    <button type="submit" class="customer-send-btn">
                        <i class="fas fa-paper-plane"></i> Send Email
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-8">
        <!-- Order History Card -->
        <div class="customer-detail-card">
            <div class="customer-detail-header">
                <h5><i class="fas fa-shopping-bag"></i> Order History</h5>
                <span class="customer-order-count">{{ $orders->count() }} total orders</span>
            </div>
            <div class="customer-detail-body">
                @if($orders->count() > 0)
                    <div class="table-responsive">
                        <table class="customer-orders-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <div class="customer-order-number">{{ $order->order_number }}</div>
                                    </td>
                                    <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="customer-order-price">€{{ number_format($order->total, 2) }}</td>
                                    <td>
                                        @php
                                            $statusClass = 'customer-order-status-pending';
                                            if($order->status == 'delivered') $statusClass = 'customer-order-status-delivered';
                                            elseif($order->status == 'processing') $statusClass = 'customer-order-status-processing';
                                            elseif($order->status == 'shipped') $statusClass = 'customer-order-status-shipped';
                                            elseif($order->status == 'cancelled') $statusClass = 'customer-order-status-cancelled';
                                        @endphp
                                        <span class="customer-order-status {{ $statusClass }}">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.orders.show', $order->id) }}" class="customer-view-btn" title="View Order">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="customer-empty-orders">
                        <i class="fas fa-shopping-bag"></i>
                        <h4>No Orders Yet</h4>
                        <p>This customer hasn't placed any orders</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    /* Customer Detail Card */
    .customer-detail-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }
    
    .customer-detail-header {
        padding: 20px 25px;
        background: linear-gradient(135deg, #f8f9fa 0%, #fff 100%);
        border-bottom: 1px solid #eef2f7;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .customer-detail-header h5 {
        font-size: 16px;
        font-weight: 600;
        margin: 0;
        color: #1f2937;
    }
    
    .customer-detail-header h5 i {
        color: #e91e63;
        margin-right: 8px;
    }
    
    .customer-detail-body {
        padding: 25px;
    }
    
    /* Customer Avatar */
    .customer-avatar-large {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #667eea, #764ba2);
        border-radius: 25px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 40px;
        margin: 0 auto 20px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    /* Status Badge */
    .customer-status-badge {
        display: inline-block;
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }
    
    .customer-status-active {
        background: #d1fae5;
        color: #059669;
    }
    
    .customer-status-inactive {
        background: #fee2e2;
        color: #dc2626;
    }
    
    /* Info Grid */
    .customer-info-grid {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }
    
    .customer-info-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #eef2f7;
    }
    
    .customer-info-label {
        font-weight: 600;
        color: #1f2937;
        font-size: 13px;
    }
    
    .customer-info-label i {
        width: 20px;
        color: #e91e63;
        margin-right: 8px;
    }
    
    .customer-info-value {
        color: #6b7280;
        font-size: 13px;
    }
    
    .customer-divider {
        height: 1px;
        background: #eef2f7;
        margin: 15px 0;
    }
    
    /* Form Styles */
    .customer-form-group {
        margin-bottom: 20px;
    }
    
    .customer-form-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 8px;
    }
    
    .customer-form-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .customer-form-input:focus {
        outline: none;
        border-color: #e91e63;
        box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
    }
    
    .customer-form-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        font-size: 14px;
        transition: all 0.3s ease;
        resize: vertical;
        min-height: 120px;
    }
    
    .customer-form-textarea:focus {
        outline: none;
        border-color: #e91e63;
        box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
    }
    
    .customer-send-btn {
        background: linear-gradient(135deg, #e91e63, #c2185b);
        border: none;
        border-radius: 12px;
        padding: 12px 24px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        cursor: pointer;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    
    .customer-send-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(233, 30, 99, 0.3);
    }
    
    /* Order Count */
    .customer-order-count {
        background: #f1f5f9;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        color: #1f2937;
    }
    
    /* Orders Table */
    .customer-orders-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .customer-orders-table th {
        padding: 12px;
        background: #f8f9fa;
        font-weight: 600;
        font-size: 13px;
        color: #1f2937;
        border-bottom: 1px solid #eef2f7;
    }
    
    .customer-orders-table td {
        padding: 12px;
        border-bottom: 1px solid #eef2f7;
        vertical-align: middle;
    }
    
    .customer-order-number {
        font-weight: 600;
        color: #1f2937;
    }
    
    .customer-order-price {
        font-weight: 700;
        color: #e91e63;
    }
    
    /* Order Status */
    .customer-order-status {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        text-transform: capitalize;
    }
    
    .customer-order-status-pending {
        background: #fef3c7;
        color: #d97706;
    }
    
    .customer-order-status-processing {
        background: #dbeafe;
        color: #2563eb;
    }
    
    .customer-order-status-shipped {
        background: #e0e7ff;
        color: #4f46e5;
    }
    
    .customer-order-status-delivered {
        background: #d1fae5;
        color: #059669;
    }
    
    .customer-order-status-cancelled {
        background: #fee2e2;
        color: #dc2626;
    }
    
    /* View Button */
    .customer-view-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #fef3c7;
        color: #d97706;
        transition: all 0.3s ease;
        text-decoration: none;
    }
    
    .customer-view-btn:hover {
        background: #f59e0b;
        color: white;
        transform: translateY(-2px);
    }
    
    /* Empty Orders */
    .customer-empty-orders {
        text-align: center;
        padding: 40px;
    }
    
    .customer-empty-orders i {
        font-size: 48px;
        color: #cbd5e1;
        margin-bottom: 15px;
    }
    
    .customer-empty-orders h4 {
        font-size: 18px;
        color: #1f2937;
        margin-bottom: 8px;
    }
    
    .customer-empty-orders p {
        color: #6b7280;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .customer-info-row {
            flex-direction: column;
            text-align: center;
            gap: 8px;
        }
        
        .customer-avatar-large {
            width: 70px;
            height: 70px;
            font-size: 28px;
            border-radius: 18px;
        }
        
        .customer-detail-header {
            flex-direction: column;
            text-align: center;
        }
        
        .customer-orders-table {
            min-width: 500px;
        }
    }
</style>
@endpush
@endsection