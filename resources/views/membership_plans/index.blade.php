@extends('layouts.app', ['title' => __('Membership Plans')], ['activePage' => 'membership-plans'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Membership Plans',
    'icon' => 'fas fa-clipboard-list',
    'breadcrumb' => [
        ['text' => 'Membership Plans']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12 text-right">
                            <a href="{{ route('membership_plans.create') }}" class="btn btn-sm btn-primary">Add Membership Plan</a>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <form method="GET" action="{{ route('membership_plans.index') }}" class="row mb-4">
                        <div class="col-md-3">
                            <select name="space_id" class="form-control">
                                <option value="">All Parking Spaces</option>
                                @foreach ($spaces as $space)
                                    <option value="{{ $space->id }}" {{ request('space_id') == $space->id ? 'selected' : '' }}>
                                        {{ $space->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="vehicle_type_id" class="form-control">
                                <option value="">All Vehicle Types</option>
                                @foreach ($vehicleTypes as $vehicleType)
                                    <option value="{{ $vehicleType->id }}" {{ request('vehicle_type_id') == $vehicleType->id ? 'selected' : '' }}>
                                        {{ $vehicleType->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select name="plan_type" class="form-control">
                                <option value="">All Plan Types</option>
                                @foreach ($membershipTypes as $type)
                                    <option value="{{ $type->id }}" {{ request('plan_type') == $type->id ? 'selected' : '' }}>
                                        {{ $type->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary">Filter</button>
                        </div>

                        <div class="col-md-2">
                            <a href="{{ route('membership_plans.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="table-responsive p-4">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Parking Space</th>
                                <th>Vehicle Type</th>
                                <th>Plan Type</th>
                                <th>Price</th>
                                <th>Duration (days)</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($membershipPlans as $plan)
                                <tr>
                                    <td>{{ $plan->id }}</td>
                                    <td>{{ $plan->space->title }}</td>
                                    <td>{{ $plan->vehicleType->title }}</td>
                                    <td>{{ $plan->planType->name }}</td>
                                    <td>{{ $plan->price }}</td>
                                    <td>{{ $plan->duration_days }}</td>
                                    <td>{{ $plan->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('membership_plans.edit', $plan->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('membership_plans.destroy', $plan->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($membershipPlans->isEmpty())
                                <tr>
                                    <td colspan="8" class="text-center">No membership plans found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    {{ $membershipPlans->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
