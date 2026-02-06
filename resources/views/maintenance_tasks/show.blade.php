@extends('layouts.app', ['title' => __('Task Details')], ['activePage' => 'maintenance-tasks'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Task Details',
    'icon' => 'fas fa-eye',
    'breadcrumb' => [
        ['text' => 'Maintenance Tasks', 'url' => route('maintenance-tasks.index')],
        ['text' => 'View']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow">
                <div class="card-body">
                    <h4><strong>Title:</strong> {{ $maintenanceTask->title }}</h4>
                    <p><strong>Description:</strong> {{ $maintenanceTask->description ?? '-' }}</p>
                    <p><strong>Equipment:</strong> {{ $maintenanceTask->equipment->name ?? '-' }}</p>
                    <p><strong>Status:</strong>
                        @if($maintenanceTask->status == 'pending')
                            <span class="badge badge-warning">Pending</span>
                        @elseif($maintenanceTask->status == 'in_progress')
                            <span class="badge badge-info">In Progress</span>
                        @elseif($maintenanceTask->status == 'completed')
                            <span class="badge badge-success">Completed</span>
                        @endif
                    </p>
                    <p><strong>Scheduled At:</strong> {{ $maintenanceTask->scheduled_at ? $maintenanceTask->scheduled_at->format('d M Y, h:i A') : '-' }}</p>
                    <p><strong>Assigned To:</strong> {{ $maintenanceTask->assignedUser->name ?? '-' }}</p>
                    <p><strong>Updated At:</strong> {{ $maintenanceTask->completed_at ? $maintenanceTask->completed_at->format('d M Y, h:i A') : '-' }}</p>

                    <a href="{{ route('maintenance-tasks.index') }}" class="btn btn-secondary mt-3">Back to List</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
