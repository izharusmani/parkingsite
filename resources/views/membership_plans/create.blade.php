@extends('layouts.app', ['title' => __('Add Membership Plan')], ['activePage' => 'membership-plans'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Add Membership Plan',
    'icon' => 'fas fa-plus-circle',
    'breadcrumb' => [
        ['text' => 'Membership Plans', 'url' => route('membership_plans.index')],
        ['text' => 'Add']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('membership_plans.store') }}">
                        @csrf
                        <div class="form-group">
                            <label>Parking Space</label>
                            <select name="space_id" class="form-control" required>
                                <option value="">Select Parking Space</option>
                                @foreach ($spaces as $space)
                                    <option value="{{ $space->id }}">{{ $space->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Vehicle Type</label>
                            <select name="vehicle_type_id" class="form-control" required>
                                <option value="">Select Vehicle Type</option>
                                @foreach ($vehicleTypes as $vehicle)
                                    <option value="{{ $vehicle->id }}">{{ $vehicle->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div id="plan-fields">
                            <div class="form-group row plan-item">
                                <div class="col-md-4">
                                    <label>Plan Type</label>
                                    <select name="plan_type[]" class="form-control" required>
                                        <option value="">Select Plan Type</option>
                                        @foreach ($membershipTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Price</label>
                                    <input type="number" name="price[]" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label>Duration (days)</label>
                                    <input type="number" name="duration_days[]" class="form-control" required>
                                </div>
                                <div class="col-md-2 text-right">
                                    <button type="button" class="btn btn-danger remove-plan-row d-none"><i class="fas fa-trash"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="button" id="add-plan-row" class="btn btn-primary">Add More</button>
                            <a href="{{ route('membership_plans.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Save Plans</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
