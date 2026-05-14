<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Delivery;
use App\Models\Inventory;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'driver'])
            ->latest()
            ->paginate(20);
        
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'driver', 'delivery', 'feedback']);
        
        // Get all drivers that are available
        $availableDrivers = User::where('role', 'driver')
            ->where('is_active', true)
            ->with('driver')
            ->get();
        
        return view('admin.orders.show', compact('order', 'availableDrivers'));
    }

    public function assignDriver(Request $request, Order $order)
    {
        $request->validate([
            'driver_id' => 'required|exists:users,id',
        ]);

        $driver = User::find($request->driver_id);
        
        if (!$driver->isDriver()) {
            return back()->with('error', 'Invalid driver selected.');
        }

        $order->update([
            'driver_id' => $driver->id,
            'status' => 'assigned'
        ]);

        Delivery::create([
            'order_id' => $order->id,
            'driver_id' => $driver->id,
            'status' => 'assigned',
            'assigned_at' => now(),
        ]);

        return redirect()->route('admin.orders.show', $order)
            ->with('success', 'Driver assigned successfully!');
    }

    public function cancel(Request $request, Order $order)
    {
        $request->validate([
            'cancellation_reason' => 'required|string',
        ]);

        $order->update([
            'status' => 'cancelled',
            'cancellation_reason' => $request->cancellation_reason,
        ]);

        // Restore inventory if order had stock deducted (for pending/confirmed orders)
        if ($order->status == 'pending' || $order->status == 'confirmed') {
            $inventory = Inventory::first();
            if ($inventory) {
                $inventory->increment('stock_liters', $order->quantity_liters);
            }
        }

        return back()->with('success', 'Order cancelled successfully!');
    }

    public function destroy(Order $order)
    {
        // Store order details for flash message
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
        
        return redirect()->route('admin.orders.index')
            ->with('success', $message);
    }
}
