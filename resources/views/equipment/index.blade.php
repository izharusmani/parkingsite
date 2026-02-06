@extends('layouts.app', ['title' => __('Equipment')], ['activePage' => 'equipment'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Equipment Management',
    'icon' => 'fas fa-tools',
    'breadcrumb' => [
        ['text' => 'Equipment']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12 text-right">
                            <a href="{{ route('equipment.create') }}" class="btn btn-sm btn-primary">Add Equipment</a>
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
                                <th>Name</th>
                                <th>Model</th>
                                <th>Serial No</th>
                                <th>Location</th>
                                <th>Status</th>
                                <th>Type</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($equipment as $item)
                                <tr>
                                    <td>{{ $item->id }}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->model }}</td>
                                    <td>{{ $item->serial_no }}</td>
                                    <td>{{ $item->location }}</td>
                                    <td>{{ ucfirst($item->status) }}</td>
                                    <td>{{ $item->type }}</td>
                                    <td>
                                        <a href="{{ route('equipment.show', $item->id) }}" class="btn btn-sm btn-info">View</a>
                                        <a href="{{ route('equipment.edit', $item->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('equipment.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($equipment->isEmpty())
                                <tr>
                                    <td colspan="8" class="text-center">No equipment found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    {{ $equipment->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
