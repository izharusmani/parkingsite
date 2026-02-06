@extends('layouts.app', ['title' => __('Membership History')], ['activePage' => 'membership-history'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Membership History',
    'icon' => 'fas fa-history',
    'breadcrumb' => [
        ['text' => 'Membership History']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12">
                            <h3 class="mb-0">Purchased Membership Plans</h3>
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
                    <form method="GET" action="{{ route('membership-history.index') }}" class="row mb-4">
                        <div class="col-md-2">
                            <select name="plan_type_id" class="form-control">
                                <option value="">All Plan Types</option>
                                @foreach ($planTypes as $planType)
                                    <option value="{{ $planType->id }}" {{ request('plan_type_id') == $planType->id ? 'selected' : '' }}>
                                        {{ $planType->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select name="vehicle_type_id" class="form-control">
                                <option value="">All Vehicle Types</option>
                                @foreach ($vehicleTypes as $vehicleType)
                                    <option value="{{ $vehicleType->id }}" {{ request('vehicle_type_id') == $vehicleType->id ? 'selected' : '' }}>
                                        {{ $vehicleType->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select name="parking_space_id" class="form-control">
                                <option value="">All Parking Spaces</option>
                                @foreach ($parkingSpaces as $space)
                                    <option value="{{ $space->id }}" {{ request('parking_space_id') == $space->id ? 'selected' : '' }}>
                                        {{ $space->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <select name="user_id" class="form-control">
                                <option value="">All Users</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('membership-history.index') }}" class="btn btn-secondary w-100">Reset</a>
                        </div>
                    </form>
                </div>

                <div class="table-responsive p-4">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Plan Name</th>
                                <th>Parking Space</th>
                                <th>Vehicle Type</th>
                                <th>Price</th>
                                <th>Duration</th>
                                <th>Purchased At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($subscriptions as $index => $subscription)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $subscription->user->name ?? 'N/A' }}</td>
                                    <td>{{ $subscription->membershipPlan->planType->name ?? 'N/A' }}</td>
                                    <td>{{ $subscription->membershipPlan->space->title ?? 'N/A' }}</td>
                                    <td>{{ $subscription->membershipPlan->vehicleType->title ?? 'N/A' }}</td>
                                    <td>{{ $subscription->amount ?? $subscription->membershipPlan->price }}</td>
                                    <td>{{ $subscription->membershipPlan->duration_days ?? 'N/A' }} days</td>
                                    <td>{{ $subscription->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('subscription.payment_status', $subscription->id) }}" class="btn btn-sm btn-primary">
                                            View Payment Status
                                        </a>
                                        <button type="button" class="btn btn-sm btn-success" data-toggle="modal" data-target="#setRfidModal{{ $subscription->id }}">
                                            Set RFID
                                        </button>
                                        <!-- Modal -->
                                        <div class="modal fade" id="setRfidModal{{ $subscription->id }}" tabindex="-1" role="dialog" aria-labelledby="setRfidModalLabel{{ $subscription->id }}" aria-hidden="true">
                                            <div class="modal-dialog" role="document">
                                                <div class="alert alert-danger d-none" id="rfid-error-{{ $subscription->id }}"></div>
                                                <div class="alert alert-success d-none" id="rfid-success-{{ $subscription->id }}"></div>
                                                <form method="POST" action="{{ route('subscription.set_rfid', $subscription->id) }}" class="rfid-form" data-id="{{ $subscription->id }}">
                                                    @csrf
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title" id="setRfidModalLabel{{ $subscription->id }}">Set RFID for {{ $subscription->membershipPlan->planType->name ?? 'Plan' }}</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="form-group">
                                                                <label for="rfid_{{ $subscription->id }}">RFID</label>
                                                                <input type="text" name="rfid" id="rfid_{{ $subscription->id }}" class="form-control" 
                                                                    value="{{ old('rfid', $subscription->rfid ?? '') }}" required>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="submit" class="btn btn-primary">Save RFID</button>
                                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center">No membership purchases found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    {{ $subscriptions->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('js')
<script>
    $(document).ready(function () {
        $('.rfid-form').on('submit', function (e) {
            e.preventDefault();

            let form = $(this);
            let id = form.data('id');
            let url = form.attr('action');
            let token = form.find('input[name="_token"]').val();
            let rfid = form.find('input[name="rfid"]').val();

            // Clear previous messages
            $('#rfid-error-' + id).addClass('d-none').text('');
            $('#rfid-success-' + id).addClass('d-none').text('');

            $.ajax({
                url: url,
                method: 'POST',
                data: {
                    _token: token,
                    rfid: rfid
                },
                success: function (response) {
                    $('#rfid-success-' + id).removeClass('d-none').text('RFID saved successfully.');

                    // Optional: Close the modal after a short delay
                    // setTimeout(function () {
                    //     $('#setRfidModal' + id).modal('hide');
                    //     location.reload(); // Optional: reload to reflect updates
                    // }, 1000);
                },
                error: function (xhr) {
                    let errorMsg = 'An error occurred.';

                    if (xhr.status === 422) {
                        let errors = xhr.responseJSON.errors;
                        errorMsg = Object.values(errors).join(' ');
                    }

                    $('#rfid-error-' + id).removeClass('d-none').text('RFID not saved. Something went wrong.');
                }
            });
        });
    });
</script>
@endpush