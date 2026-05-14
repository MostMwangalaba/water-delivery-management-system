@extends('layouts.admin')

@section('title', 'Manage Inventory')
@section('page-title', 'Inventory Management')

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Current Stock</h5>
            </div>
            <div class="card-body">
                @if($inventory)
                    <div class="text-center mb-4">
                        <h3 class="display-4">{{ number_format($inventory->stock_liters) }} Liters</h3>
                        <p class="text-muted">Available Water</p>
                    </div>
                    
                    <div class="progress mb-4">
                        @php
                            $percentage = ($inventory->stock_liters / 1000) * 100;
                            $percentage = min($percentage, 100);
                        @endphp
                        <div class="progress-bar bg-success" style="width: {{ $percentage }}%">
                            {{ round($percentage) }}%
                        </div>
                    </div>
                    
                    <form method="POST" action="{{ route('admin.inventory.update', $inventory) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="stock_liters" class="form-label">Stock (Liters)</label>
                            <input type="number" step="0.01" class="form-control @error('stock_liters') is-invalid @enderror" 
                                   id="stock_liters" name="stock_liters" value="{{ old('stock_liters', $inventory->stock_liters) }}" required>
                            @error('stock_liters')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="price_per_liter" class="form-label">Price per Liter (TZS)</label>
                            <input type="number" step="0.01" class="form-control @error('price_per_liter') is-invalid @enderror" 
                                   id="price_per_liter" name="price_per_liter" value="{{ old('price_per_liter', $inventory->price_per_liter) }}" required>
                            @error('price_per_liter')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="reorder_level" class="form-label">Reorder Level (Liters)</label>
                            <input type="number" step="0.01" class="form-control @error('reorder_level') is-invalid @enderror" 
                                   id="reorder_level" name="reorder_level" value="{{ old('reorder_level', $inventory->reorder_level) }}" required>
                            @error('reorder_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">When stock reaches this level, you'll be notified to reorder</small>
                        </div>
                        
                        @if($inventory->isLowStock())
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle"></i> Low Stock Alert! Current stock is below reorder level.
                            </div>
                        @endif
                        
                        <button type="submit" class="btn btn-primary">Update Inventory</button>
                    </form>
                @else
                    <p class="text-muted">Inventory not set up yet. Please add inventory.</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Water Delivery Information</h5>
            </div>
            <div class="card-body">
                <h6>Water Quality Standards</h6>
                <p>All water delivered meets WHO standards for safe drinking water.</p>
                
                <h6>Delivery Information</h6>
                <ul>
                    <li>Minimum order: 5 Liters</li>
                    <li>Maximum order: 500 Liters per order</li>
                    <li>Delivery time: 1-3 hours after confirmation</li>
                    <li>Free delivery for orders above 100 Liters</li>
                </ul>
                
                <div class="alert alert-success mt-3">
                    <strong>Current Price:</strong> TZS {{ number_format($inventory->price_per_liter ?? 1.50, 2) }} per liter
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
