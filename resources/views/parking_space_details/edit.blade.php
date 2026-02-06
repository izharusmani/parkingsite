@extends('layouts.app', ['title' => __('Edit Space Detail')], ['activePage' => 'parking-floors'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => "Edit Detail",
    'description' => '',
    'icon' => 'fas fa-home',
    'breadcrumb' => [
        ['text' => 'Parking Space Details', 'link' => route('parking-space-details.index')],
        ['text' => 'Edit Space Detail']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <h4 class="mb-0">Edit Parking Space Detail</h4>
                </div>

                <div class="card-body">
                    <form action="{{ route('parking-space-details.update', $parkingSpaceDetail->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Parking Space Dropdown -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="space_id">Parking Space</label>
                                    <select class="form-control @error('space_id') is-invalid @enderror" 
                                            name="space_id" id="space_id" required>
                                        <option value="">-- Select Parking Space --</option>
                                        @foreach($parkingSpaces as $space)
                                            <option value="{{ $space->id }}" 
                                                {{ $parkingSpaceDetail->space_id == $space->id ? 'selected' : '' }}>
                                                {{ $space->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('space_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Owner Dropdown -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="owner_id">Owner</label>
                                    <select class="form-control @error('owner_id') is-invalid @enderror" 
                                            name="owner_id" id="owner_id" required>
                                        <option value="">-- Select Owner --</option>
                                        @foreach($owners as $owner)
                                            <option value="{{ $owner->id }}" 
                                                {{ $parkingSpaceDetail->owner_id == $owner->id ? 'selected' : '' }}>
                                                {{ $owner->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('owner_id')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Space Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Space Name</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           name="name" id="name" value="{{ old('name', $parkingSpaceDetail->name) }}" required>
                                    @error('name')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Space IP -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="space_ip">Space IP</label>
                                    <input type="text" class="form-control @error('space_ip') is-invalid @enderror" 
                                           name="space_ip" id="space_ip" value="{{ old('space_ip', $parkingSpaceDetail->space_ip) }}" required>
                                    @error('space_ip')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Max Slots -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="max_slots">Max Slots</label>
                                    <input type="number" class="form-control @error('max_slots') is-invalid @enderror" 
                                           name="max_slots" id="max_slots" value="{{ old('max_slots', $parkingSpaceDetail->max_slots) }}" required min="1" disabled>
                                    @error('max_slots')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <!-- Available Slots -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="available_slots">Available Slots</label>
                                    <input type="number" class="form-control @error('available_slots') is-invalid @enderror" 
                                           name="available_slots" id="available_slots" value="{{ old('available_slots', $parkingSpaceDetail->available_slots) }}" required min="1" disabled>
                                    @error('available_slots')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="occupied_slots">Occupied Slots</label>
                                    <input type="number" class="form-control @error('occupied_slots') is-invalid @enderror" 
                                           name="occupied_slots" id="occupied_slots" value="{{ old('occupied_slots', $parkingSpaceDetail->occupied_slots) }}" required min="1" disabled>
                                    @error('occupied_slots')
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
                                        <option value="1" {{ old('status', $parkingSpaceDetail->status) == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $parkingSpaceDetail->status) == 0 ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="{{ route('parking-space-details.index') }}" class="btn btn-secondary">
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
