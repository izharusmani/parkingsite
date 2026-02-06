@extends('layouts.app', ['title' => __('Maintenance Logs')], ['activePage' => 'maintenance-logs'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'primary',
    'title' => 'Maintenance Logs',
    'icon' => 'fas fa-tools',
    'breadcrumb' => [
        ['text' => 'Maintenance Logs']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12 text-right">
                            <a href="{{ route('maintenance-logs.create') }}" class="btn btn-sm btn-primary">Add Maintenance Log</a>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>Task</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Status</th>
                                <th>Logged At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                                <tr>
                                    <td>{{ $log->task->title ?? '-' }}</td>
                                    <td>{{ $log->user->name ?? 'N/A' }}</td>
                                    <td>{{ $log->action }}</td>
                                    <td>
                                        @if($log->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($log->status == 'in_progress')
                                            <span class="badge badge-primary">In Progress</span>
                                        @elseif($log->status == 'completed')
                                            <span class="badge badge-success">Completed</span>
                                        @elseif($log->status == 'overdue')
                                            <span class="badge badge-danger">Overdue</span>
                                        @else
                                            <span class="badge badge-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->logged_at }}</td>
                                    <td>
                                        <a href="{{ route('maintenance-logs.show', $log) }}" class="btn btn-sm btn-info">View</a>
                                        <a href="{{ route('maintenance-logs.edit', $log) }}" class="btn btn-sm btn-warning">Edit</a>
                                        <form action="{{ route('maintenance-logs.destroy', $log) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
