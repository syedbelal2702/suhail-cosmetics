<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }
    
    public function sales(Request $request)
    {
        $period = $request->get('period', 'monthly');
        $year = $request->get('year', date('Y'));
        
        $salesData = [];
        
        if ($period == 'daily') {
            for ($i = 1; $i <= 30; $i++) {
                $date = date('Y-m-d', strtotime("-$i days"));
                $total = Order::whereDate('created_at', $date)->sum('total');
                $salesData[] = [
                    'date' => $date,
                    'total' => $total
                ];
            }
        } elseif ($period == 'weekly') {
            for ($i = 1; $i <= 12; $i++) {
                $start = date('Y-m-d', strtotime("-$i weeks"));
                $end = date('Y-m-d', strtotime("-$i weeks +6 days"));
                $total = Order::whereBetween('created_at', [$start, $end])->sum('total');
                $salesData[] = [
                    'week' => "Week " . $i,
                    'total' => $total
                ];
            }
        } else {
            // monthly
            for ($i = 1; $i <= 12; $i++) {
                $total = Order::whereYear('created_at', $year)
                    ->whereMonth('created_at', $i)
                    ->sum('total');
                $salesData[] = [
                    'month' => date('F', mktime(0, 0, 0, $i, 1)),
                    'total' => $total
                ];
            }
        }
        
        return response()->json($salesData);
    }
    
    public function topProducts()
    {
        $topProducts = OrderItem::select(
                'product_id',
                'product_name',
                DB::raw('SUM(quantity) as total_quantity'),
                DB::raw('SUM(total) as total_revenue')
            )
            ->groupBy('product_id', 'product_name')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.reports.top-products', compact('topProducts'));
    }
    
    public function customers()
    {
        $totalCustomers = User::where('role', 'customer')->count();
        $newCustomers = User::where('role', 'customer')
            ->whereMonth('created_at', date('m'))
            ->count();
        
        $customersWithOrders = User::where('role', 'customer')
            ->whereHas('orders')
            ->count();
        
        $topCustomers = User::where('role', 'customer')
            ->withSum('orders', 'total')
            ->orderBy('orders_sum_total', 'desc')
            ->limit(10)
            ->get();
        
        return view('admin.reports.customers', compact('totalCustomers', 'newCustomers', 'customersWithOrders', 'topCustomers'));
    }
    
    public function revenue()
    {
        $totalRevenue = Order::sum('total');
        $averageOrderValue = Order::avg('total');
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'delivered')->count();
        
        // Monthly revenue chart
        $monthlyRevenue = [];
        for ($i = 1; $i <= 12; $i++) {
            $monthlyRevenue[] = Order::whereYear('created_at', date('Y'))
                ->whereMonth('created_at', $i)
                ->sum('total');
        }
        
        return view('admin.reports.revenue', compact(
            'totalRevenue', 'averageOrderValue', 'totalOrders', 
            'completedOrders', 'monthlyRevenue'
        ));
    }
    
    public function exportSales(Request $request)
    {
        $orders = Order::with('items')->orderBy('created_at', 'desc')->get();
        
        $csvFileName = 'sales_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=$csvFileName",
        ];
        
        $callback = function() use ($orders) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Order #', 'Customer', 'Date', 'Total', 'Status']);
            
            foreach ($orders as $order) {
                fputcsv($file, [
                    $order->order_number,
                    $order->customer_name,
                    $order->created_at->format('Y-m-d'),
                    $order->total,
                    $order->status
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    public function salesView()
{
    return view('admin.reports.sales');
}
}