@extends('layouts.app', ['title' => __('Add Offense Type')], ['activePage' => 'offense-types'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Add Offense Type',
    'icon' => 'fas fa-plus-circle',
    'breadcrumb' => [
        ['text' => 'Offense Types', 'url' => route('offense-types.index')],
        ['text' => 'Add']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('offense-types.store') }}">
                        @csrf
                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" required value="{{ old('name') }}">
                        </div>

                        <div class="form-group">
                            <label>Offense Charge <span class="text-danger">*</span></label>
                            <input type="number" name="offense_charge" class="form-control" required value="{{ old('offense_charge') }}">
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                        </div>

                        <div class="text-right">
                            <a href="{{ route('offense-types.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-success">Create</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
