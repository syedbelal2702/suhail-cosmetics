@extends('layouts.admin')

@section('title', 'Top Selling Products')

@section('content')
<div class="page-header">
    <h1 class="page-title">Top Selling Products</h1>
    <a href="{{ route('admin.reports.index') }}" class="report-back-btn">
        <i class="fas fa-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="report-chart-card">
    <div class="report-chart-header">
        <h5><i class="fas fa-trophy"></i> Best Performing Products</h5>
        <span class="stock-badge stock-high">Top 10 Products</span>
    </div>
    <div class="report-chart-body">
        <div class="table-responsive">
            <table class="report-products-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Product Name</th>
                        <th>Total Quantity Sold</th>
                        <th>Total Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topProducts as $index => $product)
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
                        <td class="fw-semibold">{{ $product->product_name }}</td>
                        <td>{{ number_format($product->total_quantity) }} units</td>
                        <td class="price-badge">€{{ number_format($product->total_revenue, 2) }}</td>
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