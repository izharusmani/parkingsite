@extends('layouts.app', ['title' => __('Edit Offense Type')], ['activePage' => 'offense-types'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit Offense Type',
    'icon' => 'fas fa-edit',
    'breadcrumb' => [
        ['text' => 'Offense Types', 'url' => route('offense-types.index')],
        ['text' => 'Edit']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('offense-types.update', $offenseType->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ $offenseType->name }}" required>
                        </div>

                        <div class="form-group">
                            <label>Offense Charge <span class="text-danger">*</span></label>
                            <input type="number" name="offense_charge" class="form-control" value="{{ $offenseType->offense_charge }}" required>
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control">{{ $offenseType->description }}</textarea>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('offense-types.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
