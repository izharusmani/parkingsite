@extends('layouts.app', ['title' => __('Edit Membership Type')], ['activePage' => 'membership-types'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'warning',
    'title' => 'Edit Membership Type',
    'icon' => 'fas fa-edit',
    'breadcrumb' => [
        ['text' => 'Membership Types', 'url' => route('membership_types.index')],
        ['text' => 'Edit']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('membership_types.update', $membershipType->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required value="{{ old('name', $membershipType->name) }}">
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control">{{ old('description', $membershipType->description) }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_active" class="form-control">
                                <option value="1" {{ $membershipType->is_active ? 'selected' : '' }}>Active</option>
                                <option value="0" {{ !$membershipType->is_active ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('membership_types.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
