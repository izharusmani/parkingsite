@extends('owner.app', ['title' => __('Vehicle Type ')], ['activePage' => 'vehicleType'])

@section('content')
@include('owner.layouts.headers.header',
array(
'class'=>'info',
'title'=>"Vehicle Type",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Vehicle Type'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <!-- <div class="row align-items-center">
                        <div class="text-right col-12">
                            <a href="{{ route('vehicle-type.create') }}" class="btn btn-sm btn-primary">{{ __('Add Vehicle Type') }}</a>
                        </div>
                    </div> -->
                </div>

                <div class="col-12">
                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif
                </div>

                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">{{ __('#') }}</th>
                                <th scope="col">{{ __('Type') }}</th>
                                <th scope="col">{{ __('Total Slots') }}</th>
                                <th scope="col">{{ __('Available Slots') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col">{{ __('Creation Date') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($vehicleTypes as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->title }}</td>
                                <td>{{ $item->total_slots }}</td>
                                <td>{{ $item->available_slots }}</td>
                                <td>
                                    <span class="badge badge-pill badge-{{ $item->status == 0 ? 'warning' : 'success' }}">
                                        {{ $item->status == 1 ? 'Enable' : 'Disable' }}
                                    </span>
                                </td>
                                <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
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
