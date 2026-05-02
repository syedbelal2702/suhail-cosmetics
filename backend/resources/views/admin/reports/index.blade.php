@extends('layouts.admin')

@section('title', 'Reports & Analytics')

@section('content')
<div class="page-header">
    <h1 class="page-title">Reports & Analytics</h1>
</div>

<div class="reports-grid">
    <a href="{{ route('admin.reports.sales.view') }}" class="report-card sales">
        <div class="report-card-inner">
            <div class="report-icon">
                <i class="fas fa-chart-line"></i>
            </div>
            <h5>Sales Reports</h5>
            <p>Daily, Weekly, Monthly sales analysis</p>
        </div>
    </a>
    
    <a href="{{ route('admin.reports.top-products') }}" class="report-card products">
        <div class="report-card-inner">
            <div class="report-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <h5>Top Selling Products</h5>
            <p>Best performing products</p>
        </div>
    </a>
    
    <a href="{{ route('admin.reports.customers') }}" class="report-card customers">
        <div class="report-card-inner">
            <div class="report-icon">
                <i class="fas fa-users"></i>
            </div>
            <h5>Customer Reports</h5>
            <p>Customer analytics & insights</p>
        </div>
    </a>
    
    <a href="{{ route('admin.reports.revenue') }}" class="report-card revenue">
        <div class="report-card-inner">
            <div class="report-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <h5>Revenue Reports</h5>
            <p>Revenue analytics & trends</p>
        </div>
    </a>
</div>

<div class="report-export-card">
    <h5><i class="fas fa-download"></i> Quick Export</h5>
    <p class="text-muted mb-3">Export your sales data to CSV format</p>
    <a href="{{ route('admin.reports.export-sales') }}" class="report-export-btn">
        <i class="fas fa-file-csv"></i> Export Sales as CSV
    </a>
</div>

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/reports.css') }}">
@endpush
@endsection