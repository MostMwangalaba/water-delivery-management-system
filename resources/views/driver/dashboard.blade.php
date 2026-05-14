@extends('layouts.driver')

@section('title', 'Driver Dashboard')
@section('page-title', 'My Deliveries')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="fas fa-tasks"></i>
            </div>
            <div class="stat-value">{{ $assignedDeliveries }}</div>
            <div class="stat-label">Assigned Deliveries</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">{{ $completedDeliveries }}</div>
            <div class="stat-label">Completed Deliveries</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="fas fa-star"></i>
            </div>
            <div class="stat-value">{{ $driverStats->rating ?? 5.0 }} ★</div>
            <div class="stat-label">Your Rating</div>
        </div>
    </div>
</div>

@if($currentDelivery)
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-warning">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="fas fa-truck"></i> Current Delivery</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Order #:</strong> {{ $currentDelivery->order_number }}</p>
                        <p><strong>Customer:</strong> {{ $currentDelivery->customer->name }}</p>
                        <p><strong>Phone:</strong> {{ $currentDelivery->delivery_phone }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Address:</strong> {{ $currentDelivery->delivery_address }}</p>
                        <p><strong>Quantity:</strong> {{ $currentDelivery->quantity_liters }} Liters</p>
                        <p><strong>Status:</strong> 
                            @php
                                $statusBadge = [
                                    'assigned' => 'primary',
                                    'picked_up' => 'info',
                                    'out_for_delivery' => 'warning',
                                    'delivered' => 'success',
                                ][$currentDelivery->status] ?? 'secondary';
                            @endphp
                            <span class="badge bg-{{ $statusBadge }}">{{ ucfirst(str_replace('_', ' ', $currentDelivery->status)) }}</span>
                        </p>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="{{ route('driver.deliveries.show', $currentDelivery) }}" class="btn btn-primary">
                        <i class="fas fa-truck"></i> Update Delivery Status
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Recent Deliveries</h5>
            </div>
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
                            @forelse($recentDeliveries as $delivery)
                            <tr>
                                <td><strong>{{ $delivery->order_number }}</strong></td>
                                <td>{{ $delivery->customer->name }}</td>
                                <td>{{ Str::limit($delivery->delivery_address, 30) }}</td>
                                <td>{{ $delivery->quantity_liters }} L</td>
                                <td>
                                    @php
                                        $statusBadge = [
                                            'pending' => 'warning',
                                            'assigned' => 'primary',
                                            'picked_up' => 'info',
                                            'out_for_delivery' => 'warning',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger',
                                        ][$delivery->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $statusBadge }}">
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
    </div>
</div>
@endsection
