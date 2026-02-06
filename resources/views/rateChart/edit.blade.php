@extends('layouts.app', ['title' => __('Update Rate Card')], ['activePage' => 'updateRateChart'])

@section('content')
@include('layouts.headers.header',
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
                                <a href="{{ route('rate_chart.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('rate_chart.update', $rateChart->id) }}" enctype="multipart/form-data">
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
                                    @error('vehicle_type')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Parking Hours -->
                                <!-- <div class="form-group">
                                    <label class="form-control-label">{{ __('Parking Hours') }}</label>
                                    <select name="praking_hours" class="form-control" required>
                                        @foreach ($parkingHoursList as $hours)
                                            <option value="{{ $hours->id }}" {{ $rateChart->praking_hours == $hours->id ? 'selected' : '' }}>
                                                {{ $hours->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div> -->

                                <!-- Parking Space -->
                                <div class="form-group">
                                    <label for="parking_space">Parking Space</label>
                                    <select id="parking_space" name="parking_space" class="form-control">
                                        <option value="">-- Select Parking Space --</option>
                                        @foreach ($parkingSpaceList as $space)
                                            <option value="{{ $space->id }}" {{ old('parking_space', $rateChart->parking_space ?? '') == $space->id ? 'selected' : '' }}>
                                                {{ $space->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="zone_id">Zone</label>
                                    <select id="zone_id" name="zone_id" class="form-control">
                                        <option value="">-- Select Zone --</option>
                                        @if(isset($zones))
                                            @foreach($zones as $zone)
                                                <option value="{{ $zone->id }}" {{ old('zone_id', $rateChart->zone_id ?? '') == $zone->id ? 'selected' : '' }}>
                                                    {{ $zone->name }}
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>


                                <!-- From Time -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('From Time') }}</label>
                                    <input type="text" id="from_time" name="from_time" class="form-control" value="{{ $rateChart->from_time }}" required>
                                    
                                    @error('from_time')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- To Time -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('To Time') }}</label>
                                    <input type="time" id="to_time" name="to_time" class="form-control" value="{{ $rateChart->to_time }}" required>
                                    @error('to_time')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Rate -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('Rate') }}</label>
                                    <input type="text" name="rate" class="numberInput form-control" value="{{ $rateChart->rate }}" required>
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
