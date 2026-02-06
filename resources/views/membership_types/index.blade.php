@extends('layouts.app', ['title' => __('Membership Types')], ['activePage' => 'membership-types'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Membership Types',
    'description' => '',
    'icon' => 'fas fa-id-card-alt',
    'breadcrumb' => [
        ['text' => 'Membership Types']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12 text-right">
                            <a href="{{ route('membership_types.create') }}" class="btn btn-sm btn-primary">Add Membership Type</a>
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
                                <th>Description</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($membershipTypes as $index => $type)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $type->name }}</td>
                                    <td>{{ $type->description }}</td>
                                    <td>
                                        <span class="badge badge-{{ $type->is_active ? 'success' : 'danger' }}">
                                            {{ $type->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td>{{ $type->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('membership_types.edit', $type->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('membership_types.destroy', $type->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($membershipTypes->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center">No membership types found.</td>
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
