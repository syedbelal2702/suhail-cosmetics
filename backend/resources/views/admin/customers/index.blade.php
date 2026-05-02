@extends('layouts.admin')

@section('title', 'Customers')

@section('content')
<div class="page-header">
    <h1 class="page-title">Customers Management</h1>
</div>

<!-- Stats Cards -->
<div class="customers-stats-grid">
    <div class="customers-stat-card total">
        <div class="customers-stat-icon total">
            <i class="fas fa-users"></i>
        </div>
        <div class="customers-stat-info">
            <h3>{{ $totalCustomers }}</h3>
            <p>Total Customers</p>
        </div>
        <div class="customers-stat-trend up">
            <i class="fas fa-arrow-up"></i>
            <span>+12% from last month</span>
        </div>
    </div>

    <div class="customers-stat-card active">
        <div class="customers-stat-icon active">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="customers-stat-info">
            <h3>{{ $activeCustomers }}</h3>
            <p>Active Customers</p>
        </div>
        <div class="customers-stat-trend up">
            <i class="fas fa-arrow-up"></i>
            <span>+5 this week</span>
        </div>
    </div>

    <div class="customers-stat-card inactive">
        <div class="customers-stat-icon inactive">
            <i class="fas fa-user-slash"></i>
        </div>
        <div class="customers-stat-info">
            <h3>{{ $inactiveCustomers }}</h3>
            <p>Inactive Customers</p>
        </div>
        <div class="customers-stat-trend down">
            <i class="fas fa-arrow-down"></i>
            <span>-2 this week</span>
        </div>
    </div>
</div>

<!-- Search and Filter -->
<div class="customers-filter-card">
    <div class="customers-filter-header">
        <h5><i class="fas fa-filter"></i> Filter Customers</h5>
        @if(request('search') || request('status') != 'all')
            <a href="{{ route('admin.customers.index') }}" class="clear-filters-btn">
                <i class="fas fa-times"></i> Clear All
            </a>
        @endif
    </div>
    
    <form method="GET">
        <div class="row g-3">
            <div class="col-md-5">
                <input type="text" name="search" class="filter-input" 
                       placeholder="Search by name, email, or phone..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="filter-input">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="date_from" class="filter-input" value="{{ request('date_from') }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="filter-btn w-100">
                    <i class="fas fa-search"></i> Apply Filters
                </button>
            </div>
        </div>
        
        @if(request('search') || request('status') != 'all' || request('date_from') || request('date_to'))
        <div class="customers-active-filters">
            <span class="customers-active-filters-label">Active Filters:</span>
            @if(request('search'))
                <span class="customers-filter-tag">
                    <i class="fas fa-search"></i> {{ request('search') }}
                    <a href="?{{ http_build_query(array_merge(request()->except('search'), ['search' => null])) }}" class="remove-filter">×</a>
                </span>
            @endif
            @if(request('status') && request('status') != 'all')
                <span class="customers-filter-tag">
                    <i class="fas fa-filter"></i> Status: {{ ucfirst(request('status')) }}
                    <a href="?{{ http_build_query(array_merge(request()->except('status'), ['status' => 'all'])) }}" class="remove-filter">×</a>
                </span>
            @endif
            @if(request('date_from'))
                <span class="customers-filter-tag">
                    <i class="fas fa-calendar-alt"></i> From: {{ request('date_from') }}
                    <a href="?{{ http_build_query(array_merge(request()->except('date_from'), ['date_from' => null])) }}" class="remove-filter">×</a>
                </span>
            @endif
            @if(request('date_to'))
                <span class="customers-filter-tag">
                    <i class="fas fa-calendar-alt"></i> To: {{ request('date_to') }}
                    <a href="?{{ http_build_query(array_merge(request()->except('date_to'), ['date_to' => null])) }}" class="remove-filter">×</a>
                </span>
            @endif
        </div>
        @endif
    </form>
</div>

<!-- Customers Table -->
<div class="customers-table-container">
    <table class="customers-table">
        <thead>
            <tr>
                <th>Customer</th>
                <th>Contact Info</th>
                <th>Registered</th>
                <th>Orders</th>
                <th>Status</th>
                <th width="140">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($customers as $customer)
            <tr>
                <td>
                    <div class="customers-product-cell">
                        <div class="customers-avatar">
                            {{ strtoupper(substr($customer->name, 0, 1)) }}
                        </div>
                        <div class="customers-product-details">
                            <div class="customers-product-name">{{ $customer->name }}</div>
                            <div class="customers-product-meta">ID: #{{ $customer->id }}</div>
                        </div>
                    </div>
                </td>
                <td>
                    <div class="customers-product-details">
                        <div class="customers-product-name">{{ $customer->email }}</div>
                        <div class="customers-product-meta">{{ $customer->phone ?? 'No phone number' }}</div>
                    </div>
                </td>
                <td>{{ $customer->created_at->format('M d, Y') }}</td>
                <td>
                    <span class="stock-badge stock-high">{{ $customer->ordersCount ?? 0 }} orders</span>
                </td>
                <td>
                    @if($customer->is_active)
                        <span class="customers-status-active">Active</span>
                    @else
                        <span class="customers-status-inactive">Inactive</span>
                    @endif
                </td>
                <td>
                    <div class="customers-action-buttons">
                        <a href="{{ route('admin.customers.show', $customer->id) }}" class="customers-btn-action customers-btn-edit" title="View Details">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('admin.customers.edit', $customer->id) }}" class="customers-btn-action customers-btn-edit" title="Edit">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.customers.toggleStatus', $customer->id) }}" method="POST" style="display:inline">
                            @csrf
                            <button type="submit" class="customers-btn-action {{ $customer->is_active ? 'customers-btn-delete' : 'customers-btn-edit' }}" title="{{ $customer->is_active ? 'Disable' : 'Enable' }}">
                                <i class="fas {{ $customer->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                            </button>
                        </form>
                        <form action="{{ route('admin.customers.destroy', $customer->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="customers-btn-action customers-btn-delete" onclick="return confirm('Delete this customer?')" title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5">
                    <i class="fas fa-users fa-3x" style="color: #ccc; margin-bottom: 15px;"></i>
                    <p>No customers found</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Pagination -->
<div class="pagination-wrapper">
    {{ $customers->appends(request()->query())->links() }}
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/customers.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endpush
@endsection