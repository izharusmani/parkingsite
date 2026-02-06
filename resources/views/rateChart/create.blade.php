@extends('layouts.app', ['title' => __('Add Rate Card')],['activePage' => 'rateChartList'])

@section('content')
    @include('layouts.headers.header', [
        'class'=>'info',
        'title'=>"Add Rate Card",'description'=>'',
        'icon'=>'fas fa-home',
        'breadcrumb'=>array([
        'text'=>'Rate Card',
        'link'=>route('rate_chart.index')
],['text'=>'Add Rate Card'])])   

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="shadow card bg-secondary">
                    <div class="bg-white border-0 card-header">
                        <div class="row align-items-center">
                            <div class="text-right col-12">
                                <a href="{{ route('rate_chart.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('rate_chart.store') }}" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            <div class="pl-lg-4">
                                <div class="form-group{{ $errors->has('vehicle_type') ? ' has-danger' : '' }}">
                                    <label class="form-control-label">{{ __('Vehicle Type') }}</label>
                                    <select name="vehicle_type" class="form-control form-control-alternative{{ $errors->has('vehicle_type') ? ' is-invalid' : '' }}" required>
                                        @foreach ($vehicleList as $vehicle)
                                            <option value="{{ $vehicle->id }}" {{ old('vehicle_type') == $vehicle->id ? 'selected' : '' }}>{{ $vehicle->title }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('vehicle_type'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('vehicle_type') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- <div class="form-group{{ $errors->has('praking_hours') ? ' has-danger' : '' }}">
                                    <label class="form-control-label">{{ __('Parking Hours') }}</label>
                                    <select name="praking_hours" class="form-control form-control-alternative{{ $errors->has('praking_hours') ? ' is-invalid' : '' }}" required>
                                        @foreach ($parkingHoursList as $hours)
                                            <option value="{{ $hours->id }}" {{ old('praking_hours') == $hours->id ? 'selected' : '' }}>{{ $hours->title }}</option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('praking_hours'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('praking_hours') }}</strong>
                                        </span>
                                    @endif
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
                                    <input type="time" name="from_time" id="from_time" class="form-control" required>                                    
                                    @if ($errors->has('from_time'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('from_time') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- To Time -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('To Time') }}</label>
                                    <input type="time" name="to_time" id="to_time" class="form-control" required>
                                    @if ($errors->has('to_time'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('to_time') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="form-group{{ $errors->has('rate') ? ' has-danger' : '' }}">
                                    <label class="form-control-label">{{ __('Rate') }}</label>
                                    <input type="text" name="rate" class="numberInput form-control form-control-alternative{{ $errors->has('rate') ? ' is-invalid' : '' }}" placeholder="{{ __('Rate') }}" value="{{ old('rate') }}" required>
                                    @if ($errors->has('rate'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('rate') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="text-center">
                                    <button type="submit" class="mt-4 btn btn-primary">{{ __('Save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@endsection
