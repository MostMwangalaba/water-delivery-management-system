<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use App\Models\Inventory;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }
        
        $totalCustomers = User::where('role', 'customer')->count();
        $totalDrivers = User::where('role', 'driver')->count();
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $deliveredOrders = Order::where('status', 'delivered')->count();
        $totalRevenue = Order::where('status', 'delivered')->sum('total_amount');
        
        $recentOrders = Order::with(['customer', 'driver'])
            ->latest()
            ->take(10)
            ->get();
        
        $inventory = Inventory::first();
        $lowStock = $inventory && $inventory->isLowStock();
        
        // Fix: Use 'feedbacks' table (plural)
        $recentFeedbacks = Feedback::with(['customer', 'order'])
            ->latest()
            ->take(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'totalCustomers', 'totalDrivers', 'totalOrders', 
            'pendingOrders', 'deliveredOrders', 'totalRevenue',
            'recentOrders', 'lowStock', 'recentFeedbacks', 'inventory'
        ));
    }
}
