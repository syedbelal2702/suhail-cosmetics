@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-container">
    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon products">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalProducts }}</h3>
                <p>Total Products</p>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                <span>+12% from last month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon categories">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalCategories }}</h3>
                <p>Categories</p>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                <span>+3 new this month</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon brands">
                <i class="fas fa-building"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalBrands }}</h3>
                <p>Brands</p>
            </div>
            <div class="stat-trend">
                <i class="fas fa-minus"></i>
                <span>No change</span>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orders">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalOrders }}</h3>
                <p>Total Orders</p>
            </div>
            <div class="stat-trend up">
                <i class="fas fa-arrow-up"></i>
                <span>+8% this week</span>
            </div>
        </div>
    </div>

    <!-- Stock Alert Cards - Modern Design -->
    <div class="stock-alerts-grid">
        <!-- Low Stock Card -->
        <div class="stock-alert-card low-stock">
            <div class="stock-alert-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="stock-alert-info">
                <h3>{{ $lowStockCount ?? 0 }}</h3>
                <p>Low Stock Products</p>
                <small>Products with ≤10 units</small>
            </div>
            <div class="stock-alert-trend">
                <i class="fas fa-arrow-down"></i>
                <span>Needs attention</span>
            </div>
        </div>

        <!-- Out of Stock Card -->
        <div class="stock-alert-card out-of-stock">
            <div class="stock-alert-icon">
                <i class="fas fa-ban"></i>
            </div>
            <div class="stock-alert-info">
                <h3>{{ $outOfStockCount ?? 0 }}</h3>
                <p>Out of Stock</p>
                <small>Products with 0 units</small>
            </div>
            <div class="stock-alert-trend">
                <i class="fas fa-arrow-up"></i>
                <span>Urgent!</span>
            </div>
        </div>
    </div>

    <!-- Low Stock Products Table - Modern Design -->
    @if(isset($lowStockProducts) && $lowStockProducts->count() > 0)
    <div class="recent-card mt-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-exclamation-triangle" style="color: #ea580c;"></i> Low Stock Alert</h5>
            <span class="stock-count-badge">{{ $lowStockProducts->count() }} products need restock</span>
        </div>
        <div class="card-body p-0">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>SKU</th>
                        <th>Current Stock</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($lowStockProducts as $product)
                    <tr>
                        <td>
                            <div class="product-info">
                                @if($product->primary_image)
                                    <img src="{{ asset($product->primary_image->image_path) }}" class="product-img" alt="{{ $product->name }}">
                                @else
                                    <div class="product-img" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                        <i class="fas fa-image" style="color: #ccc;"></i>
                                    </div>
                                @endif
                                <div>
                                    <div class="product-name">{{ Str::limit($product->name, 40) }}</div>
                                    <div class="product-sku">ID: #{{ $product->id }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->sku }}</td>
                        <td>
                            <span class="stock-warning-badge">
                                <i class="fas fa-box"></i> {{ $product->stock }} units left
                            </span>
                        </td>
                        <td>
                            @if($product->stock <= 0)
                                <span class="status-badge status-cancelled">Out of Stock</span>
                            @elseif($product->stock <= 5)
                                <span class="status-badge status-pending">Critical Stock</span>
                            @else
                                <span class="status-badge status-processing">Low Stock</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="action-btn-small">
                                <i class="fas fa-boxes"></i> Restock
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer-custom">
            <a href="{{ route('admin.products.index') }}" class="view-all-link">
                View All Products <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
    @else
    <div class="recent-card mt-4">
        <div class="card-body text-center py-4">
            <i class="fas fa-check-circle fa-3x" style="color: #10b981; margin-bottom: 15px;"></i>
            <h5 style="color: #10b981;">All Products Have Sufficient Stock! 🎉</h5>
            <p class="text-muted">No low stock alerts at this time</p>
        </div>
    </div>
    @endif

    <!-- Recent Activity Section -->
    <div class="recent-section">
        <!-- Recent Products -->
        <div class="recent-card">
            <div class="card-header-custom">
                <h5><i class="fas fa-clock"></i> Recent Products</h5>
                <i class="fas fa-box"></i>
            </div>
            <div class="card-body p-0">
                <table class="table-modern">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>SKU</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(\App\Models\Product::latest()->limit(5)->get() as $product)
                        <tr>
                            <td>
                                <div class="product-info">
                                    @if($product->primary_image)
                                        <img src="{{ asset($product->primary_image->image_path) }}" class="product-img" alt="{{ $product->name }}">
                                    @else
                                        <div class="product-img" style="background: #f0f0f0; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-image" style="color: #ccc;"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="product-name">{{ Str::limit($product->name, 30) }}</div>
                                        <div class="product-sku">Added {{ $product->created_at->diffForHumans() }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $product->sku }}</td>
                            <td class="price-tag">€{{ number_format($product->price, 2) }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">No products found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer-custom">
                <a href="{{ route('admin.products.index') }}" class="view-all-link">
                    View All Products <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="recent-card">
            <div class="card-header-custom">
                <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
                <i class="fas fa-rocket"></i>
            </div>
            <div class="card-body">
                <div class="actions-grid">
                    <a href="{{ route('admin.products.create') }}" class="action-btn action-btn-primary">
                        <i class="fas fa-plus"></i>
                        <span>Add New Product</span>
                        <i class="fas fa-arrow-right arrow"></i>
                    </a>
                    
                    <a href="{{ route('admin.categories.create') }}" class="action-btn">
                        <i class="fas fa-tag"></i>
                        <span>Add New Category</span>
                        <i class="fas fa-arrow-right arrow"></i>
                    </a>
                    
                    <a href="{{ route('admin.brands.create') }}" class="action-btn">
                        <i class="fas fa-building"></i>
                        <span>Add New Brand</span>
                        <i class="fas fa-arrow-right arrow"></i>
                    </a>
                    
                    <a href="{{ route('admin.orders.index') }}" class="action-btn">
                        <i class="fas fa-shopping-cart"></i>
                        <span>View Orders</span>
                        <i class="fas fa-arrow-right arrow"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="recent-card mt-4">
        <div class="card-header-custom">
            <h5><i class="fas fa-truck"></i> Recent Orders</h5>
            <i class="fas fa-clock"></i>
        </div>
        <div class="card-body p-0">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse(\App\Models\Order::latest()->limit(5)->get() as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer_name }}</td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td class="price-tag">€{{ number_format($order->total, 2) }}</td>
                        <td>
                            <span class="status-badge status-{{ $order->status }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-4">No orders found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer-custom">
            <a href="{{ route('admin.orders.index') }}" class="view-all-link">
                View All Orders <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</div>

<style>
/* Stock Alerts Grid */
.stock-alerts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 24px;
    margin-bottom: 32px;
}

/* Stock Alert Card */
.stock-alert-card {
    background: white;
    border-radius: 20px;
    padding: 24px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.stock-alert-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
}

.stock-alert-card.low-stock::before {
    background: linear-gradient(90deg, #f59e0b, #ea580c);
}

.stock-alert-card.out-of-stock::before {
    background: linear-gradient(90deg, #ef4444, #dc2626);
}

.stock-alert-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
}

.stock-alert-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stock-alert-card.low-stock .stock-alert-icon {
    background: linear-gradient(135deg, #fef3c7, #fed7aa);
    color: #ea580c;
}

.stock-alert-card.out-of-stock .stock-alert-icon {
    background: linear-gradient(135deg, #fee2e2, #fecaca);
    color: #dc2626;
}

.stock-alert-icon i {
    font-size: 28px;
}

.stock-alert-info {
    flex: 1;
}

.stock-alert-info h3 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 4px;
}

.stock-alert-card.low-stock .stock-alert-info h3 {
    color: #ea580c;
}

.stock-alert-card.out-of-stock .stock-alert-info h3 {
    color: #dc2626;
}

.stock-alert-info p {
    font-size: 14px;
    font-weight: 500;
    margin: 0;
}

.stock-alert-info small {
    font-size: 11px;
    color: #6b7280;
}

.stock-alert-trend {
    font-size: 12px;
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 20px;
}

.stock-alert-card.low-stock .stock-alert-trend {
    background: #fef3c7;
    color: #ea580c;
}

.stock-alert-card.out-of-stock .stock-alert-trend {
    background: #fee2e2;
    color: #dc2626;
}

/* Stock Warning Badge */
.stock-warning-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fef3c7;
    color: #ea580c;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
}

/* Action Button Small */
.action-btn-small {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: #e91e63;
    color: white;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s;
}

.action-btn-small:hover {
    background: #c2185b;
    transform: translateY(-2px);
    color: white;
}

/* Stock Count Badge */
.stock-count-badge {
    background: #fef3c7;
    color: #ea580c;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.card-footer-custom {
    padding: 15px 20px;
    border-top: 1px solid #eef2f7;
    text-align: center;
}

.view-all-link {
    color: var(--primary);
    text-decoration: none;
    font-size: 13px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.view-all-link:hover {
    color: var(--primary-dark);
    transform: translateX(5px);
}

.status-badge {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: capitalize;
}

.status-pending {
    background: #fef3c7;
    color: #d97706;
}

.status-processing {
    background: #dbeafe;
    color: #2563eb;
}

.status-shipped {
    background: #e0e7ff;
    color: #4f46e5;
}

.status-delivered {
    background: #d1fae5;
    color: #059669;
}

.status-cancelled {
    background: #fee2e2;
    color: #dc2626;
}

/* Responsive */
@media (max-width: 768px) {
    .stock-alerts-grid {
        grid-template-columns: 1fr;
        gap: 16px;
    }
    
    .stock-alert-card {
        padding: 18px;
    }
    
    .stock-alert-icon {
        width: 45px;
        height: 45px;
    }
    
    .stock-alert-icon i {
        font-size: 20px;
    }
    
    .stock-alert-info h3 {
        font-size: 24px;
    }
}

@media (max-width: 576px) {
    .stock-alert-card {
        flex-direction: column;
        text-align: center;
    }
    
    .action-btn-small {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection