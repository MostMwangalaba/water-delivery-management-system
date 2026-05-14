@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-title', 'Order Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Order #{{ $order->order_number }}</h3>
    <div>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
            <i class="fas fa-trash"></i> Delete Order
        </button>
    </div>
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
                <p><strong>Price per Liter:</strong> TZS {{ number_format($order->price_per_liter, 2) }}</p>
                <p><strong>Total Amount:</strong> TZS {{ number_format($order->total_amount, 2) }}</p>
                <p><strong>Status:</strong> 
                    @php
                        $badgeColor = [
                            'pending' => 'warning',
                            'confirmed' => 'info',
                            'assigned' => 'primary',
                            'picked_up' => 'secondary',
                            'out_for_delivery' => 'info',
                            'delivered' => 'success',
                            'cancelled' => 'danger',
                        ][$order->status] ?? 'secondary';
                    @endphp
                    <span class="badge bg-{{ $badgeColor }}">
                        {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                    </span>
                </p>
                @if($order->delivered_at)
                    <p><strong>Delivered At:</strong> {{ $order->delivered_at->format('d M Y H:i') }}</p>
                @endif
                @if($order->cancellation_reason)
                    <p><strong>Cancellation Reason:</strong> {{ $order->cancellation_reason }}</p>
                @endif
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
                <p><strong>Email:</strong> {{ $order->customer->email }}</p>
                <p><strong>Phone:</strong> {{ $order->delivery_phone }}</p>
                <p><strong>Address:</strong> {{ $order->delivery_address }}</p>
                @if($order->special_instructions)
                    <p><strong>Special Instructions:</strong> {{ $order->special_instructions }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Delivery Information</h5>
            </div>
            <div class="card-body">
                @if($order->driver)
                    <p><strong>Driver:</strong> {{ $order->driver->name }}</p>
                    <p><strong>Vehicle:</strong> {{ $order->driver->driver->vehicle_type ?? 'N/A' }}</p>
                    <p><strong>Phone:</strong> {{ $order->driver->phone }}</p>
                @else
                    <p class="text-muted">No driver assigned yet</p>
                @endif
                
                @if($order->delivery)
                    <p><strong>Assigned At:</strong> {{ $order->delivery->assigned_at->format('d M Y H:i') }}</p>
                    @if($order->delivery->started_at)
                        <p><strong>Started At:</strong> {{ $order->delivery->started_at->format('d M Y H:i') }}</p>
                    @endif
                    @if($order->delivery->completed_at)
                        <p><strong>Completed At:</strong> {{ $order->delivery->completed_at->format('d M Y H:i') }}</p>
                    @endif
                    @if($order->delivery->delivery_notes)
                        <p><strong>Notes:</strong> {{ $order->delivery->delivery_notes }}</p>
                    @endif
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        @if(!$order->driver && $order->status != 'cancelled' && $order->status != 'delivered')
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Assign Driver</h5>
                </div>
                <div class="card-body">
                    @if(count($availableDrivers) > 0)
                        <form method="POST" action="{{ route('admin.orders.assign-driver', $order) }}">
                            @csrf
                            <div class="mb-3">
                                <label for="driver_id" class="form-label">Select Driver</label>
                                <select class="form-control" id="driver_id" name="driver_id" required>
                                    <option value="">Choose a driver...</option>
                                    @foreach($availableDrivers as $driver)
                                        <option value="{{ $driver->id }}">
                                            {{ $driver->name }} - {{ $driver->driver->vehicle_type ?? 'No Vehicle' }} 
                                            ({{ $driver->driver->is_available ? 'Available' : 'Busy' }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success">Assign Driver</button>
                        </form>
                    @else
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle"></i> 
                            No drivers available. Please add drivers first from the 
                            <a href="{{ route('admin.drivers.index') }}" class="alert-link">Drivers Management</a> page.
                        </div>
                    @endif
                </div>
            </div>
        @endif
        
        @if($order->canBeCancelled())
            <div class="card mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">Cancel Order</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="cancellation_reason" class="form-label">Cancellation Reason</label>
                            <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="2" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel Order</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

@if($order->feedback)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Customer Feedback</h5>
            </div>
            <div class="card-body">
                <div class="text-warning mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $order->feedback->rating)
                            <i class="fas fa-star"></i>
                        @else
                            <i class="far fa-star"></i>
                        @endif
                    @endfor
                </div>
                <p>{{ $order->feedback->comment }}</p>
                <small class="text-muted">Submitted on {{ $order->feedback->created_at->format('d M Y H:i') }}</small>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Delete Modal - Shows for ALL orders -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Delete Order #{{ $order->order_number }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this order?</p>
                <p><strong>Order Details:</strong></p>
                <ul>
                    <li><strong>Order Number:</strong> {{ $order->order_number }}</li>
                    <li><strong>Customer:</strong> {{ $order->customer->name }}</li>
                    <li><strong>Quantity:</strong> {{ $order->quantity_liters }} Liters</li>
                    <li><strong>Total Amount:</strong> TZS {{ number_format($order->total_amount, 2) }}</li>
                    <li><strong>Status:</strong> {{ ucfirst($order->status) }}</li>
                    @if($order->driver)
                        <li><strong>Driver:</strong> {{ $order->driver->name }}</li>
                    @endif
                </ul>
                <p class="text-danger"><strong>Warning:</strong> This action cannot be undone!</p>
                @if($order->status == 'pending' || $order->status == 'confirmed')
                    <p class="text-warning">The stock ({{ $order->quantity_liters }} Liters) will be restored to inventory.</p>
                @elseif($order->status == 'delivered')
                    <p class="text-danger">This order is already delivered. Deleting it will remove all records but stock will NOT be restored.</p>
                @elseif($order->status == 'cancelled')
                    <p class="text-warning">This order is already cancelled. Deleting it will permanently remove it from the system.</p>
                @else
                    <p class="text-warning">Stock will NOT be restored for orders that are in progress or delivered.</p>
                @endif
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Order</button>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Initialize modal
    var deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        new bootstrap.Modal(deleteModal);
    }
</script>
@endpush
@endsection
