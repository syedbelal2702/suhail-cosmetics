@extends('layouts.admin')

@section('title', 'Sales Reports')

@section('content')
<div class="page-header">
    <h1 class="page-title">Sales Reports</h1>
    <a href="{{ route('admin.reports.index') }}" class="report-back-btn">
        <i class="fas fa-arrow-left"></i> Back to Reports
    </a>
</div>

<div class="report-filter-card">
    <form method="GET" class="row align-items-end">
        <div class="col-md-4">
            <label class="report-filter-label">Period</label>
            <select name="period" class="report-filter-select" onchange="this.form.submit()">
                <option value="daily" {{ request('period') == 'daily' ? 'selected' : '' }}>Daily</option>
                <option value="weekly" {{ request('period') == 'weekly' ? 'selected' : '' }}>Weekly</option>
                <option value="monthly" {{ request('period') == 'monthly' ? 'selected' : '' }}>Monthly</option>
            </select>
        </div>
        <div class="col-md-4">
            <label class="report-filter-label">Year</label>
            <select name="year" class="report-filter-select" onchange="this.form.submit()">
                @for($i = 2020; $i <= date('Y'); $i++)
                    <option value="{{ $i }}" {{ request('year', date('Y')) == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
            </select>
        </div>
    </form>
</div>

<div class="report-chart-card">
    <div class="report-chart-header">
        <h5><i class="fas fa-chart-bar"></i> Sales Overview</h5>
        <span class="stock-badge stock-high">{{ ucfirst(request('period', 'monthly')) }} Report</span>
    </div>
    <div class="report-chart-body">
        <canvas id="salesChart" height="100"></canvas>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    fetch('{{ route("admin.reports.sales.data", ["period" => request("period", "monthly"), "year" => request("year", date("Y"))]) }}')
        .then(response => response.json())
        .then(data => {
            const ctx = document.getElementById('salesChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.map(item => item.month || item.date || item.week),
                    datasets: [{
                        label: 'Sales (€)',
                        data: data.map(item => item.total),
                        backgroundColor: 'rgba(233, 30, 99, 0.6)',
                        borderColor: '#e91e63',
                        borderWidth: 2,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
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
        });
</script>
@endpush

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/reports.css') }}">
@endpush
@endsection