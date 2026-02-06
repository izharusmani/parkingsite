@extends('layouts.app', ['title' => 'Edit Status'], ['activePage' => 'ticket-statuses'])

@section('content')
@include('layouts.headers.header', ['title' => 'Edit Ticket Status', 'icon' => 'fas fa-tasks', 'breadcrumb' => [['text' => 'Statuses', 'url' => route('ticket-statuses.index')], ['text' => 'Edit']]])

<div class="container-fluid mt--7">
    <div class="card shadow p-4">
        <form method="POST" action="{{ route('ticket-statuses.update', $status->id) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Status Name</label>
                <input type="text" name="name" class="form-control" value="{{ $status->name }}" required>
            </div>
            <button class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
@endsection
