<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DriverController extends Controller
{
    public function __construct()
    {
        // Check if user is admin for all methods
        if (Auth::check() && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized access. Admin only.');
        }
    }
    
    public function index()
    {
        $drivers = User::where('role', 'driver')->with('driver')->get();
        return view('admin.drivers.index', compact('drivers'));
    }

    public function create()
    {
        return view('admin.drivers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'license_number' => 'required|string|unique:drivers',
            'vehicle_type' => 'required|string',
            'vehicle_plate' => 'nullable|string',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'password' => Hash::make($request->password),
            'role' => 'driver',
        ]);

        Driver::create([
            'user_id' => $user->id,
            'license_number' => $request->license_number,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_plate' => $request->vehicle_plate,
        ]);

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver created successfully!');
    }

    public function edit(User $driver)
    {
        if ($driver->role !== 'driver') {
            abort(404);
        }
        return view('admin.drivers.edit', compact('driver'));
    }

    public function update(Request $request, User $driver)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:15',
            'address' => 'required|string',
            'vehicle_type' => 'required|string',
            'vehicle_plate' => 'nullable|string',
            'is_available' => 'boolean',
        ]);

        $driver->update([
            'name' => $request->name,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        $driver->driver->update([
            'vehicle_type' => $request->vehicle_type,
            'vehicle_plate' => $request->vehicle_plate,
            'is_available' => $request->is_available ?? false,
        ]);

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver updated successfully!');
    }

    public function destroy(User $driver)
    {
        if ($driver->role !== 'driver') {
            abort(404);
        }
        
        $driver->driver()->delete();
        $driver->delete();

        return redirect()->route('admin.drivers.index')
            ->with('success', 'Driver deleted successfully!');
    }
}
