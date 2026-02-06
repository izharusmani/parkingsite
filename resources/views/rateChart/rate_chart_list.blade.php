@extends('layouts.app', ['title' => __('Rate Card List')],['activePage' => 'rateChartList'])

@section('content')
@include('layouts.headers.header', 
    array(
        'class' => 'info', 
        'title' => "Rate Card", 
        'description' => '',
        'icon' => 'fas fa-home', 
        'breadcrumb' => array(['text' => 'Rate Card'])
    )
)

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <div class="row align-items-center">
                        <div class="text-right col-12">
                            <a href="{{ route('rate_chart.create') }}" class="btn btn-sm btn-primary">{{ __('Add Rate Card') }}</a>
                        </div>
                    </div>
                </div>

                <!-- Filter Form -->
                <form method="GET" action="{{ route('rate_chart.index') }}">
                    <div class="card-body">
                        <div class="form-row align-items-end">
                            <div class="col-md-3 mb-3">
                                <label for="vehicle_type">Vehicle Type</label>
                                <select name="vehicle_type" id="vehicle_type" class="form-control">
                                    <option value="">-- Select Vehicle Type --</option>
                                    @foreach($vehicleList as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ request('vehicle_type') == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="parking_space">Parking Space</label>
                                <select name="parking_space" id="parking_space" class="form-control">
                                    <option value="">-- Select Parking Space --</option>
                                    @foreach($parkingSpaceList as $space)
                                        <option value="{{ $space->id }}" {{ request('parking_space') == $space->id ? 'selected' : '' }}>{{ $space->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="search">Search (Vehicle, Parking Space, Rate)</label>
                                <input type="text" name="search" id="search" class="form-control" value="{{ request('search') }}" placeholder="Search by Vehicle Type, Parking Space, or Rate">
                            </div>

                            <div class="col-md-2 mb-3">
                                <button type="submit" class="btn btn-primary">Filter</button>
                                <a href="/rate_chart" class="btn btn-secondary mb-2">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>


                <!-- Status Alert -->
                <div class="col-12">
                    @if (session('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('status') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">{{ __('#') }}</th>
                                <th scope="col">{{ __('Vehicle Type') }}</th>
                                <th scope="col">{{ __('Space Zone') }}</th>
                                <th scope="col">{{ __('From Time') }}</th>
                                <th scope="col">{{ __('To Time') }}</th>
                                <th scope="col">{{ __('Parking Space') }}</th>
                                <th scope="col">{{ __('Rate') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col">{{ __('Creation Date') }}</th>
                                <th scope="col">{{ __('Action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rateCharts as $rateChart)
                                <tr>
                                    <td>{{ $rateChart->id }}</td>
                                    <td>{{ $rateChart->vehicleType->title }}</td>
                                    <td>{{ $rateChart->zone->name ?? '-' }}</td>
                                    <td>{{ $rateChart->from_time ? $rateChart->from_time : 'N/A' }}</td>
                                    <td>{{ $rateChart->to_time ? $rateChart->to_time : 'N/A' }}</td>
                                    <td>{{ $rateChart->parkingSpace->title ?? 'N/A' }}</td>
                                    <td>{{ $rateChart->rate }}</td>
                                    <td>
                                        @if($rateChart->status == 1)
                                            <span class="badge badge-success">Enable</span>
                                        @else
                                            <span class="badge badge-danger">Disable</span>
                                        @endif
                                    </td>
                                    <td>{{ $rateChart->created_at->setTimezone('Asia/Kolkata')->format('d-m-Y h:i A') }}</td>
                                    <td>
                                        <a href="{{ route('rate_chart.edit', $rateChart->id) }}" class="btn btn-primary btn-sm">Edit</a>
                                        <form action="{{ route('rate_chart.destroy', $rateChart->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Pagination -->
                    {{ $rateCharts->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
