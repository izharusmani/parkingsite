@extends('layouts.app', ['title' => __('Maintenance Reports')], ['activePage' => 'reports'])

@section('content')
@include('layouts.headers.header',
array(
    'class'=>'info',
    'title'=>"Maintenance Task Reports",'description'=>'',
    'icon'=>'fas fa-tools',
    'breadcrumb'=>array([
        'text'=>'Maintenance Reports'
    ])
))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0">Maintenance Summary</h3>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="card border-primary shadow-sm">
                                <div class="card-body text-center">
                                    <h5>Total Tasks</h5>
                                    <h3>{{ $totalTasks }}</h3>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card border-danger shadow-sm">
                                <div class="card-body text-center">
                                    <h5>Escalated Tasks</h5>
                                    <h3>{{ $escalatedTasks }}</h3>
                                </div>
                            </div>
                        </div>

                        @foreach (['pending', 'in_progress', 'completed', 'overdue'] as $status)
                            <div class="col-md-3 mt-3 mt-md-0">
                                <div class="card border-secondary shadow-sm">
                                    <div class="card-body text-center">
                                        <h5>{{ ucfirst(str_replace('_', ' ', $status)) }}</h5>
                                        <h3>{{ $statusCounts[$status] ?? 0 }}</h3>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
