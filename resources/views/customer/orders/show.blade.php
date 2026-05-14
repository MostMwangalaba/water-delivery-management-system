@extends('layouts.customer')

@section('title', 'Order Details')
@section('page-title', 'Order Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Order #{{ $order->order_number }}</h3>
    <div>
        <a href="{{ route('customer.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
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
                <h5 class="mb-0">Delivery Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
                <p><strong>Contact Phone:</strong> {{ $order->delivery_phone }}</p>
                @if($order->special_instructions)
                    <p><strong>Special Instructions:</strong> {{ $order->special_instructions }}</p>
                @endif
                @if($order->driver)
                    <p><strong>Assigned Driver:</strong> {{ $order->driver->name }}</p>
                    <p><strong>Driver Phone:</strong> {{ $order->driver->phone }}</p>
                @endif
            </div>
        </div>
    </div>
</div>

@if($order->canBeCancelled())
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header bg-danger text-white">
                <h5 class="mb-0">Cancel Order</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('customer.orders.cancel', $order) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="cancellation_reason" class="form-label">Cancellation Reason</label>
                        <textarea class="form-control" id="cancellation_reason" name="cancellation_reason" rows="2" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to cancel this order?')">Cancel Order</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@if($order->status == 'delivered' && !$order->feedback)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">Rate Your Experience</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('customer.orders.feedback', $order) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="rating">
                            <select name="rating" class="form-control" required>
                                <option value="5">★★★★★ (Excellent)</option>
                                <option value="4">★★★★☆ (Good)</option>
                                <option value="3">★★★☆☆ (Average)</option>
                                <option value="2">★★☆☆☆ (Poor)</option>
                                <option value="1">★☆☆☆☆ (Very Poor)</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="comment" class="form-label">Your Feedback</label>
                        <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Share your experience..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Submit Feedback</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif

@if($order->feedback)
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Your Feedback</h5>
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
                <form action="{{ route('customer.orders.destroy', $order) }}" method="POST" style="display: inline;">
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
