@extends('layouts.app', ['title' => __('Maintenance Tasks')], ['activePage' => 'maintenance-tasks'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'warning',
    'title' => 'Maintenance Tasks',
    'icon' => 'fas fa-tools',
    'breadcrumb' => [
        ['text' => 'Maintenance Tasks']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12">
                            <div class="px-4 pt-4">
                                <form method="GET" action="{{ route('maintenance-tasks.index') }}" class="form-row">
                                    @if(auth()->user()->hasRole(['Super Admin', 'IT Engineer']))
                                    <div class="form-group col-md-2">
                                        <label>Parking Space</label>
                                        <select name="parking_space_id" class="form-control">
                                            <option value="">All</option>
                                            @foreach ($parkingSpaces as $space)
                                                <option value="{{ $space->id }}" {{ request('parking_space_id') == $space->id ? 'selected' : '' }}>
                                                    {{ $space->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif
                                    <div class="form-group col-md-2">
                                        <label>Equipment</label>
                                        <select name="equipment_id" class="form-control">
                                            <option value="">All</option>
                                            @foreach ($equipments as $equipment)
                                                <option value="{{ $equipment->id }}" {{ request('equipment_id') == $equipment->id ? 'selected' : '' }}>
                                                    {{ $equipment->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label>Status</label>
                                        <select name="status" class="form-control">
                                            <option value="">All</option>
                                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                                        </select>
                                    </div>
                                    @if(!auth()->user()->hasRole('IT Engineer'))
                                    <div class="form-group col-md-2">
                                        <label>Assigned To</label>
                                        <select name="assigned_to" class="form-control">
                                            <option value="">All</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @endif
                                    <div class="form-group col-md-2">
                                        <label>From Date</label>
                                        <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label>To Date</label>
                                        <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label>Escalated</label><br>
                                        <div class="form-check">
                                            <input type="checkbox" name="escalated" value="1" class="form-check-input" id="escalatedCheck" {{ request('escalated') ? 'checked' : '' }}>
                                            <label class="form-check-label" for="escalatedCheck">Only Escalated</label>
                                        </div>
                                    </div>

                                    <div class="form-group col-md-4">
                                        <button type="submit" class="btn btn-sm btn-primary">Apply Filters</button>
                                        <a href="{{ route('maintenance-tasks.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="col-12 text-right">
                            @unless (auth()->user()->hasRole('IT Engineer'))
                                <a href="{{ route('maintenance-tasks.create') }}" class="btn btn-sm btn-primary">Add Task</a>
                            @endunless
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
                                <th>Parking Space</th>
                                <th>Equipment</th>
                                <th>Title</th>
                                <th>Status</th>
                                <th>Scheduled At</th>
                                <th>Assigned To</th>
                                <th>Updated At</th>
                                <th>Escalated</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tasks as $task)
                                <tr @if($task->is_escalated) class="table-danger" @endif>
                                    <td>{{ $task->id }}</td>
                                    <td>{{ $task->parkingSpace->title ?? '-' }}</td>
                                    <td>{{ $task->equipment->name ?? '-' }}</td>
                                    <td>{{ $task->title }}</td>
                                    <td>
                                        @if($task->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($task->status == 'in_progress')
                                            <span class="badge badge-info">In Progress</span>
                                        @elseif($task->status == 'completed')
                                            <span class="badge badge-success">Completed</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($task->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $task->scheduled_at ? $task->scheduled_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>{{ $task->assignedUser->name ?? '-' }}</td>
                                    <td>{{ $task->updated_at ? $task->updated_at->format('d/m/Y H:i') : '-' }}</td>
                                    <td>
                                        @if($task->is_escalated)
                                            <span class="badge bg-danger text-white">Escalated</span>
                                        @else
                                            <span class="badge bg-secondary">Not Escalated</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('maintenance-tasks.show', $task->id) }}" class="btn btn-sm btn-info">View</a>
                                        @if (auth()->user()->hasRole('IT Engineer'))
                                            <a href="{{ route('maintenance-tasks.status.form', $task->id) }}" class="btn btn-sm btn-warning">Update Status</a>
                                        @else
                                            <a href="{{ route('maintenance-tasks.edit', $task->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                            <form action="{{ route('maintenance-tasks.destroy', $task->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('Are you sure?')" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            @if($tasks->isEmpty())
                                <tr>
                                    <td colspan="8" class="text-center">No maintenance tasks found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    {{ $tasks->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
