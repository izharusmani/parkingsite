@extends('layouts.app', ['title' => __('Edit Slot'), 'activePage' => 'slots'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => "Edit Slot",
    'description' => '',
    'icon' => 'fas fa-parking',
    'breadcrumb' => [
        ['text' => 'Slots', 'link' => route('slots.index')],
        ['text' => 'Edit Slot']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <h4 class="mb-0">Edit Parking Slot</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('slots.update', $slot->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Parking Space Dropdown -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="space_id">Parking Space</label>
                                    <select class="form-control @error('space_id') is-invalid @enderror" 
                                            name="space_id" id="space_id" required>
                                            <option>-- Select Parking Space --</option>
                                        @foreach ($parkingSpaces as $space)
                                            <option value="{{ $space->id }}" {{ $slot->space_id == $space->id ? 'selected' : '' }}>
                                                {{ $space->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('space_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <!-- Zone Dropdown -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="zone_id">Zone</label>
                                    <select name="zone_id" id="zone_id" class="form-control">
                                        <option value="">-- Select Zone --</option>
                                        @foreach($zones as $zone)
                                            <option 
                                            value="{{ $zone->id }}"
                                            {{ $zone->id == $slot->zone_id ? 'selected' : '' }}
                                            >
                                            {{ $zone->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <!--<select class="form-control @error('zone_id') is-invalid @enderror" 
                                            name="zone_id" id="zone_id" required>
                                        @foreach ($zones as $zone)
                                            <option value="{{ $zone->id }}" {{ $slot->zone_id == $zone->id ? 'selected' : '' }}>
                                                {{ $zone->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('zone_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror-->
                                </div>
                            </div>
                            <!-- Vehicle Type Dropdown -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="vehicle_type_id">Vehicle Type</label>
                                    <select class="form-control @error('vehicle_type_id') is-invalid @enderror" 
                                            name="vehicle_type_id" id="vehicle_type_id">
                                        <option value="">Select Vehicle Type</option>
                                        @foreach ($vehicleTypes as $vehicleType)
                                            <option value="{{ $vehicleType->id }}" 
                                                {{ $slot->vehicle_type_id == $vehicleType->id ? 'selected' : '' }}>
                                                {{ $vehicleType->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('vehicle_type_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Slot Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Slot Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" id="name" value="{{ $slot->name }}" required>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- IP Address -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ip_address">IP Address</label>
                                    <input type="text" class="form-control @error('ip_address') is-invalid @enderror" 
                                           name="ip_address" id="ip_address" value="{{ $slot->ip_address }}" 
                                           placeholder="e.g., 192.168.1.1">
                                    @error('ip_address')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Position -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="position">Position</label>
                                    <input type="number" class="form-control @error('position') is-invalid @enderror" 
                                           name="position" id="position" value="{{ $slot->position }}" required>
                                    @error('position')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" 
                                            name="status" id="status" required>
                                        <option value="1" {{ $slot->status == 1 ? 'selected' : '' }}>Available</option>
                                        <option value="0" {{ $slot->status == 0 ? 'selected' : '' }}>Booked</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update Slot
                            </button>
                            <a href="{{ route('slots.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
