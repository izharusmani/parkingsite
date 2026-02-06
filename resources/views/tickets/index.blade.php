@extends('layouts.app', ['title' => __('Support Tickets')], ['activePage' => 'tickets'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Support Tickets',
    'icon' => 'fas fa-ticket-alt',
    'breadcrumb' => [
        ['text' => 'Tickets']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <form method="GET" action="{{ route('tickets.index') }}">
                                <div class="card mb-4">
                                    <div class="card-body">
                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label for="search">Search (ID or Subject)</label>
                                                <input type="text" name="search" id="search" class="form-control" placeholder="Enter Ticket ID or Subject" value="{{ request('search') }}">
                                            </div>
                                            @if(auth()->user()->hasRole(['Super Admin', 'Agent']))
                                            <div class="form-group col-md-3">
                                                <label for="parking_space_id">Parking Space</label>
                                                <select name="parking_space_id" id="parking_space_id" class="form-control">
                                                    <option value="">All Parking Spaces</option>
                                                    @foreach ($parkingSpaces as $ps)
                                                        <option value="{{ $ps->id }}" {{ request('parking_space_id') == $ps->id ? 'selected' : '' }}>
                                                            {{ $ps->title }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @endif
                                            @if(!auth()->user()->hasRole('Agent'))
                                            <div class="form-group col-md-3">
                                                <label for="assigned_to">Assigned To</label>
                                                <select name="assigned_to" id="assigned_to" class="form-control">
                                                    <option value="">All Assigned Users</option>
                                                    @foreach ($users as $user)
                                                        <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>
                                                            {{ $user->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            @endif
                                            <div class="form-group col-md-3">
                                                <label for="status_id">Status</label>
                                                <select name="status_id" id="status_id" class="form-control">
                                                    <option value="">All Statuses</option>
                                                    @foreach ($statuses as $status)
                                                        <option value="{{ $status->id }}" {{ request('status_id') == $status->id ? 'selected' : '' }}>
                                                            {{ $status->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-group col-md-3">
                                                <label for="priority_id">Priority</label>
                                                <select name="priority_id" id="priority_id" class="form-control">
                                                    <option value="">All Priorities</option>
                                                    @foreach ($priorities as $priority)
                                                        <option value="{{ $priority->id }}" {{ request('priority_id') == $priority->id ? 'selected' : '' }}>
                                                            {{ $priority->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label for="category_id">Category</label>
                                                <select name="category_id" id="category_id" class="form-control">
                                                    <option value="">All Categories</option>
                                                    @foreach ($categories as $cat)
                                                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>
                                                            {{ $cat->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div class="form-group col-md-6">
                                                <label>Date Range</label>
                                                <div class="d-flex">
                                                    <input type="date" name="from" class="form-control mr-2" value="{{ request('from') }}">
                                                    <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group text-right">
                                            <button type="submit" class="btn btn-info">Apply Filters</button>
                                            <a href="{{ route('tickets.index') }}" class="btn btn-secondary ml-2">Reset</a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div class="col-md-12 text-right">
                            <a href="{{ route('tickets.create') }}" class="btn btn-sm btn-primary">Add Ticket</a>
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
                                <th>Ticket ID</th>
                                <th>Parking Space</th>
                                <th>Assigned To</th>
                                <th>Subject</th>
                                <th>Category</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($tickets as $ticket)
                                <tr>
                                    <td>{{ $ticket->id }}</td>
                                    <td>{{ $ticket->ticket_id }}</td>
                                    <td>{{ $ticket->parkingSpace->title ?? '-' }}</td>
                                    <td>{{ $ticket->assignedUser->name ?? '-' }}</td>
                                    <td>{{ $ticket->subject }}</td>
                                    <td>{{ $ticket->category->name ?? '-' }}</td>
                                    <td>{{ $ticket->priority->name ?? '-' }}</td>
                                    <td>{{ $ticket->status->name ?? '-' }}</td>
                                    <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-sm btn-info">View</a>
                                        <a href="{{ route('tickets.edit', $ticket->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="text-center">No tickets found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    {{ $tickets->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
