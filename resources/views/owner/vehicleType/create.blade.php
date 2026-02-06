@extends('owner.app', ['title' => __('Vehicle Type')], ['activePage' => 'vehicleType'])

@section('content')
    @include('owner.layouts.headers.header', ['title' => __('Add Vehicle Type')])   

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('vehicle_type.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('vehicle_type.store') }}" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            <div class="pl-lg-4">
                                <!-- Title -->
                                <div class="form-group{{ $errors->has('title') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="title">{{ __('Title') }}</label>
                                    <input type="text" name="title" id="input-name" 
                                        class="form-control form-control-alternative{{ $errors->has('title') ? ' is-invalid' : '' }}" 
                                        placeholder="{{ __('Title') }}" value="{{ old('title') }}" autofocus required>
                                    @if ($errors->has('title'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('title') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- Status -->
                                <div class="form-group{{ $errors->has('status') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="status">{{ __('Status') }}</label>
                                    <select name="status" class="form-control form-control-alternative{{ $errors->has('status') ? ' is-invalid' : '' }}" required>
                                        <option value="1" {{ old('status') == 1 ? 'selected' : 'selected' }}>{{ __('Enable') }}</option>
                                        <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>{{ __('Disable') }}</option>
                                    </select>
                                    @if ($errors->has('status'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('status') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- Total Slots -->
                                <div class="form-group{{ $errors->has('total_slots') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="total_slots">{{ __('Total Slots') }}</label>
                                    <input type="number" name="total_slots" id="total_slots"
                                        class="form-control form-control-alternative{{ $errors->has('total_slots') ? ' is-invalid' : '' }}"
                                        placeholder="{{ __('Enter total slots') }}" value="{{ old('total_slots') }}" required>
                                    @if ($errors->has('total_slots'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('total_slots') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- Available Slots -->
                                <div class="form-group{{ $errors->has('available_slots') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="available_slots">{{ __('Available Slots') }}</label>
                                    <input type="number" name="available_slots" id="available_slots"
                                        class="form-control form-control-alternative{{ $errors->has('available_slots') ? ' is-invalid' : '' }}"
                                        placeholder="{{ __('Enter available slots') }}" value="{{ old('available_slots') }}" required>
                                    @if ($errors->has('available_slots'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('available_slots') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- Image -->
                                <div class="form-group{{ $errors->has('image') ? ' has-danger' : '' }}">
                                    <label class="form-control-label" for="image">{{ __('Image') }}</label>
                                    <input type="file" name="image"
                                        class="form-control form-control-alternative{{ $errors->has('image') ? ' is-invalid' : '' }}">
                                    @if ($errors->has('image'))
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $errors->first('image') }}</strong>
                                        </span>
                                    @endif
                                </div>

                                <!-- Submit Button -->
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary mt-4">{{ __('Save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
