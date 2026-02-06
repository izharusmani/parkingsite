@extends('owner.app', ['title' => __('Add Rate Card')],['activePage' => 'rateChartList'])

@section('content')
    @include('owner.layouts.headers.header', [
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
                                <a href="{{ route('rate-card.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('rate-card.store') }}" autocomplete="off" enctype="multipart/form-data">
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

                                <!-- Parking Space -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('Parking Space') }}</label>
                                    <select name="parking_space" class="form-control form-control-alternative{{ $errors->has('parking_space') ? ' is-invalid' : '' }}" required>
                                        @foreach ($parkingSpaceList as $space)
                                            <option value="{{ $space->id }}" {{ old('parking_space') == $space->id ? 'selected' : '' }}>
                                                {{ $space->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @if ($errors->has('parking_space'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('parking_space') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- From Time -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('From Time') }}</label>
                                    <input type="time" name="from_time" class="form-control form-control-alternative{{ $errors->has('from_time') ? ' is-invalid' : '' }}" value="{{ old('from_time') }}" required>
                                    @if ($errors->has('from_time'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('from_time') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- To Time -->
                                <div class="form-group">
                                    <label class="form-control-label">{{ __('To Time') }}</label>
                                    <input type="time" name="to_time" class="form-control form-control-alternative{{ $errors->has('to_time') ? ' is-invalid' : '' }}" value="{{ old('to_time') }}" required>
                                    @if ($errors->has('to_time'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('to_time') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <div class="form-group{{ $errors->has('rate') ? ' has-danger' : '' }}">
                                    <label class="form-control-label">{{ __('Rate') }}</label>
                                    <input type="number" name="rate" class="form-control form-control-alternative{{ $errors->has('rate') ? ' is-invalid' : '' }}" placeholder="{{ __('Rate') }}" value="{{ old('rate') }}" required>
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
