@extends('layouts.customer')

@section('title', 'Place Order')
@section('page-title', 'Place New Order')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Place Water Order</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-4">
                    <strong>Current Price:</strong> TZS {{ number_format($inventory->price_per_liter ?? 1.50, 2) }} per liter
                    <br>
                    <strong>Available Stock:</strong> {{ number_format($inventory->stock_liters ?? 0) }} Liters
                </div>
                
                <form method="POST" action="{{ route('customer.orders.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="quantity_liters" class="form-label">Quantity (Liters)</label>
                        <input type="number" step="1" min="1" max="1000" 
                               class="form-control @error('quantity_liters') is-invalid @enderror" 
                               id="quantity_liters" name="quantity_liters" value="{{ old('quantity_liters', $reorder->quantity_liters ?? 1) }}" required>
                        @error('quantity_liters')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Minimum order: 1 Liter, Maximum: 1000 Liters</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="delivery_phone" class="form-label">Delivery Phone Number</label>
                        <input type="text" class="form-control @error('delivery_phone') is-invalid @enderror" 
                               id="delivery_phone" name="delivery_phone" value="{{ old('delivery_phone', Auth::user()->phone) }}" required>
                        @error('delivery_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="delivery_address" class="form-label">Delivery Address</label>
                        <textarea class="form-control @error('delivery_address') is-invalid @enderror" 
                                  id="delivery_address" name="delivery_address" rows="2" required>{{ old('delivery_address', $reorder->delivery_address ?? Auth::user()->address) }}</textarea>
                        @error('delivery_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="special_instructions" class="form-label">Special Instructions (Optional)</label>
                        <textarea class="form-control" id="special_instructions" name="special_instructions" rows="2">{{ old('special_instructions', $reorder->special_instructions ?? '') }}</textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">Place Order</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
