@extends('layouts.app', ['title' => __('Parking Summary Report ')],['activePage' => 'parking-report'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"Parking Summary Report",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Parking Report'
])))

<div class="container-fluid1 mt-4 px-3">
    <form method="GET" class="mb-4 row g-2 align-items-end">
        <div class="col-md-4">
            <label>Parking Space</label>
            <select name="space_id" class="form-select form-control">
                <option value="">All</option>
                @foreach($spaces as $space)
                    <option value="{{ $space->id }}" {{ request('space_id') == $space->id ? 'selected' : '' }}>
                        {{ $space->title }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label>Start Date</label>
            <input type="date" name="start_date" class="form-control" value="{{ request('start_date', $startDate->format('Y-m-d')) }}">
        </div>
        <div class="col-md-3">
            <label>End Date</label>
            <input type="date" name="end_date" class="form-control" value="{{ request('end_date', $endDate->format('Y-m-d')) }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit">Filter</button>
        </div>
    </form>

    <div class="card_summary_parking">
    @foreach ($dailySummaries as $date => $report)
        <div class="card mb-1">
            <div class="card-header bg-primary text-white fw-bold">
                {{ \Carbon\Carbon::parse($date)->format('F Y') }} - {{ \Carbon\Carbon::parse($date)->format('d') }}
            </div>
            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead class="table-light">
                        <tr class="text-center fw-semibold">
                            <th>Vehicle Type</th>
                            <th>Total Vehicle</th>
                            <th>Total Tax</th>
                            <th>Total Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($report['summary'] as $row)
                            <tr>
                                <td>{{ $row['type'] }} IN</td>
                                <td class="text-center">{{ $row['in']['count'] }}</td>
                                <td class="text-end">{{ number_format($row['in']['tax'], 2) }}</td>
                                <td class="text-end">{{ number_format($row['in']['amount'], 2) }}</td>
                            </tr>
                            <tr>
                                <td>{{ $row['type'] }} OUT</td>
                                <td class="text-center">{{ $row['out']['count'] }}</td>
                                <td class="text-end">{{ number_format($row['out']['tax'], 2) }}</td>
                                <td class="text-end">{{ number_format($row['out']['amount'], 2) }}</td>
                            </tr>
                        @endforeach

                        <tr class="table-warning fw-bold text-center">
                            <td>Total Vehicle IN</td>
                            <td>{{ $report['totalIn'] }}</td>
                            <td class="text-end">{{ number_format(0, 2) }}</td>
                            <td class="text-end">{{ number_format(0, 2) }}</td>
                        </tr>
                        <tr class="table-info fw-bold text-center">
                            <td>Total Vehicle OUT</td>
                            <td>{{ $report['totalOut'] }}</td>
                            <td class="text-end">{{ number_format($report['totalTaxOut'], 2) }}</td>
                            <td class="text-end">{{ number_format($report['totalAmountOut'], 2) }}</td>
                        </tr>
                        <tr class="table-success fw-bold text-center">
                            <td>Total</td>
                            <td>{{ $report['totalIn'] + $report['totalOut'] }}</td>
                            <td class="text-end">{{ number_format($report['totalTaxOut'], 2) }}</td>
                            <td class="text-end">{{ number_format($report['totalAmountOut'], 2) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</div>
</div>
@endsection