@extends('layouts.app', ['title' => __('Parking Facilities ')],['activePage' => 'facilities'])

@section('content')
  @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Parking Facilities",'description'=>'',
          'icon'=>'fas fa-home',
          'breadcrumb'=>array([
            'text'=>'Parking Facilities'
])))

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('facilities.create') }}" class="btn btn-sm btn-primary">{{ __('Add Parking Facilities') }}</a>
                            </div>
                        </div>
                    </div>

                    <div class="px-4 pt-4">
                        <form method="GET" action="{{ route('facilities.index') }}" class="form-inline">
                            <div class="form-group mb-2 mr-2">
                                <input type="text" name="search" class="form-control" placeholder="Search facilities..." value="{{ request('search') }}">
                            </div>

                            <button type="submit" class="btn btn-primary mb-2 mr-2">Search</button>

                            @if(request()->has('search'))
                                <a href="{{ route('facilities.index') }}" class="btn btn-secondary mb-2">Reset</a>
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

                    <div class="table-responsive" style="padding: 20px">
                        <table class="table datatable1 align-items-center table-flush p-3">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">{{ __('#') }}</th>
                                    <th scope="col">{{ __('Facility') }}</th>
                                    
                                    <th scope="col">{{ __('Image') }}</th>
                                    <th scope="col">{{ __('Creation Date') }}</th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($facilities as $item)
                                    <tr>
                                <td>{{ $loop->iteration}}</td>

                                        <td>{{ $item->title }}</td>
                                       
                                <td><img src="{{ asset('upload')}}/{{$item->image }}" class="rounded-circle" height="50" width="50" style="object-fit: cover"> </td>
                                        <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
                                       <td class="text-right">
                                    <div class="dropdown">
                                        <a class="btn btn-sm btn-icon-only text-light" href="#" role="button"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-ellipsis-v"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">

                                            <form action="{{ route('facilities.destroy', $item) }}" method="post">
                                                @csrf
                                                @method('delete')


                                                <button type="button" class="dropdown-item"
                                                    onclick="confirm('{{ __("Are you sure you want to delete this user?") }}') ? this.parentElement.submit() : ''">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>

                                            <a class="dropdown-item rtl_edit" href="{{ route('facilities.edit',$item) }}">{{ __('Edit') }}</a>
                                        </div>
                                    </div>
                                </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <!-- Pagination Links -->
                        <div class="mt-3">
                            {{ $facilities->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection