@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<!-- Statistics Cards -->
<div class="row">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-value">{{ $totalCustomers }}</div>
            <div class="stat-label">Total Customers</div>
            <small class="text-success"><i class="fas fa-arrow-up"></i> +12%</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-success bg-opacity-10 text-success">
                <i class="fas fa-truck"></i>
            </div>
            <div class="stat-value">{{ $totalDrivers }}</div>
            <div class="stat-label">Total Drivers</div>
            <small class="text-success"><i class="fas fa-arrow-up"></i> +5%</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-warning bg-opacity-10 text-warning">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="stat-value">{{ $totalOrders }}</div>
            <div class="stat-label">Total Orders</div>
            <small class="text-info">All time</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                <i class="fas fa-hourglass-half"></i>
            </div>
            <div class="stat-value">{{ $pendingOrders }}</div>
            <div class="stat-label">Pending Orders</div>
            <small class="text-warning">Needs attention</small>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-info bg-opacity-10 text-info">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value">{{ $deliveredOrders }}</div>
            <div class="stat-label">Delivered Orders</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-value">TZS {{ number_format($totalRevenue, 0) }}</div>
            <div class="stat-label">Total Revenue</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card {{ $lowStock ? 'bg-danger text-white' : 'bg-success text-white' }}">
            <div class="stat-icon text-white">
                <i class="fas fa-water"></i>
            </div>
            <div class="stat-value">{{ number_format($inventory->stock_liters ?? 0) }} L</div>
            <div class="stat-label">Water Stock</div>
            @if($lowStock)
                <small class="text-white">⚠️ Low stock alert!</small>
            @endif
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="card mt-4">
    <div class="card-header bg-white">
        <h5 class="mb-0">Recent Orders</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->customer->name }}</td>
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
                            <span class="badge badge-custom bg-{{ $badgeColor }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">No orders found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Recent Activities & Feedbacks -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-history"></i> Recent Activities</h5>
            </div>
            <div class="card-body">
                @forelse($recentOrders->take(5) as $order)
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="flex-shrink-0">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-2">
                            <i class="fas fa-shopping-cart text-primary"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <strong>{{ $order->customer->name }}</strong> placed order #{{ $order->order_number }}
                        <br>
                        <small class="text-muted">{{ $order->order_date->diffForHumans() }}</small>
                    </div>
                    <div>
                        <span class="badge bg-{{ $order->status_badge ?? 'secondary' }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                @empty
                <p class="text-muted">No recent activities</p>
                @endforelse
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-star"></i> Recent Feedback</h5>
            </div>
            <div class="card-body">
                @forelse($recentFeedbacks as $feedback)
                <div class="d-flex align-items-center mb-3 pb-2 border-bottom">
                    <div class="flex-shrink-0">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-2">
                            <i class="fas fa-star text-warning"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <strong>{{ $feedback->customer->name }}</strong>
                        <div class="text-warning">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= $feedback->rating)
                                    <i class="fas fa-star"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                        <small class="text-muted">{{ $feedback->comment }}</small>
                    </div>
                    <div>
                        <small class="text-muted">{{ $feedback->created_at->diffForHumans() }}</small>
                    </div>
                </div>
                @empty
                <p class="text-muted">No feedback yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
    .stat-card {
        transition: all 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .badge-custom {
        padding: 5px 12px;
        border-radius: 20px;
    }
</style>
@endpush
