<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Delivery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeliveryController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        
        $assignedDeliveries = Order::where('driver_id', $user->id)
            ->whereNotIn('status', ['delivered', 'cancelled'])
            ->count();
        
        $completedDeliveries = Order::where('driver_id', $user->id)
            ->where('status', 'delivered')
            ->count();
        
        $recentDeliveries = Order::where('driver_id', $user->id)
            ->with(['customer'])
            ->latest()
            ->take(10)
            ->get();
        
        $currentDelivery = Order::where('driver_id', $user->id)
            ->whereIn('status', ['assigned', 'picked_up', 'out_for_delivery'])
            ->with(['customer', 'delivery'])
            ->first();
        
        $driverStats = $user->driver;
        
        return view('driver.dashboard', compact(
            'assignedDeliveries', 'completedDeliveries', 
            'recentDeliveries', 'currentDelivery', 'driverStats'
        ));
    }

    public function index()
    {
        $deliveries = Order::where('driver_id', Auth::id())
            ->with(['customer'])
            ->latest()
            ->paginate(20);
        
        return view('driver.deliveries.index', compact('deliveries'));
    }

    public function show(Order $order)
    {
        if ($order->driver_id !== Auth::id()) {
            abort(403);
        }
        
        $order->load(['customer', 'delivery']);
        
        return view('driver.deliveries.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        if ($order->driver_id !== Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'status' => 'required|in:picked_up,out_for_delivery,delivered',
        ]);
        
        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);
        
        if ($request->status === 'delivered') {
            $order->update(['delivered_at' => now()]);
            
            if ($order->delivery) {
                $order->delivery->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
            }
            
            // Update driver stats
            $driver = Auth::user()->driver;
            $driver->increment('total_deliveries');
        }
        
        return back()->with('success', 'Delivery status updated to ' . ucfirst(str_replace('_', ' ', $request->status)));
    }

    public function start(Delivery $delivery)
    {
        if ($delivery->driver_id !== Auth::id()) {
            abort(403);
        }
        
        $delivery->update([
            'status' => 'in_progress',
            'started_at' => now(),
        ]);
        
        $delivery->order->update(['status' => 'picked_up']);
        
        return back()->with('success', 'Delivery started!');
    }

    public function complete(Request $request, Delivery $delivery)
    {
        if ($delivery->driver_id !== Auth::id()) {
            abort(403);
        }
        
        $request->validate([
            'delivery_notes' => 'nullable|string',
        ]);
        
        $delivery->update([
            'status' => 'completed',
            'completed_at' => now(),
            'delivery_notes' => $request->delivery_notes,
        ]);
        
        $delivery->order->update([
            'status' => 'delivered',
            'delivered_at' => now(),
        ]);
        
        // Update driver stats
        $driver = Auth::user()->driver;
        $driver->increment('total_deliveries');
        
        return redirect()->route('driver.dashboard')
            ->with('success', 'Delivery completed successfully!');
    }
}
