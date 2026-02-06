@extends('layouts.app', ['title' => __('Add Equipment')], ['activePage' => 'equipment'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Add Equipment',
    'icon' => 'fas fa-tools',
    'breadcrumb' => [
        ['text' => 'Equipment', 'url' => route('equipment.index')],
        ['text' => 'Add Equipment']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <h3 class="mb-0">Create Equipment</h3>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> There were some problems with your input.
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('equipment.store') }}" method="POST">
                        @csrf

                        @include('equipment.partials.form')

                        <div class="text-right">
                            <button type="submit" class="btn btn-primary">Create Equipment</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
