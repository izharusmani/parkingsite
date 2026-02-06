@extends('layouts.app', ['title' => __('Edit Equipment')], ['activePage' => 'equipment'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit Equipment',
    'icon' => 'fas fa-tools',
    'breadcrumb' => [
        ['text' => 'Equipment', 'url' => route('equipment.index')],
        ['text' => 'Edit']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-8 offset-xl-2">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('equipment.update', $equipment->id) }}">
                        @csrf
                        @method('PUT')

                        @include('equipment.partials.form', ['equipment' => $equipment])

                        <div class="text-right">
                            <a href="{{ route('equipment.index') }}" class="btn btn-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Update Equipment</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
