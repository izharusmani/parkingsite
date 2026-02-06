@extends('layouts.app', ['title' => 'Ticket Statuses'], ['activePage' => 'ticket-statuses'])

@section('content')
@include('layouts.headers.header', ['title' => 'Ticket Statuses', 'icon' => 'fas fa-tasks', 'breadcrumb' => [['text' => 'Ticket Statuses']]])

<div class="container-fluid mt--7">
    <div class="card shadow">
        <div class="card-header border-0 d-flex justify-content-between align-items-center">
            <h3 class="mb-0">All Ticket Statuses</h3>
            <a href="{{ route('ticket-statuses.create') }}" class="btn btn-sm btn-primary">Add Status</a>
        </div>

        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Status Name</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($statuses as $status)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $status->name }}</td>
                            <td>
                                <a href="{{ route('ticket-statuses.edit', $status->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('ticket-statuses.destroy', $status->id) }}" method="POST" class="d-inline-block">
                                    @csrf @method('DELETE')
                                    <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3">No statuses found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
