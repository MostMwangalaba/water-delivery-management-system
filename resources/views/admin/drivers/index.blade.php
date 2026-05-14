@extends('layouts.admin')

@section('title', 'Manage Drivers')
@section('page-title', 'Drivers Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3>All Drivers</h3>
    <a href="{{ route('admin.drivers.create') }}" class="btn btn-success">
        <i class="fas fa-plus"></i> Add New Driver
    </a>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>License #</th>
                        <th>Vehicle</th>
                        <th>Status</th>
                        <th>Deliveries</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                    <tr>
                        <td>{{ $driver->id }}</td>
                        <td><strong>{{ $driver->name }}</strong></td>
                        <td>{{ $driver->email }}</td>
                        <td>{{ $driver->phone }}</td>
                        <td>{{ $driver->driver->license_number ?? 'N/A' }}</td>
                        <td>{{ $driver->driver->vehicle_type ?? 'N/A' }}</td>
                        <td>
                            @if($driver->driver->is_available ?? false)
                                <span class="badge bg-success">Available</span>
                            @else
                                <span class="badge bg-danger">Busy</span>
                            @endif
                        </td>
                        <td>{{ $driver->driver->total_deliveries ?? 0 }}</td>
                        <td>
                            <a href="{{ route('admin.drivers.edit', $driver) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.drivers.destroy', $driver) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center">No drivers found</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
