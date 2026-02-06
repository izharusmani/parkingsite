@extends('layouts.app', ['title' => __('Enforcement Summary Report ')],['activePage' => 'enforcement-summary-report'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"Enforcement Summary Report",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Summary'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <div class="row align-items-center">
                        <!-- <div class="text-right col-12">
                            <a href="" class="btn btn-sm btn-primary">{{ __('Add Enforcement Report') }}</a>
                        </div> -->
                    </div>
                </div>

                <form method="GET" class="row g-3 align-items-end mb-4 px-5">
                    <div class="col-md-5">
                        <label for="month" class="form-label">Select Month</label>
                        <input type="month" id="month" name="month" class="form-control"
                            value="{{ request('month') ?? now()->format('Y-m') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="parking_space_id" class="form-label">Select Parking Space</label>
                        <select name="parking_space_id" id="parking_space_id" class="form-select form-control">
                            <option value="">All</option>
                            @foreach ($parkingSpaces as $id => $name)
                                <option value="{{ $id }}" {{ $parkingSpaceId == $id ? 'selected' : '' }}>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <a href="{{ route('enforcement-summary-report.index') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>

                <div class="row justify-content-center">
                    <div class="card col-md-6 mb-5">
                        <div class="card-header header_month_infor">{{ \Carbon\Carbon::parse($selectedMonth . '-01')->format('F Y') }}</div>
                        <div class="card-body p-0">
                            <table class="table table-bordered text-center align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Vehicle Type</th>
                                        <th>Total Vehicles</th>
                                        <th>Total Amount (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
    @php
        $totalVehicles = 0;
        $totalAmount = 0;
    @endphp

    @foreach ($vehicleTypesList as $type)
        @php
            $rows = $grouped->get($type, collect());
            $vehicles = $rows->sum('total_vehicles');
            $amount = $rows->sum('total_amount');
            $totalVehicles += $vehicles;
            $totalAmount += $amount;
        @endphp
        <tr>
            <td>{{ $type }}</td>
            <td>{{ $vehicles }}</td>
            <td class="text-end">₹{{ number_format($amount, 2) }}</td>
        </tr>
    @endforeach

    <tr class="fw-bold border-top">
        <td>Total</td>
        <td>{{ $totalVehicles }}</td>
        <td class="text-end">₹{{ number_format($totalAmount, 2) }}</td>
    </tr>
</tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection