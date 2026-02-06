@extends('layouts.app', ['title' => __('Add Membership Type')], ['activePage' => 'membership-types'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Add Membership Type',
    'icon' => 'fas fa-id-card-alt',
    'breadcrumb' => [
        ['text' => 'Membership Types', 'url' => route('membership_types.index')],
        ['text' => 'Add']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('membership_types.store') }}">
                        @csrf

                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ old('is_active') == 1 ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ old('is_active') == 0 ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('membership_types.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
