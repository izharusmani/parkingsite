@extends('layouts.app', ['title' => 'Maintenance Analytics'], ['activePage' => 'analytics'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'primary',
    'title' => 'Maintenance Analytics',
    'icon' => 'fas fa-chart-line',
    'breadcrumb' => [['text' => 'Analytics']]
])

@php
    // Convert collections to arrays safely
    $monthlyTaskCounts = $monthlyTaskCounts instanceof \Illuminate\Support\Collection ? $monthlyTaskCounts->toArray() : $monthlyTaskCounts;
    $statusDistribution = $statusDistribution instanceof \Illuminate\Support\Collection ? $statusDistribution->toArray() : $statusDistribution;
@endphp

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="col-12 py-5 mt-5">
                    <div class="row">
                        <!-- Monthly Trend Chart -->
                        <div class="col-md-6">
                            <canvas id="monthlyChart"></canvas>
                        </div>

                        <!-- Status Pie Chart -->
                        <div class="col-md-6">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];

const monthlyCounts = @json(array_values($monthlyTaskCounts));
const monthlyLabelsRaw = @json(array_keys($monthlyTaskCounts));
const monthlyLabels = monthlyLabelsRaw.map(m => months[m - 1]);

const ctx1 = document.getElementById('monthlyChart').getContext('2d');
new Chart(ctx1, {
    type: 'bar',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Tasks Created',
            data: monthlyCounts,
            backgroundColor: '#007bff',
        }]
    }
});

const statusCounts = @json($statusDistribution);
const statusLabels = Object.keys(statusCounts);
const statusData = Object.values(statusCounts);

const ctx2 = document.getElementById('statusChart').getContext('2d');
new Chart(ctx2, {
    type: 'pie',
    data: {
        labels: statusLabels,
        datasets: [{
            data: statusData,
            backgroundColor: ['#ffc107', '#17a2b8', '#28a745', '#dc3545'],
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
    }
});
</script>
@endpush
