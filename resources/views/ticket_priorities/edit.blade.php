@extends('layouts.app', ['title' => __('Edit Priority')], ['activePage' => 'ticket-priorities'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit Ticket Priority',
    'icon' => 'fas fa-edit',
    'breadcrumb' => [
        ['text' => 'Ticket Priorities', 'url' => route('ticket-priorities.index')],
        ['text' => 'Edit Priority']
    ]
])

<div class="container-fluid mt--7">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('ticket-priorities.update', $priority->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">Priority Name</label>
                            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $priority->name) }}">
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('ticket-priorities.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
