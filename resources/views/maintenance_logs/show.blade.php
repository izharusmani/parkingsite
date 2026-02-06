@extends('layouts.app', ['title' => __('View Maintenance Log')], ['activePage' => 'maintenance-logs'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Log Details',
    'icon' => 'fas fa-eye',
    'breadcrumb' => [
        ['text' => 'Maintenance Logs', 'url' => route('maintenance-logs.index')],
        ['text' => 'Details']
    ]
])

<div class="container-fluid mt--7">
    <div class="row justify-content-center">
        <div class="col-xl-8">
            <div class="card shadow">
                <div class="card-body">
                    <h4 class="mb-3">Maintenance Task: {{ $maintenanceLog->task->title ?? 'N/A' }}</h4>

                    <p><strong>User:</strong> {{ $maintenanceLog->user->name ?? 'N/A' }}</p>
                    <p><strong>Action:</strong> {{ $maintenanceLog->action }}</p>
                    <p><strong>Logged At:</strong> {{ \Carbon\Carbon::parse($maintenanceLog->logged_at)->format('d M Y, h:i A') }}</p>
                    <p><strong>Created At:</strong> {{ $maintenanceLog->created_at->format('d M Y, h:i A') }}</p>
                    <p><strong>Updated At:</strong> {{ $maintenanceLog->updated_at->format('d M Y, h:i A') }}</p>

                    <a href="{{ route('maintenance-logs.index') }}" class="btn btn-secondary mt-3">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
