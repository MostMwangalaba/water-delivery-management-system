@extends('layouts.driver')

@section('title', 'Delivery Details')
@section('page-title', 'Delivery Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Order #{{ $order->order_number }}</h3>
    <a href="{{ route('driver.deliveries.index') }}" class="btn btn-secondary">Back to Deliveries</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Order Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
                <p><strong>Order Date:</strong> {{ $order->order_date->format('d M Y H:i') }}</p>
                <p><strong>Quantity:</strong> {{ $order->quantity_liters }} Liters</p>
                <p><strong>Total Amount:</strong> TZS {{ number_format($order->total_amount, 2) }}</p>
                <p><strong>Status:</strong> 
                    @php
                        $badgeColor = [
                            'pending' => 'warning',
                            'confirmed' => 'info',
                            'assigned' => 'primary',
                            'picked_up' => 'info',
                            'out_for_delivery' => 'warning',
                            'delivered' => 'success',
                            'cancelled' => 'danger',
                        ][$order->status] ?? 'secondary';
                    @endphp
                    <span class="badge bg-{{ $badgeColor }}">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $order->customer->name }}</p>
                <p><strong>Phone:</strong> {{ $order->delivery_phone }}</p>
                <p><strong>Address:</strong> {{ $order->delivery_address }}</p>
                @if($order->special_instructions)
                    <p><strong>Special Instructions:</strong> {{ $order->special_instructions }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Update Delivery Status</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('driver.orders.update-status', $order) }}">
            @csrf
            <div class="row">
                <div class="col-md-8">
                    <select name="status" class="form-control" required>
                        <option value="">Select Status</option>
                        <option value="picked_up" {{ $order->status == 'picked_up' ? 'selected' : '' }}>Picked Up</option>
                        <option value="out_for_delivery" {{ $order->status == 'out_for_delivery' ? 'selected' : '' }}>Out for Delivery</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
