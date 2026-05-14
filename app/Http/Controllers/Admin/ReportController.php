<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'delivered')->count();
        
        $monthlyRevenue = Order::where('status', 'delivered')
            ->select(DB::raw('MONTH(order_date) as month'), DB::raw('SUM(total_amount) as revenue'))
            ->whereYear('order_date', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();
        
        $topCustomers = User::where('role', 'customer')
            ->withSum('orders', 'total_amount')
            ->orderBy('orders_sum_total_amount', 'desc')
            ->take(5)
            ->get();
        
        return view('admin.reports.index', compact('totalRevenue', 'totalOrders', 'completedOrders', 'monthlyRevenue', 'topCustomers'));
    }

    public function orders(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        $orders = Order::with(['customer', 'driver'])
            ->whereBetween('order_date', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('order_date', 'desc')
            ->get();
        
        $totalRevenue = $orders->where('status', 'delivered')->sum('total_amount');
        
        return view('admin.reports.orders', compact('orders', 'startDate', 'endDate', 'totalRevenue'));
    }

    public function exportPdf(Request $request)
    {
        // This will be implemented with a PDF package like DomPDF or Barryvdh/Laravel-DomPDF
        // For now, return a message
        return back()->with('info', 'PDF export feature coming soon. You can install laravel-dompdf package.');
    }

    public function exportExcel(Request $request)
    {
        // This will be implemented with an Excel package like Laravel Excel
        // For now, return a message
        return back()->with('info', 'Excel export feature coming soon. You can install laravel-excel package.');
    }
}
