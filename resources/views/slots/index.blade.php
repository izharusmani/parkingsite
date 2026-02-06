@extends('layouts.app', ['title' => __('Slots List')], ['activePage' => 'slots'])

@section('content')
    @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Slots List", 'description'=>'',
          'icon'=>'fas fa-parking',
          'breadcrumb'=>array([
            'text'=>'Slots'
          ]))
    )
    
    <div class="container">
        <div class="card">
            <div class="card-header">
                <h3 class="mb-0">Slots Management</h3>
                <a href="{{ route('slots.create') }}" class="btn btn-primary float-right">Add New Slot</a>
            </div>
            <div class="card-body">
                {{-- Filter Form --}}
                <form method="GET" action="{{ route('slots.index') }}" class="mb-4">
                    <div class="row">
                        <div class="col-md-3">
                            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search by name">
                        </div>
                        <div class="col-md-3">
                            <select name="space_id" class="form-control">
                                <option value="">All Parking Spaces</option>
                                @foreach($parkingSpaces as $space)
                                    <option value="{{ $space->id }}" {{ request('space_id') == $space->id ? 'selected' : '' }}>
                                        {{ $space->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="vehicle_type_id" class="form-control">
                                <option value="">All Vehicle Types</option>
                                @foreach($vehicleTypes as $type)
                                    <option value="{{ $type->id }}" {{ request('vehicle_type_id') == $type->id ? 'selected' : '' }}>
                                        {{ $type->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex">
                            <button type="submit" class="btn btn-primary mr-2">Filter</button>
                            <a href="{{ route('slots.index') }}" class="btn btn-secondary">Reset</a>
                        </div>
                    </div>
                </form>


                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Zone/Floor</th>
                                <th>Parking Space</th>
                                <th>Vehicle Type</th>
                                <th>Name</th>
                                <th>IP Address</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($slots as $slot)
                                <tr>
                                    <td>{{ $slot->id }}</td>
                                    <td>{{ $slot->zone->name ?? 'N/A' }}</td>
                                    <td>{{ $slot->parkingSpace->title ?? 'N/A' }}</td>
                                    <td>{{ $slot->vehicleType->title ?? 'N/A' }}</td>
                                    <td>{{ $slot->name }}</td>
                                    <td>{{ $slot->ip_address ?? 'N/A' }}</td>
                                    <td>{{ $slot->position }}</td>
                                    <td>
                                        @if($slot->status == 1)
                                            <span class="badge badge-success">Available</span>
                                        @else
                                            <span class="badge badge-danger">Booked</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('slots.edit', $slot->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('slots.destroy', $slot->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center">No slots found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-center mt-3">
                    {!! $slots->appends(request()->query())->links() !!}
                </div>
            </div>


            <!-- <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success">
                        {{ session('status') }}
                    </div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>ID</th>
                                <th>Zone/Floor</th>
                                <th>Parking Space</th>
                                <th>Vehicle Type</th>
                                <th>Name</th>
                                <th>IP Address</th>
                                <th>Position</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($slots as $slot)
                                <tr>
                                    <td>{{ $slot->id }}</td>
                                    <td>{{ $slot->zone->name ?? 'N/A' }}</td>
                                    <td>{{ $slot->parkingSpace->title ?? 'N/A' }}</td>
                                    <td>{{ $slot->vehicleType->title ?? 'N/A' }}</td>
                                    <td>{{ $slot->name }}</td>
                                    <td>{{ $slot->ip_address ?? 'N/A' }}</td>
                                    <td>{{ $slot->position }}</td>
                                    <td>
                                        @if($slot->status == 1)
                                            <span class="badge badge-success">Available</span>
                                        @else
                                            <span class="badge badge-danger">Booked</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('slots.edit', $slot->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('slots.destroy', $slot->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div> -->
        </div>
    </div>
@endsection
