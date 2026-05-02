@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="orders-header">
    <div class="page-header">
        <h1 class="page-title">Orders Management</h1>
    </div>
</div>

<!-- Status Tabs -->
<div class="status-tabs">
    <a href="{{ route('admin.orders.index', ['status' => 'all']) }}" 
       class="status-tab {{ request('status') == 'all' || !request('status') ? 'active' : '' }}">
        <i class="fas fa-list"></i> All Orders
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" 
       class="status-tab {{ request('status') == 'pending' ? 'active' : '' }}">
        <i class="fas fa-clock"></i> Pending
        <span class="badge">{{ $statusCounts['pending'] }}</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" 
       class="status-tab {{ request('status') == 'processing' ? 'active' : '' }}">
        <i class="fas fa-spinner"></i> Processing
        <span class="badge">{{ $statusCounts['processing'] }}</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" 
       class="status-tab {{ request('status') == 'shipped' ? 'active' : '' }}">
        <i class="fas fa-truck"></i> Shipped
        <span class="badge">{{ $statusCounts['shipped'] }}</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" 
       class="status-tab {{ request('status') == 'delivered' ? 'active' : '' }}">
        <i class="fas fa-check-circle"></i> Delivered
        <span class="badge">{{ $statusCounts['delivered'] }}</span>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" 
       class="status-tab {{ request('status') == 'cancelled' ? 'active' : '' }}">
        <i class="fas fa-times-circle"></i> Cancelled
        <span class="badge">{{ $statusCounts['cancelled'] }}</span>
    </a>
</div>

<!-- Search and Filter -->
<div class="filter-card">
    <form method="GET" class="row g-3">
        <div class="col-md-4">
            <input type="text" name="search" class="filter-input w-100" 
                   placeholder="Search by order #, name, email" value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <input type="date" name="date_from" class="filter-input w-100" value="{{ request('date_from') }}">
        </div>
        <div class="col-md-3">
            <input type="date" name="date_to" class="filter-input w-100" value="{{ request('date_to') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="filter-btn">
                <i class="fas fa-search"></i> Filter
            </button>
        </div>
    </form>
</div>

<div class="orders-table-container">
    <table class="orders-table">
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tracking</th>
                <th width="100">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>
                    <div class="order-number">{{ $order->order_number }}</div>
                </td>
                <td>
                    <div class="customer-info">
                        <span class="customer-name">{{ $order->customer_name }}</span>
                        <span class="customer-email">{{ $order->customer_email }}</span>
                    </div>
                </td>
                <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                <td class="order-total">€{{ number_format($order->total, 2) }}</td>
                <td>
                    <select class="status-select status-update" data-order-id="{{ $order->id }}">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </td>
                <td>
                    @if($order->tracking_number)
                        <span class="tracking-badge">
                            <i class="fas fa-truck"></i> {{ $order->tracking_number }}
                        </span>
                    @else
                        <span class="text-muted">—</span>
                    @endif
                </td>
                <td>
                    <div class="action-buttons">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-action btn-edit">
                            <i class="fas fa-eye"></i>
                        </a>
                        <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action btn-delete" onclick="return confirm('Delete this order?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="empty-orders">
                    <i class="fas fa-shopping-cart"></i>
                    <h4>No Orders Found</h4>
                    <p>Orders will appear here when customers make purchases</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="pagination-wrapper">
    {{ $orders->appends(request()->query())->links() }}
</div>

@push('scripts')
<script>
    document.querySelectorAll('.status-update').forEach(select => {
        select.addEventListener('change', function() {
            const orderId = this.dataset.orderId;
            const status = this.value;
            
            fetch(`/admin/orders/${orderId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ status: status })
            }).then(response => {
                if (response.ok) {
                    location.reload();
                }
            });
        });
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/orders.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endpush
@endsection