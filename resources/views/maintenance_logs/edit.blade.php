@extends('layouts.app', ['title' => __('Edit Maintenance Log')], ['activePage' => 'maintenance-logs'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit Log',
    'icon' => 'fas fa-edit',
    'breadcrumb' => [
        ['text' => 'Maintenance Logs', 'url' => route('maintenance-logs.index')],
        ['text' => 'Edit']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('maintenance-logs.update', $maintenanceLog->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="task_id">Maintenance Task</label>
                            <select name="task_id" class="form-control" required>
                                <option value="">Select Task</option>
                                @foreach($tasks as $task)
                                    <option value="{{ $task->id }}" {{ $maintenanceLog->task_id == $task->id ? 'selected' : '' }}>
                                        {{ $task->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        @if(auth()->user()->hasRole('IT Engineer'))
                            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                            <div class="form-group">
                                <label>User</label>
                                <input type="text" class="form-control" value="{{ auth()->user()->name }}" readonly>
                            </div>
                        @else
                            <div class="form-group">
                                <label for="user_id">User</label>
                                <select name="user_id" class="form-control">
                                    <option value="">Select User</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ $maintenanceLog->user_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="action">Action</label>
                            <textarea name="action" class="form-control" rows="3" required>{{ $maintenanceLog->action }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="logged_at">Logged At</label>
                            <input type="datetime-local" name="logged_at" class="form-control" value="{{ \Carbon\Carbon::parse($maintenanceLog->logged_at)->format('Y-m-d\TH:i') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="">Select Status</option>
                                <option value="pending" {{ $maintenanceLog->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $maintenanceLog->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $maintenanceLog->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="overdue" {{ $maintenanceLog->status == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Log</button>
                        <a href="{{ route('maintenance-logs.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
