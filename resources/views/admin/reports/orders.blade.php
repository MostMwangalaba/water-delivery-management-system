@extends('layouts.admin')

@section('title', 'Order Report')
@section('page-title', 'Order Report')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>Order Report</h3>
    <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Back</a>
</div>

<div class="card mb-4">
    <div class="card-body">
        <p><strong>Date Range:</strong> {{ date('d M Y', strtotime($startDate)) }} - {{ date('d M Y', strtotime($endDate)) }}</p>
        <p><strong>Total Orders:</strong> {{ count($orders) }}</p>
        <p><strong>Total Revenue:</strong> TZS {{ number_format($totalRevenue, 2) }}</p>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Customer</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><strong>{{ $order->order_number }}</strong></td>
                        <td>{{ $order->order_date->format('d M Y') }}</td>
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
                            <span class="badge bg-{{ $badgeColor }}">
                                {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
