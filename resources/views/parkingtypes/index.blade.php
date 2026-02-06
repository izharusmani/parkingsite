@extends('layouts.app', ['title' => __('Parking Types')], ['activePage' => 'parking_types'])

@section('content')
    @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Parking Types", 'description'=>'',
          'icon'=>'fas fa-parking',
          'breadcrumb'=>array(['text'=>'Parking Types'])
    ))

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12">
                <div class="card shadow">
                    <div class="card-header border-0">
                        <div class="row align-items-center">
                            <div class="col">
                                <h3 class="mb-0">Parking Types</h3>
                            </div>
                            <div class="col text-right">
                                <a href="{{ route('parkingtypes.create') }}" class="btn btn-sm btn-primary">Add New</a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <form method="GET" action="{{ route('parkingtypes.index') }}" class="mb-3">
                            <div class="input-group">
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Search Parking Type...">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                    <a href="{{ route('parkingtypes.index') }}" class="btn btn-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-items-center table-flush">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Parking Type</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($parkingTypes as $key => $type)
                                    <tr>
                                        <td>{{ $parkingTypes->firstItem() + $key }}</td>
                                        <td>{{ $type->name }}</td>
                                        <td>{{ $type->description }}</td>
                                        <td>
                                            <a href="{{ route('parkingtypes.edit', $type->id) }}" class="btn btn-sm btn-info">Edit</a>
                                            
                                            <form action="{{ route('parkingtypes.destroy', $type->id) }}" method="POST" style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="card-footer py-4">
                            {{ $parkingTypes->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
