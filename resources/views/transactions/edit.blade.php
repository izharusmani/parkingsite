@extends('layouts.app', ['title' => __('Edit Transaction')])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>'Edit Transaction',
'icon'=>'fas fa-edit',
'breadcrumb'=>array([
'text'=>'Transactions','route'=>'transactions.index'
],[
'text'=>'Edit Transaction'
])
))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <h3 class="mb-0">{{ __('Edit Transaction') }}</h3>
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

                    <form method="POST" action="{{ route('transactions.update', $transaction->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="vehicle_id">{{ __('Vehicle Type') }}</label>
                            <select name="vehicle_id" class="form-control" required>
                                <option value="">{{ __('Select Vehicle Type') }}</option>
                                @foreach($vehicleTypes as $type)
                                    <option value="{{ $type->id }}" {{ $transaction->vehicle_id == $type->id ? 'selected' : '' }}>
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
                                    <option value="{{ $space->id }}" {{ $transaction->parking_space_id == $space->id ? 'selected' : '' }}>
                                        {{ $space->title ?? 'No Parking Space' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="user_id">{{ __('Users') }}</label>
                            <select name="user_id" class="form-control" required>
                                <option value="">{{ __('Select User') }}</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $transaction->user_id == $user->id ? 'selected' : '' }}>
                                        {{ $user->name ?? 'No User' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="in_time">{{ __('In Time') }}</label>
                            <input type="time" name="in_time" class="form-control" value="{{ $transaction->in_time }}" required>
                        </div>

                        <div class="form-group">
                            <label for="out_time">{{ __('Out Time') }}</label>
                            <input type="time" name="out_time" class="form-control" value="{{ $transaction->out_time }}">
                        </div>

                        <div class="form-group">
                            <label for="vehicle_number">{{ __('Vehicle Number') }}</label>
                            <input type="text" name="vehicle_number" class="form-control" value="{{ $transaction->vehicle_number }}" required>
                        </div>

                        <div class="form-group">
                            <label for="actual_amount">{{ __('Actual Amount') }}</label>
                            <input type="number" step="0.01" name="actual_amount" class="form-control" value="{{ $transaction->actual_amount }}" required>
                        </div>

                        <div class="form-group">
                            <label for="collected_amount">{{ __('Collected Amount') }}</label>
                            <input type="number" step="0.01" name="collected_amount" class="form-control" value="{{ $transaction->collected_amount }}" required>
                        </div>

                        <div class="form-group">
                            <label for="transaction_date">{{ __('Transaction Date') }}</label>
                            <input type="text" id="transaction_date" name="transaction_date" class="form-control" value="{{ $transaction->transaction_date }}">
                        </div>

                        <div class="text-right">
                            <a href="{{ route('transactions.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                            <button type="submit" class="btn btn-primary">{{ __('Update Transaction') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
