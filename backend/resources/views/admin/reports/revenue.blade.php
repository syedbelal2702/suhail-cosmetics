@extends('layouts.admin')

@section('title', 'Revenue Reports')

@section('content')
<div class="page-header">
    <h1 class="page-title">Revenue Reports</h1>
    <a href="{{ route('admin.reports.index') }}" class="report-back-btn">
        <i class="fas fa-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="report-stats-grid">
    <div class="report-stat-card">
        <div class="report-stat-icon success">
            <i class="fas fa-chart-line"></i>
        </div>
        <div class="report-stat-info">
            <h3>€{{ number_format($totalRevenue, 2) }}</h3>
            <p>Total Revenue</p>
        </div>
    </div>
    
    <div class="report-stat-card">
        <div class="report-stat-icon primary">
            <i class="fas fa-calculator"></i>
        </div>
        <div class="report-stat-info">
            <h3>€{{ number_format($averageOrderValue, 2) }}</h3>
            <p>Average Order Value</p>
        </div>
    </div>
    
    <div class="report-stat-card">
        <div class="report-stat-icon info">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <div class="report-stat-info">
            <h3>{{ number_format($totalOrders) }}</h3>
            <p>Total Orders</p>
        </div>
    </div>
    
    <div class="report-stat-card">
        <div class="report-stat-icon warning">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="report-stat-info">
            <h3>{{ number_format($completedOrders) }}</h3>
            <p>Completed Orders</p>
        </div>
    </div>
</div>

<div class="report-chart-card">
    <div class="report-chart-header">
        <h5><i class="fas fa-chart-line"></i> Monthly Revenue Trend</h5>
        <span class="stock-badge stock-high">{{ date('Y') }}</span>
    </div>
    <div class="report-chart-body">
        <canvas id="revenueChart" height="100"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            datasets: [{
                label: 'Revenue (€)',
                data: {{ json_encode($monthlyRevenue) }},
                backgroundColor: 'rgba(233, 30, 99, 0.1)',
                borderColor: '#e91e63',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#e91e63',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '€' + context.parsed.y.toLocaleString();
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return '€' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/reports.css') }}">
@endpush
@endsection