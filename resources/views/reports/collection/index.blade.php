@extends('layouts.app', ['title' => __('Collection Report ')],['activePage' => 'collection-report'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"Collection Report",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Collection Report'
])))

<div class="container-fluid mt-4">

    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <label>Start Date</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control">

        </div>
        <div class="col-md-3">
            <label>End Date</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control">
        </div>
        <div class="col-md-2">
            <label>Parking Space</label>
            <select name="parking_space_id" class="form-control">
                <option value="">All</option>
                @foreach($spaces as $space)
                    <option value="{{ $space->id }}" {{ request('parking_space_id') == $space->id ? 'selected' : '' }}>
                        {{ $space->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label>User</label>
            <select name="user_id" class="form-control">
                <option value="">All</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label>Vehicle Type</label>
            <select name="vehicle_id" class="form-control">
                <option value="">All</option>
                @foreach($vehicleTypes as $vt)
                    <option value="{{ $vt->id }}" {{ request('vehicle_id') == $vt->id ? 'selected' : '' }}>
                        {{ $vt->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-12 d-flex justify-content-end gap-2 mt-3">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a href="{{ route('collection-report.export', request()->all()) }}" class="btn btn-success">Export</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Vehicle Number</th>
                    <th>Vehicle Type</th>
                    <th>Parking Space</th>
                    <th>User</th>
                    <th>Transaction Date</th>
                    <th>In Time</th>
                    <th>Out Time</th>
                    <th>Actual Amount</th>
                    <th>Collected Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $tx)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $tx->vehicle_number }}</td>
                        <td>{{ $tx->vehicleType->title ?? '' }}</td>
                        <td>{{ $tx->parkingSpace->title ?? '' }}</td>
                        <td>{{ $tx->user->name ?? '' }}</td>
                        <td>{{ $tx->transaction_date }}</td>
                        <td>{{ $tx->in_time }}</td>
                        <td>{{ $tx->out_time }}</td>
                        <td>{{ number_format($tx->actual_amount, 2) }}</td>
                        <td>{{ number_format($tx->collected_amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $transactions->links() }}
    </div>
</div>
@endsection