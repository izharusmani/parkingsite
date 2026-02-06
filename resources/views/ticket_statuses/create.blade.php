@extends('layouts.app', ['title' => 'Add Status'], ['activePage' => 'ticket-statuses'])

@section('content')
@include('layouts.headers.header', ['title' => 'Add Ticket Status', 'icon' => 'fas fa-tasks', 'breadcrumb' => [['text' => 'Statuses', 'url' => route('ticket-statuses.index')], ['text' => 'Add']]])

<div class="container-fluid mt--7">
    <div class="card shadow p-4">
        <form method="POST" action="{{ route('ticket-statuses.store') }}">
            @csrf
            <div class="form-group">
                <label>Status Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <button class="btn btn-success">Save</button>
        </form>
    </div>
</div>
@endsection
