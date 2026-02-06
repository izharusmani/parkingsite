@extends('layouts.app', ['title' => __('Edit Maintenance Task')], ['activePage' => 'maintenance-tasks'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'warning',
    'title' => 'Edit Task',
    'icon' => 'fas fa-edit',
    'breadcrumb' => [
        ['text' => 'Maintenance Tasks', 'url' => route('maintenance-tasks.index')],
        ['text' => 'Edit']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('maintenance-tasks.update', $maintenanceTask->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="parking_space_id">Parking Space</label>
                            <select name="parking_space_id" id="parking_space_id" class="form-control" required>
                                <option value="">Select Parking Space</option>
                                @foreach($parkingSpaces as $space)
                                    <option value="{{ $space->id }}" {{ $maintenanceTask->parking_space_id == $space->id ? 'selected' : '' }}>
                                        {{ $space->title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="equipment_id">Equipment</label>
                            <select name="equipment_id" class="form-control" required>
                                @foreach($equipments as $equipment)
                                    <option value="{{ $equipment->id }}" {{ $maintenanceTask->equipment_id == $equipment->id ? 'selected' : '' }}>{{ $equipment->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="title">Task Title</label>
                            <input type="text" name="title" class="form-control" value="{{ $maintenanceTask->title }}" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Task Description</label>
                            <textarea name="description" rows="4" class="form-control">{{ $maintenanceTask->description }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="scheduled_at">Scheduled At</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control" value="{{ \Carbon\Carbon::parse($maintenanceTask->scheduled_at)->format('Y-m-d\TH:i') }}">
                        </div>

                        <div class="form-group">
                            <label for="assigned_to">Assign To</label>
                            <select name="assigned_to" class="form-control">
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ $maintenanceTask->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" class="form-control">
                                <option value="pending" {{ $maintenanceTask->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $maintenanceTask->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $maintenanceTask->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="overdue" {{ $maintenanceTask->status == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>

                        </div>

                        <div class="form-group">
                            <label for="completed_at">Completed At</label>
                            <input type="datetime-local" name="completed_at" class="form-control" value="{{ $maintenanceTask->completed_at ? \Carbon\Carbon::parse($maintenanceTask->completed_at)->format('Y-m-d\TH:i') : '' }}">
                        </div>

                        <div class="form-group">
                        @if($maintenanceTask->is_escalated)
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="reset_escalation" id="resetEscalation">
                                <label class="form-check-label" for="resetEscalation">
                                    Reset Escalation (Acknowledged by Admin / Site Manager)
                                </label>
                            </div>
                        @endif
                        </div>

                        <button type="submit" class="btn btn-warning">Update Task</button>
                        <a href="{{ route('maintenance-tasks.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
