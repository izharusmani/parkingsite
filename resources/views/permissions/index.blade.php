@extends('layouts.app', ['title' => __('Permissions')], ['activePage' => 'permissions'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"Permissions",'description'=>'',
'icon'=>'fas fa-shield-alt',
'breadcrumb'=>array([
'text'=>'Permissions'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="card-header border-0">
                    <div class="row align-items-center justify-content-between">
                        <div class="col-md-8">
                            <form method="GET" action="{{ route('permissions.index') }}">
                                <div class="form-row">
                                    <div class="col-md-8 mb-2">
                                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Search permissions..." value="{{ request('search') }}">
                                    </div>
                                    <div class="col-md-4 mb-2 d-flex">
                                        <button type="submit" class="btn btn-sm btn-primary mr-2">Search</button>
                                        <a href="{{ route('permissions.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-4 text-right">
                            <a href="{{ route('permissions.create') }}" class="btn btn-sm btn-success">Add Permission</a>
                        </div>
                    </div>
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
                                <th scope="col">{{ __('Permission Name') }}</th>
                                <th scope="col">{{ __('Created At') }}</th>
                                <th scope="col">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($permissions as $index => $permission)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $permission->name }}</td>
                                    <td>{{ $permission->created_at ? $permission->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                    <td class="text-left">
                                        <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('permissions.destroy', $permission->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $permissions->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection