@extends('layouts.admin')

@section('title', 'Edit Driver')
@section('page-title', 'Edit Driver')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Edit Driver: {{ $driver->name }}</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.drivers.update', $driver) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" 
                               id="name" name="name" value="{{ old('name', $driver->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone Number</label>
                        <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                               id="phone" name="phone" value="{{ old('phone', $driver->phone) }}" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control @error('address') is-invalid @enderror" 
                                  id="address" name="address" rows="2" required>{{ old('address', $driver->address) }}</textarea>
                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="vehicle_type" class="form-label">Vehicle Type</label>
                        <select class="form-control @error('vehicle_type') is-invalid @enderror" 
                                id="vehicle_type" name="vehicle_type" required>
                            <option value="motorcycle" {{ ($driver->driver->vehicle_type ?? '') == 'motorcycle' ? 'selected' : '' }}>Motorcycle</option>
                            <option value="car" {{ ($driver->driver->vehicle_type ?? '') == 'car' ? 'selected' : '' }}>Car</option>
                            <option value="truck" {{ ($driver->driver->vehicle_type ?? '') == 'truck' ? 'selected' : '' }}>Truck</option>
                            <option value="van" {{ ($driver->driver->vehicle_type ?? '') == 'van' ? 'selected' : '' }}>Van</option>
                        </select>
                        @error('vehicle_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label for="vehicle_plate" class="form-label">Vehicle Plate (Optional)</label>
                        <input type="text" class="form-control @error('vehicle_plate') is-invalid @enderror" 
                               id="vehicle_plate" name="vehicle_plate" value="{{ old('vehicle_plate', $driver->driver->vehicle_plate ?? '') }}">
                        @error('vehicle_plate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <div class="form-check">
                            <input type="checkbox" class="form-check-input" id="is_available" 
                                   name="is_available" value="1" {{ ($driver->driver->is_available ?? false) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_available">Driver Available for Deliveries</label>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">Update Driver</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
