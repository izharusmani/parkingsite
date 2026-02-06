@extends('layouts.app', ['title' => __('Edit Membership Plans')], ['activePage' => 'membership_plans'])

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4>Edit Membership Plans</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('membership_plans.update', $membershipPlans->first()->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group row">
                    <div class="col-md-6">
                        <label for="space_id">Parking Space</label>
                        <select name="space_id" class="form-control" required>
                            <option value="">Select Space</option>
                            @foreach ($spaces as $space)
                                <option value="{{ $space->id }}" {{ $space->id == $membershipPlans->first()->space_id ? 'selected' : '' }}>
                                    {{ $space->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label for="vehicle_type_id">Vehicle Type</label>
                        <select name="vehicle_type_id" class="form-control" required>
                            <option value="">Select Vehicle Type</option>
                            @foreach ($vehicleTypes as $type)
                                <option value="{{ $type->id }}" {{ $type->id == $membershipPlans->first()->vehicle_type_id ? 'selected' : '' }}>
                                    {{ $type->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <hr>
                <h5>Plan Details</h5>
                <div id="plan-fields">
                    @foreach($membershipPlans as $plan)
                        <div class="form-group row plan-item">
                            <div class="col-md-4">
                                <label>Plan Type</label>
                                <select name="plan_type[]" class="form-control" required>
                                    <option value="">Select Plan Type</option>
                                    @foreach ($membershipTypes as $type)
                                        <option value="{{ $type->id }}" {{ $plan->plan_type == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Price</label>
                                <input type="number" name="price[]" class="form-control" value="{{ $plan->price }}" required>
                            </div>
                            <div class="col-md-3">
                                <label>Duration (days)</label>
                                <input type="number" name="duration_days[]" class="form-control" value="{{ $plan->duration_days }}" required>
                            </div>
                            <div class="col-md-2 text-right">
                                <button type="button" class="btn btn-danger remove-plan-row mt-4">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-right">
                    <button type="button" class="btn btn-sm btn-primary" id="add-plan-row">
                        <i class="fas fa-plus"></i> Add Plan Row
                    </button>
                </div>

                <div class="form-group mt-4">
                    <button type="submit" class="btn btn-success">Update Plans</button>
                    <a href="{{ route('membership_plans.index') }}" class="btn btn-secondary">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('add-plan-row').addEventListener('click', function () {
        let membershipTypes = @json($membershipTypes);
        let options = '<option value="">Select Plan Type</option>';
        membershipTypes.forEach(type => {
            options += `<option value="${type.id}">${type.name}</option>`;
        });

        let row = `
        <div class="form-group row plan-item">
            <div class="col-md-4">
                <select name="plan_type[]" class="form-control" required>${options}</select>
            </div>
            <div class="col-md-3">
                <input type="number" name="price[]" class="form-control" placeholder="Price" required>
            </div>
            <div class="col-md-3">
                <input type="number" name="duration_days[]" class="form-control" placeholder="Duration (days)" required>
            </div>
            <div class="col-md-2 text-right">
                <button type="button" class="btn btn-danger remove-plan-row"><i class="fas fa-trash"></i></button>
            </div>
        </div>`;
        document.getElementById('plan-fields').insertAdjacentHTML('beforeend', row);
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-plan-row')) {
            e.target.closest('.plan-item').remove();
        }
    });
</script>
@endpush
