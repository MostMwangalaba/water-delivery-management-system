<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')
            ->with('customer')
            ->latest()
            ->paginate(20);
        
        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer)
    {
        if ($customer->role !== 'customer') {
            abort(404);
        }
        
        $orders = $customer->orders()->latest()->take(10)->get();
        
        return view('admin.customers.show', compact('customer', 'orders'));
    }
}
