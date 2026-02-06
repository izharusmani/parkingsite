@extends('layouts.app', ['title' => __('Create Maintenance Task')], ['activePage' => 'maintenance-tasks'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'primary',
    'title' => 'Create Task',
    'icon' => 'fas fa-plus-circle',
    'breadcrumb' => [
        ['text' => 'Maintenance Tasks', 'url' => route('maintenance-tasks.index')],
        ['text' => 'Create']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('maintenance-tasks.store') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label for="parking_space_id">Parking Space</label>
                            <select name="parking_space_id" id="parking_space_id" class="form-control" required>
                                <option value="">Select Parking Space</option>
                                @foreach($parkingSpaces as $space)
                                    <option value="{{ $space->id }}">{{ $space->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="equipment_id">Equipment</label>
                            <select name="equipment_id" class="form-control" required>
                                <option value="">Select Equipment</option>
                                @foreach($equipments as $equipment)
                                    <option value="{{ $equipment->id }}">{{ $equipment->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="title">Task Title</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Task Description</label>
                            <textarea name="description" rows="4" class="form-control"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="scheduled_at">Scheduled At</label>
                            <input type="datetime-local" name="scheduled_at" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="assigned_to">Assign To</label>
                            <select name="assigned_to" class="form-control">
                                <option value="">Select User</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                          <label for="status">Status</label>
                          <select name="status" id="status" class="form-control" required>
                              <option value="pending" selected>Pending</option>
                              <option value="in_progress">In Progress</option>
                              <option value="completed">Completed</option>
                              <option value="overdue">Overdue</option>
                          </select>
                      </div>

                        <button type="submit" class="btn btn-primary">Create Task</button>
                        <a href="{{ route('maintenance-tasks.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
