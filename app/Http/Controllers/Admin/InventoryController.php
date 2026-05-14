<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventory = Inventory::first();
        return view('admin.inventory.index', compact('inventory'));
    }

    public function update(Request $request, Inventory $inventory)
    {
        $request->validate([
            'stock_liters' => 'required|numeric|min:0',
            'price_per_liter' => 'required|numeric|min:0',
            'reorder_level' => 'required|numeric|min:0',
        ]);

        $inventory->update([
            'stock_liters' => $request->stock_liters,
            'price_per_liter' => $request->price_per_liter,
            'reorder_level' => $request->reorder_level,
            'last_updated' => now(),
        ]);

        return back()->with('success', 'Inventory updated successfully!');
    }
}
