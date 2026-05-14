<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Feedback;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $recentOrders = $user->orders()->latest()->take(5)->get();
        $pendingOrders = $user->orders()->where('status', '!=', 'delivered')
            ->where('status', '!=', 'cancelled')
            ->count();
        $totalOrders = $user->orders()->count();
        $totalSpent = $user->orders()->where('status', 'delivered')->sum('total_amount');
        
        $inventory = Inventory::first();
        
        return view('customer.dashboard', compact(
            'recentOrders', 'pendingOrders', 'totalOrders', 'totalSpent', 'inventory'
        ));
    }

    public function index()
    {
        $orders = Auth::user()->orders()->latest()->paginate(10);
        return view('customer.orders.index', compact('orders'));
    }

    public function create()
    {
        $inventory = Inventory::first();
        return view('customer.orders.create', compact('inventory'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'quantity_liters' => 'required|integer|min:1|max:1000',
            'delivery_address' => 'required|string',
            'delivery_phone' => 'required|string',
            'special_instructions' => 'nullable|string',
        ]);

        $inventory = Inventory::first();
        
        if ($inventory->stock_liters < $request->quantity_liters) {
            return back()->with('error', 'Insufficient stock available!');
        }

        $totalAmount = $request->quantity_liters * $inventory->price_per_liter;

        $order = Order::create([
            'customer_id' => Auth::id(),
            'quantity_liters' => $request->quantity_liters,
            'price_per_liter' => $inventory->price_per_liter,
            'total_amount' => $totalAmount,
            'delivery_address' => $request->delivery_address,
            'delivery_phone' => $request->delivery_phone,
            'special_instructions' => $request->special_instructions,
            'status' => 'pending',
            'order_date' => now(),
        ]);

        // Update inventory
        $inventory->updateStock($request->quantity_liters);

        // Update customer stats
        $customer = Auth::user()->customer;
        if ($customer) {
            $customer->increment('total_orders');
            $customer->increment('total_spent', $totalAmount);
        }

        return redirect()->route('customer.orders.show', $order)
            ->with('success', 'Order placed successfully! Order #: ' . $order->order_number);
    }

    public function show(Order $order)
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }
        
        $order->load(['driver', 'delivery', 'feedback']);
        
        return view('customer.orders.show', compact('order'));
    }

    public function cancel(Request $request, Order $order)
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }
        
        if (!$order->canBeCancelled()) {
            return back()->with('error', 'This order cannot be cancelled at this stage.');
        }

        $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
        ]);

        // Restore inventory
        $inventory = Inventory::first();
        $inventory->increment('stock_liters', $order->quantity_liters);

        return back()->with('success', 'Order cancelled successfully!');
    }

    public function destroy(Order $order)
    {
        // Check if the order belongs to the logged-in customer
        if ($order->customer_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }
        
        // Store order details for message
        $orderNumber = $order->order_number;
        $orderStatus = $order->status;
        $quantity = $order->quantity_liters;
        
        // Restore inventory ONLY for pending/confirmed orders (stock was deducted)
        if ($orderStatus == 'pending' || $orderStatus == 'confirmed') {
            $inventory = Inventory::first();
            if ($inventory) {
                $inventory->increment('stock_liters', $quantity);
            }
        }
        
        // Delete associated delivery record if exists
        if ($order->delivery) {
            $order->delivery->delete();
        }
        
        // Delete associated feedback if exists
        if ($order->feedback) {
            $order->feedback->delete();
        }
        
        // Delete the order
        $order->delete();
        
        $message = "Order #{$orderNumber} deleted successfully!";
        if ($orderStatus == 'pending' || $orderStatus == 'confirmed') {
            $message .= " Stock ({$quantity} Liters) has been restored.";
        }
        
        return redirect()->route('customer.orders.index')
            ->with('success', $message);
    }

    public function reorder(Order $order)
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }

        return view('customer.orders.create', [
            'inventory' => Inventory::first(),
            'reorder' => $order
        ]);
    }

    public function storeFeedback(Request $request, Order $order)
    {
        if ($order->customer_id !== Auth::id()) {
            abort(403);
        }
        
        if ($order->status !== 'delivered') {
            return back()->with('error', 'You can only rate delivered orders.');
        }
        
        if ($order->feedback) {
            return back()->with('error', 'You have already rated this order.');
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:500',
        ]);

        Feedback::create([
            'order_id' => $order->id,
            'customer_id' => Auth::id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Thank you for your feedback!');
    }

    public function profile()
    {
        $user = Auth::user();
        return view('customer.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'preferred_delivery_time' => 'nullable|string',
            'delivery_notes' => 'nullable|string',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        if ($user->customer) {
            $user->customer->update([
                'preferred_delivery_time' => $request->preferred_delivery_time,
                'delivery_notes' => $request->delivery_notes,
            ]);
        }

        return back()->with('success', 'Profile updated successfully!');
    }
}
