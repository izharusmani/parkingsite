@extends('layouts.app', ['title' => __(' Space View ')],['activePage' => 'spaces'])
@section('content')
  @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Space View",'description'=>'',
          'icon'=>'fas fa-home',
          'breadcrumb'=>array([
            'text'=>'Space View'
])))

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('parking-spaces.create') }}" class="btn btn-sm btn-primary">{{ __('Add Space') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="px-4 pt-4">
                        <form method="GET" action="{{ route('parking-spaces.index') }}" class="form-inline">
                            <div class="form-group mb-2 mr-2">
                                <input type="text" name="search" class="form-control" placeholder="Search spaces..." value="{{ request('search') }}">
                            </div>

                            <div class="form-group mb-2 mr-2">
                                <select name="parking_type_id" class="form-control">
                                    <option value="">All Parking Types</option>
                                    @foreach($parkingTypes as $type)
                                        <option value="{{ $type->id }}" {{ request('parking_type_id') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary mb-2">Filter</button>
                            @if(request()->has('search') || request()->has('parking_type_id'))
                                <a href="{{ route('parking-spaces.index') }}" class="btn btn-secondary mb-2">Reset</a>
                            @endif
                        </form>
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

                    <div class="table-responsive" style="padding: 20px;">
                        <table class="table datatable1 align-items-center table-flush p-3">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">{{ __('#') }}</th>
                                    <th scope="col">{{ __('Name') }}</th>
                                    <th scope="col">{{ __('Description') }}</th>
                                    <th scope="col">{{ __('Address') }}</th>
                                    <th scope="col">{{ __('Parking Type') }}</th> <!-- ✅ Added -->
                                    <th scope="col">{{ __('Time') }}</th>
                                    <th scope="col">{{ __('Offline Payment') }}</th>
                                    <th scope="col">{{ __('Verify') }}</th>
                                    <th scope="col">{{ __('Status') }}</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($parkingSpace as $pspace)
                                    <tr>
                                        <td>{{ $loop->iteration}}</td>
                                        <td>{{ $pspace->title }}</td>
                                        <td>{{ $pspace->description }}</td>
                                        <td>{{ $pspace->address }}</td>
                                        <td>
                                            {{ $pspace->parkingType->name ?? 'N/A' }} <!-- ✅ Added -->
                                        </td>
                                        <td>
                                            @if ($pspace->available_all_day ==1)
                                                24/7  
                                            @else
                                                {{ $pspace->open_time  }} To {{ $pspace->close_time  }}
                                            @endif
                                        </td>      
                                        <td>
                                            <span class="badge badge-pill badge-{{$pspace->offline_payment ==0 ? 'warning' : 'success'}}">
                                                {{$pspace->offline_payment ==1 ? 'Yes':'No'}}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge badge-pill badge-{{$pspace->verified ==0 ? 'warning' : 'success'}}">
                                                {{$pspace->verified ==1 ? 'Yes':'No'}}
                                            </span>
                                        </td>
                                        <td>   
                                            <span class="badge badge-pill badge-{{$pspace->status == 0 ? 'warning' : 'success'}}">
                                            {{$pspace->status == 1 ? 'Enable':'Disable'}}
                                            </span>
                                        </td>
                                        <td class="text-right">
                                            <div class="dropdown">
                                                <a class="btn btn-sm btn-icon-only text-light" href="#" role="button"
                                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-ellipsis-v"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                                    <a class="dropdown-item rtl_edit"  href="{{ route('parking-spaces.edit',$pspace) }}">{{ __('Edit') }}</a>
                                                    <form action="{{ route('parking-spaces.destroy', $pspace->id) }}" method="post">
                                                        @csrf
                                                        @method('delete')
                                                        <button type="button" class="dropdown-item"
                                                            onclick="confirm('{{ __("Are you sure you want to delete this space?") }}') ? this.parentElement.submit() : ''">
                                                            {{ __('Delete') }}
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{ $parkingSpace->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
