@extends('layouts.customer')

@section('title', 'My Orders')
@section('page-title', 'My Orders')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    全
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </thead>
                <tbody>
                    @forelse($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->order_date->format('d M Y') }}</td>
                        <td>{{ $order->quantity_liters }} L</td>
                        <td>TZS {{ number_format($order->total_amount, 2) }}</td>
                        <td>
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
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('customer.orders.show', $order) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $order->id }}">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </div>
                            
                            <!-- Delete Modal - Shows for ALL orders -->
                            <div class="modal fade" id="deleteModal{{ $order->id }}" tabindex="-1">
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
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No orders found. <a href="{{ route('customer.orders.create') }}">Place your first order!</a></td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">
    {{ $orders->links() }}
</div>

@push('scripts')
<script>
    // Initialize all modals
    var modals = document.querySelectorAll('.modal');
    modals.forEach(function(modal) {
        new bootstrap.Modal(modal);
    });
</script>
@endpush
@endsection
