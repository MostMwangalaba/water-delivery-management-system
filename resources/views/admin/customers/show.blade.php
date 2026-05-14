@extends('layouts.admin')

@section('title', 'Customer Details')
@section('page-title', 'Customer Details')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Customer: {{ $customer->name }}</h3>
    <a href="{{ route('admin.customers.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="row mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $customer->name }}</p>
                <p><strong>Email:</strong> {{ $customer->email }}</p>
                <p><strong>Phone:</strong> {{ $customer->phone }}</p>
                <p><strong>Address:</strong> {{ $customer->address }}</p>
                <p><strong>Total Orders:</strong> {{ $customer->customer->total_orders ?? 0 }}</p>
                <p><strong>Total Spent:</strong> TZS {{ number_format($customer->customer->total_spent ?? 0, 2) }}</p>
                <p><strong>Loyalty Points:</strong> {{ $customer->customer->loyalty_points ?? 0 }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Statistics</h5>
            </div>
            <div class="card-body">
                <p><strong>Preferred Delivery Time:</strong> {{ $customer->customer->preferred_delivery_time ?? 'Not set' }}</p>
                <p><strong>Delivery Notes:</strong> {{ $customer->customer->delivery_notes ?? 'None' }}</p>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Order History</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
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
@endsection
