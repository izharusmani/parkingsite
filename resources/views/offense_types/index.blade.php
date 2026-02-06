@extends('layouts.app', ['title' => __('Offense Types')], ['activePage' => 'offense-types'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Offense Types',
    'description' => '',
    'icon' => 'fas fa-clipboard-list',
    'breadcrumb' => [
        ['text' => 'Offense Types']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12 text-right">
                            <a href="{{ route('offense-types.create') }}" class="btn btn-sm btn-primary">Add Offense Type</a>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif
                </div>

                <div class="table-responsive p-4">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Offense Name</th>
                                <th>Offense Charge</th>
                                <th>Description</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($offenseTypes as $index => $type)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $type->name }}</td>
                                    <td>{{ $type->offense_charge }}</td>
                                    <td>{{ $type->description }}</td>
                                    <td>{{ $type->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('offense-types.edit', $type->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('offense-types.destroy', $type->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($offenseTypes->isEmpty())
                                <tr>
                                    <td colspan="5" class="text-center">No offense types found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
