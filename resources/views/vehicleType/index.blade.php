@extends('layouts.app', ['title' => __('Vehicle Type ')], ['activePage' => 'vehicleType'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"Vehicle Type",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Vehicle Type'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="card-header border-0">
                    <div class="row align-items-center justify-content-between">
                        <!-- Left Section: Search Form and Status Filter -->
                        <div class="col-md-8 col-12">
                            <form method="GET" action="{{ route('vehicle_type.index') }}" class="form-inline">
                                <div class="row w-100">
                                    <!-- Search Input -->
                                    <div class="col-md-3 col-12 mb-3 mb-md-0 mr-2">
                                        <input type="text" name="search" class="form-control" placeholder="Search by Title" value="{{ request('search') }}">
                                    </div>

                                    <!-- Status Filter -->
                                    <!-- <div class="col-md-3 col-12 mb-3 mb-md-0">
                                        <select name="status" class="form-control">
                                            <option value="">-- Select Status --</option>
                                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                    </div> -->

                                    <!-- Filter Button -->
                                    <div class="col-md-4 col-6 mb-3 mb-md-0">
                                        <button type="submit" class="btn btn-primary">Filter</button>
                                        <a href="{{ route('vehicle_type.index') }}" class="btn btn-secondary">Reset</a>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Right Section: Add Vehicle Type Button -->
                        <div class="col-md-4 col-12 text-md-right text-center mt-3 mt-md-0">
                            <a href="{{ route('vehicle_type.create') }}" class="btn btn-sm btn-primary">Add Vehicle Type</a>
                        </div>
                    </div>
                </div>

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

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">{{ __('#') }}</th>
                                <th scope="col">{{ __('Type') }}</th>
                                <!-- <th scope="col">{{ __('Total Slots') }}</th>
                                <th scope="col">{{ __('Available Slots') }}</th> -->
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col">{{ __('Creation Date') }}</th>
                                <th scope="col">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($VehicleType as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->title }}</td>
                                <!-- <td>{{ $item->total_slots }}</td>
                                <td>{{ $item->available_slots }}</td> -->
                                <td>
                                    <span class="badge badge-pill badge-{{ $item->status == 0 ? 'warning' : 'success' }}">
                                        {{ $item->status == 1 ? 'Enable' : 'Disable' }}
                                    </span>
                                </td>
                                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('vehicle_type.edit', $item) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-edit"></i> {{ __('Edit') }}
                                    </a>
                                    <form action="{{ route('vehicle_type.destroy', $item) }}" method="post" class="d-inline">
                                        @csrf
                                        @method('delete')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('{{ __('Are you sure you want to delete this vehicle type?') }}')">
                                            <i class="fas fa-trash"></i> {{ __('Delete') }}
                                        </button>
                                    </form>
                                    <a href="{{ route('rate_chart.show', $item->id) }}" class="btn btn-sm btn-primary">
                                        <i class="fas fa-list"></i> {{ __('Rate Chart List') }}
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <!-- Pagination links -->
                    {{ $VehicleType->links() }}
                </div>
                
            </div>
        </div>
    </div>
</div>
@endsection
