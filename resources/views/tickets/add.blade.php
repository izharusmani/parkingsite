@extends('layouts.app', ['title' => __('Create Ticket')], ['activePage' => 'tickets'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Create Ticket',
    'icon' => 'fas fa-ticket-alt',
    'breadcrumb' => [
        ['text' => 'Tickets', 'url' => route('tickets.index')],
        ['text' => 'Create Ticket']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('tickets.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="subject">Subject <span class="text-danger">*</span></label>
                            <input type="text" name="subject" id="subject" class="form-control" value="{{ old('subject') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="description">Description <span class="text-danger">*</span></label>
                            <textarea name="description" id="ticket_description" class="form-control" rows="5" required>{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="parking_space_id">Parking Space <span class="text-danger">*</span></label>
                            <select name="parking_space_id" class="form-control" required>
                                <option value="">Select Parking Space</option>
                                @foreach($parkingSpaces as $space)
                                    <option value="{{ $space->id }}">{{ $space->title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="category_id">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-control" required>
                                <option value="">Select Category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="priority_id">Priority <span class="text-danger">*</span></label>
                            <select name="priority_id" id="priority_id" class="form-control" required>
                                <option value="">Select Priority</option>
                                @foreach ($priorities as $priority)
                                    <option value="{{ $priority->id }}" {{ old('priority_id') == $priority->id ? 'selected' : '' }}>
                                        {{ $priority->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="assigned_to">Assign to Agent</label>
                            <select name="assigned_to" id="assigned_to" class="form-control">
                                <option value="">Select Agent</option>
                                @foreach ($agents as $agent)
                                    <option value="{{ $agent->id }}" {{ old('assigned_to') == $agent->id ? 'selected' : '' }}>
                                        {{ $agent->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="status_id">Status <span class="text-danger">*</span></label>
                            <select name="status_id" id="status_id" class="form-control" required>
                                <option value="">Select Status</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status->id }}" {{ old('status_id') == $status->id ? 'selected' : '' }}>
                                        {{ $status->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group text-right">
                            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Submit Ticket</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
