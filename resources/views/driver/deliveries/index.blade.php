@extends('layouts.driver')

@section('title', 'My Deliveries')
@section('page-title', 'My Deliveries')

@section('content')
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deliveries as $delivery)
                    <tr>
                        <td><strong>{{ $delivery->order_number }}</strong></td>
                        <td>{{ $delivery->customer->name }}</td>
                        <td>{{ Str::limit($delivery->delivery_address, 30) }}</td>
                        <td>{{ $delivery->quantity_liters }} L</td>
                        <td>
                            @php
                                $badgeColor = [
                                    'pending' => 'warning',
                                    'assigned' => 'primary',
                                    'picked_up' => 'info',
                                    'out_for_delivery' => 'warning',
                                    'delivered' => 'success',
                                    'cancelled' => 'danger',
                                ][$delivery->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $badgeColor }}">
                                {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('driver.deliveries.show', $delivery) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No deliveries assigned yet</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3">
    {{ $deliveries->links() }}
</div>
@endsection
