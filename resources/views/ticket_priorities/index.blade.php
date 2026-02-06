@extends('layouts.app', ['title' => __('Ticket Priorities')], ['activePage' => 'ticket-priorities'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Ticket Priorities',
    'icon' => 'fas fa-flag',
    'breadcrumb' => [
        ['text' => 'Ticket Priorities']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0 d-flex justify-content-between align-items-center">
                    <h3 class="mb-0">All Priorities</h3>
                    <a href="{{ route('ticket-priorities.create') }}" class="btn btn-sm btn-primary">Add Priority</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <table class="table align-items-center">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($priorities as $priority)
                                <tr>
                                    <td>{{ $priority->id }}</td>
                                    <td>{{ $priority->name }}</td>
                                    <td>{{ $priority->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('ticket-priorities.edit', $priority->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('ticket-priorities.destroy', $priority->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center">No priorities found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
