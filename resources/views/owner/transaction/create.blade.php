@extends('owner.app', ['title' => __('Add Transaction ')], ['activePage' => 'transaction'])

@section('content')
@include('owner.layouts.headers.header',
array(
'class'=>'info',
'title'=>"Add Transaction",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Add Transaction'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <h3 class="mb-0">{{ __('Create New Transaction') }}</h3>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('transaction.store') }}">
                        @csrf

                        <div class="form-group">
                            <label for="vehicle_id">{{ __('Vehicle Type') }}</label>
                            <select name="vehicle_id" class="form-control" required>
                                <option value="">{{ __('Select Vehicle Type') }}</option>
                                @foreach($vehicleTypes as $type)
                                    <option value="{{ $type->id }}">
                                        {{ $type->title ?? 'No Vehicle Type' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="parking_space_id">{{ __('Parking Spaces') }}</label>
                            <select name="parking_space_id" class="form-control" required>
                                <option value="">{{ __('Select Parking Space') }}</option>
                                @foreach($parkingSpaces as $space)
                                    <option value="{{ $space->id }}">
                                        {{ $space->title ?? 'No Parking Space' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="in_time">{{ __('In Time') }}</label>
                            <input type="time" name="in_time" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="out_time">{{ __('Out Time') }}</label>
                            <input type="time" name="out_time" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="vehicle_number">{{ __('Vehicle Number') }}</label>
                            <input type="text" name="vehicle_number" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="actual_amount">{{ __('Actual Amount') }}</label>
                            <input type="number" step="0.01" name="actual_amount" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="collected_amount">{{ __('Collected Amount') }}</label>
                            <input type="number" step="0.01" name="collected_amount" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="transaction_date">{{ __('Transaction Date') }}</label>
                            <input type="datetime-local" name="transaction_date" class="form-control" required>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('transaction.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                            <button type="submit" class="btn btn-primary">{{ __('Save Transaction') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
