@extends('owner.app', ['title' => __('Transactions ')], ['activePage' => 'transaction'])

@section('content')
@include('owner.layouts.headers.header',
array(
'class'=>'info',
'title'=>"Transactions",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Transactions'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0 d-flex justify-content-between">
                    <h3 class="mb-0">{{ __('Transaction List') }}</h3>
                    <a href="{{ route('transaction.create') }}" class="btn btn-primary">{{ __('Add Transaction') }}</a>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('Vehicle Type') }}</th>
                                <th scope="col">{{ __('Vehicle Number') }}</th>
                                <th scope="col">{{ __('User') }}</th>
                                <th scope="col">{{ __('Parking Space') }}</th>
                                <th scope="col">{{ __('In Time') }}</th>
                                <th scope="col">{{ __('Out Time') }}</th>
                                <th scope="col">{{ __('Actual Amount') }}</th>
                                <th scope="col">{{ __('Collected Amount') }}</th>
                                <th scope="col">{{ __('Transaction Date') }}</th>
                                <th scope="col">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $key => $transaction)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $transaction->vehicleType->title ?? 'N/A' }}</td>
                                    <td>{{ $transaction->vehicle_number }}</td>
                                    <td>{{ $transaction->user->name ?? 'N/A' }}</td>
                                    <td>{{ $transaction->parkingSpace->title ?? 'N/A' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaction->in_time)->format('h:i A') }}</td>
                                    <td>{{ $transaction->out_time ? \Carbon\Carbon::parse($transaction->out_time)->format('h:i A') : 'N/A' }}</td>
                                    <td>{{ $transaction->actual_amount }}</td>
                                    <td>{{ $transaction->collected_amount }}</td>
                                    <td>{{ $transaction->transaction_date }}</td>
                                    <td>
                                        <a href="{{ route('transaction.edit', $transaction->id) }}" class="btn btn-sm btn-info">Edit</a>
                                        <form action="{{ route('transaction.destroy', $transaction->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection