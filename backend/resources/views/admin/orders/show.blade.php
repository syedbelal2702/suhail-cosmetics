@extends('layouts.admin')

@section('title', 'Order Details - ' . $order->order_number)

@section('content')
<div class="orders-header">
    <div class="page-header">
        <h1 class="page-title">Order Details: {{ $order->order_number }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="btn-secondary-modern">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Order Items -->
        <div class="order-details-card">
            <div class="order-details-header">
                <h5><i class="fas fa-boxes"></i> Order Items</h5>
                <span class="order-total">Total: €{{ number_format($order->total, 2) }}</span>
            </div>
            <div class="order-details-body">
                <div class="table-responsive">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>SKU</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->product_sku }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>€{{ number_format($item->price, 2) }}</td>
                                <td>€{{ number_format($item->total, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Subtotal:</strong></td>
                                <td>€{{ number_format($order->subtotal, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Shipping:</strong></td>
                                <td>€{{ number_format($order->shipping_cost, 2) }}</td>
                            </tr>
                            <tr class="table-active">
                                <td colspan="4" class="text-end"><strong>Grand Total:</strong></td>
                                <td><strong class="order-total">€{{ number_format($order->total, 2) }}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Order Status -->
        <div class="order-details-card">
            <div class="order-details-header">
                <h5><i class="fas fa-chart-line"></i> Order Status</h5>
            </div>
            <div class="order-details-body">
                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                    @csrf
                    <select name="status" class="status-select">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                    <button type="submit" class="filter-btn w-100 mt-2">Update Status</button>
                </form>
            </div>
        </div>
        
        <!-- Tracking Information -->
        <div class="order-details-card">
            <div class="order-details-header">
                <h5><i class="fas fa-truck"></i> Tracking Information</h5>
            </div>
            <div class="order-details-body">
                <form action="{{ route('admin.orders.updateTracking', $order->id) }}" method="POST">
                    @csrf
                    <input type="text" name="tracking_number" class="filter-input w-100" 
                           value="{{ $order->tracking_number }}" placeholder="Enter tracking number">
                    <button type="submit" class="filter-btn w-100 mt-2">Update Tracking</button>
                </form>
            </div>
        </div>
        
        <!-- Customer Information -->
        <div class="order-details-card">
            <div class="order-details-header">
                <h5><i class="fas fa-user"></i> Customer Information</h5>
            </div>
            <div class="order-details-body">
                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label">Name:</span>
                        <span class="info-value">{{ $order->customer_name }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email:</span>
                        <span class="info-value">{{ $order->customer_email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Phone:</span>
                        <span class="info-value">{{ $order->customer_phone }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Shipping Address -->
        <div class="order-details-card">
            <div class="order-details-header">
                <h5><i class="fas fa-map-marker-alt"></i> Shipping Address</h5>
            </div>
            <div class="order-details-body">
                <div class="info-grid">
                    <div class="info-row">
                        <span class="info-label">Address:</span>
                        <span class="info-value">{{ $order->shipping_address }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">City:</span>
                        <span class="info-value">{{ $order->city }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Postal Code:</span>
                        <span class="info-value">{{ $order->postal_code }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Country:</span>
                        <span class="info-value">{{ $order->country }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        @if($order->notes)
        <div class="order-details-card">
            <div class="order-details-header">
                <h5><i class="fas fa-sticky-note"></i> Order Notes</h5>
            </div>
            <div class="order-details-body">
                <p class="mb-0">{{ $order->notes }}</p>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="mt-4 text-center">
    <button onclick="window.print()" class="print-btn">
        <i class="fas fa-print"></i> Print Invoice
    </button>
</div>

<style>
    @media print {
        .sidebar, .top-bar, .print-btn, .filter-btn, .status-select, 
        .btn-secondary-modern, .action-buttons, form button {
            display: none !important;
        }
        .main-content {
            margin-left: 0 !important;
            padding: 0 !important;
        }
        .order-details-card {
            break-inside: avoid;
            box-shadow: none;
            border: 1px solid #ddd;
        }
    }
</style>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/orders.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endpush
@endsection