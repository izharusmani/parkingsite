@extends('layouts.app', ['title' => __('Edit Ticket')], ['activePage' => 'tickets'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit Ticket',
    'icon' => 'fas fa-edit',
    'breadcrumb' => [
        ['text' => 'Tickets', 'url' => route('tickets.index')],
        ['text' => 'Edit Ticket']
    ]
])

<div class="container-fluid mt--7">
    <div class="card shadow p-4">
        <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Subject <span class="text-danger">*</span></label>
                <input type="text" name="subject" class="form-control" value="{{ old('subject', $ticket->subject) }}" required>
            </div>

            <div class="form-group">
                <label>Description <span class="text-danger">*</span></label>
                <textarea name="description" class="form-control" rows="5" required>{{ old('description', $ticket->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="parking_space_id">Parking Space <span class="text-danger">*</span></label>
                <select name="parking_space_id" class="form-control" required>
                    <option value="">Select Parking Space</option>
                    @foreach($parkingSpaces as $space)
                        <option value="{{ $space->id }}" {{ $ticket->parking_space_id == $space->id ? 'selected' : '' }}>
                            {{ $space->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Category <span class="text-danger">*</span></label>
                <select name="category_id" class="form-control" required>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $ticket->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Priority <span class="text-danger">*</span></label>
                <select name="priority_id" class="form-control" required>
                    @foreach ($priorities as $priority)
                        <option value="{{ $priority->id }}" {{ $ticket->priority_id == $priority->id ? 'selected' : '' }}>{{ $priority->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="assigned_to">Assign to Agent <span class="text-danger">*</span></label>
                <select name="assigned_to" id="assigned_to" class="form-control">
                    <option value="">Select Agent</option>
                    @foreach ($agents as $agent)
                        <option value="{{ $agent->id }}" {{ (old('assigned_to', $ticket->assigned_to) == $agent->id) ? 'selected' : '' }}>
                            {{ $agent->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Status <span class="text-danger">*</span></label>
                <select name="status_id" class="form-control" required>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->id }}" {{ $ticket->status_id == $status->id ? 'selected' : '' }}>{{ $status->name }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Update Ticket</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
