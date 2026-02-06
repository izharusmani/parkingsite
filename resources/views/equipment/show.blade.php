@extends('layouts.app', ['title' => __('View Equipment')], ['activePage' => 'equipment'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Equipment Details',
    'icon' => 'fas fa-info-circle',
    'breadcrumb' => [
        ['text' => 'Equipment', 'url' => route('equipment.index')],
        ['text' => 'Details']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-8 offset-xl-2">
            <div class="card shadow">
                <div class="card-body">
                    <h3 class="mb-4">Equipment Information</h3>

                    <div class="mb-3"><strong>Name:</strong> {{ $equipment->name }}</div>
                    <div class="mb-3"><strong>Model:</strong> {{ $equipment->model ?? '—' }}</div>
                    <div class="mb-3"><strong>Serial No:</strong> {{ $equipment->serial_no ?? '—' }}</div>
                    <div class="mb-3"><strong>Location:</strong> {{ $equipment->location ?? '—' }}</div>
                    <div class="mb-3"><strong>Status:</strong> {{ ucfirst($equipment->status) }}</div>
                    <div class="mb-3"><strong>Type:</strong> {{ $equipment->type ?? '—' }}</div>
                    <div class="mb-3"><strong>IoT Config:</strong> <pre>{{ $equipment->iot_config ?? '—' }}</pre></div>

                    <div class="text-right">
                        <a href="{{ route('equipment.edit', $equipment->id) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('equipment.index') }}" class="btn btn-secondary">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
