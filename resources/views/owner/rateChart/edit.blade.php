@extends('owner.app', ['title' => __('Update Rate Card')], ['activePage' => 'updateRateChart'])

@section('content')
@include('owner.layouts.headers.header',
array(
'class'=>'info',
'title'=>"Update Rate Card",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Update Rate Card'
])))

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="shadow card bg-secondary">
                    <div class="bg-white border-0 card-header">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('rate-card.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('rate-card.update', $rateChart->id) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="pl-lg-4">
                                <!-- Vehicle Type -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('Vehicle Type') }}</label>
                                    <select name="vehicle_type" class="form-control" required>
                                        @foreach ($vehicleList as $vehicle)
                                            <option value="{{ $vehicle->id }}" {{ $rateChart->vehicle_type == $vehicle->id ? 'selected' : '' }}>
                                                {{ $vehicle->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Parking Space -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('Parking Space') }}</label>
                                    <select name="parking_space" class="form-control" required>
                                        @foreach ($parkingSpaceList as $space)
                                            <option value="{{ $space->id }}" {{ $rateChart->parking_space == $space->id ? 'selected' : '' }}>
                                                {{ $space->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- From Time -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('From Time') }}</label>
                                    <input type="time" name="from_time" class="form-control" value="{{ \Carbon\Carbon::parse($rateChart->from_time)->format('H:i') }}" required>
                                </div>

                                <!-- To Time -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('To Time') }}</label>
                                    <input type="time" name="to_time" class="form-control" value="{{ \Carbon\Carbon::parse($rateChart->to_time)->format('H:i') }}" required>
                                </div>

                                <!-- Rate -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('Rate') }}</label>
                                    <input type="number" name="rate" class="form-control" value="{{ $rateChart->rate }}" required>
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
