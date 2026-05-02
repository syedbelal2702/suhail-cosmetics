@extends('layouts.admin')

@section('title', 'Customer Reports')

@section('content')
<div class="page-header">
    <h1 class="page-title">Customer Reports</h1>
    <a href="{{ route('admin.reports.index') }}" class="report-back-btn">
        <i class="fas fa-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="report-stats-grid">
    <div class="report-stat-card">
        <div class="report-stat-icon primary">
            <i class="fas fa-users"></i>
        </div>
        <div class="report-stat-info">
            <h3>{{ number_format($totalCustomers) }}</h3>
            <p>Total Customers</p>
        </div>
    </div>
    
    <div class="report-stat-card">
        <div class="report-stat-icon success">
            <i class="fas fa-user-plus"></i>
        </div>
        <div class="report-stat-info">
            <h3>{{ number_format($newCustomers) }}</h3>
            <p>New Customers (This Month)</p>
        </div>
    </div>
    
    <div class="report-stat-card">
        <div class="report-stat-icon info">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="report-stat-info">
            <h3>{{ number_format($customersWithOrders) }}</h3>
            <p>Customers with Orders</p>
        </div>
    </div>
</div>

<div class="report-chart-card">
    <div class="report-chart-header">
        <h5><i class="fas fa-crown"></i> Top Customers by Spending</h5>
        <span class="stock-badge stock-high">Highest Spenders</span>
    </div>
    <div class="report-chart-body">
        <div class="table-responsive">
            <table class="report-products-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Customer Name</th>
                        <th>Email</th>
                        <th>Total Spent</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topCustomers as $index => $customer)
                    <tr>
                        <td>
                            @if($index == 0)
                                <span class="rank-badge rank-1">🏆 {{ $index + 1 }}</span>
                            @elseif($index == 1)
                                <span class="rank-badge rank-2">🥈 {{ $index + 1 }}</span>
                            @elseif($index == 2)
                                <span class="rank-badge rank-3">🥉 {{ $index + 1 }}</span>
                            @else
                                <span class="rank-badge rank-other">{{ $index + 1 }}</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $customer->name }}</td>
                        <td>{{ $customer->email }}</td>
                        <td class="price-badge">€{{ number_format($customer->orders_sum_total ?? 0, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/reports.css') }}">
<link rel="stylesheet" href="{{ asset('css/admin/products.css') }}">
@endpush
@endsection