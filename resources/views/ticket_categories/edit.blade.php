@extends('layouts.app', ['title' => __('Edit Ticket Category')], ['activePage' => 'ticket-categories'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit Category',
    'icon' => 'fas fa-edit',
    'breadcrumb' => [
        ['text' => 'Ticket Categories', 'url' => route('ticket-categories.index')],
        ['text' => 'Edit Category']
    ]
])

<div class="container-fluid mt--7">
    <div class="card shadow p-4">
        <form method="POST" action="{{ route('ticket-categories.update', $category->id) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Category Name</label>
                <input type="text" name="name" class="form-control" required value="{{ old('name', $category->name) }}">
                @error('name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Update Category</button>
            <a href="{{ route('ticket-categories.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
@endsection
