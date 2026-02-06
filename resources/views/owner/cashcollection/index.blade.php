@extends('owner.app', ['title' => __('Cash Collection')],['activePage' => 'cash-collection'])

@section('content')
@include('owner.layouts.headers.header',
array(
'class'=>'info',
'title'=>"Cash Collection",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Cash Collection'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">{{ __('Cash Collection List') }}</h3>
                        <a href="{{ route('cash-collection.create') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> {{ __('Add New Collection') }}
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">{{ __('Date') }}</th>
                                <th scope="col">{{ __('Parking Owner') }}</th>
                                <th scope="col">{{ __('Daily Closure Amount') }}</th>
                                <th scope="col">{{ __('Actual Collected Amount') }}</th>
                                <th scope="col">{{ __('Due Amount') }}</th>
                                <th scope="col">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($collections as $collection)
                                <tr>
                                    <td>{{ \Carbon\Carbon::parse($collection->daily_closure_date)->format('d M, Y') }}</td>
                                    <td>{{ $collection->parkingOwner->name ?? '-' }}</td>
                                    <td>{{ number_format($collection->daily_closure_amount, 2) }}</td>
                                    <td>{{ number_format($collection->actual_collected_amount, 2) }}</td>
                                    <td>{{ number_format($collection->due_amount, 2) }}</td>
                                    <td>
                                        <a href="{{ route('cash-collection.edit', $collection->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('cash-collection.destroy', $collection->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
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

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.day_collected_amount, .actual_collected_amount').forEach(input => {
            input.addEventListener('input', function () {
                let row = this.closest('tr');
                let dayCollected = parseFloat(row.querySelector('.day_collected_amount').value) || 0;
                let actualCollected = parseFloat(row.querySelector('.actual_collected_amount').value) || 0;
                let dueAmount = actualCollected - dayCollected;
                row.querySelector('.due_amount').value = dueAmount.toFixed(2);
            });
        });
    });
</script>
@endsection
