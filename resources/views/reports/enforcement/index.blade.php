@extends('layouts.app', ['title' => __('Enforcement Report ')],['activePage' => 'enforcement-report'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"Enforcement Report",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Enforcement Report'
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

                <div class="col-12">
                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif
                </div>

                {{-- FILTERS --}}
                <form method="GET" action="{{ route('enforcement-report.index') }}" class="row g-1 mb-4 px-4">
                    <div class="col-md-2 px-1">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}" class="form-control">
                    </div>
                    <div class="col-md-2 px-1">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}" class="form-control">
                    </div>
                    <div class="col-md-2 px-1">
                        <label for="offense_type" class="form-label">Offense Type</label>
                        <select name="offense_type" id="offense_type" class="form-select form-control">
                            <option value="">All</option>
                            @foreach ($offenseTypes as $type)
                                <option value="{{ $type }}" {{ request('offense_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2 px-1">
                        <label for="vehicle_type" class="form-label">Vehicle Type</label>
                        <select name="vehicle_type" id="vehicle_type" class="form-select form-control">
                            <option value="">All</option>
                            @foreach ($vehicleTypes as $type)
                                <option value="{{ $type }}" {{ request('vehicle_type') == $type ? 'selected' : '' }}>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div> 
                    <div class="col-md-2 px-1">
                        <label for="payment_type" class="form-label">Payment Type</label>
                        <select name="payment_type" id="payment_type" class="form-select form-control">
                            <option value="">All</option>
                            <option value="paid" {{ request('payment_type') == 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="pending" {{ request('payment_type') == 'pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>
                    <div class="col-md-2 px-1" style="margin-top:30px">
                        <button class="btn btn-primary">Filter</button>
                        <a href="{{ route('enforcement-report.index') }}" class="btn btn-secondary">Reset</a>
                    </div>
                    <div class="col-md-12 d-flex justify-content-end gap-2 mt-3">
                        <a href="{{ route('reports.enforcement-report.export', request()->query()) }}" class="btn btn-success">Export</a>
                    </div>
                </form>


                <div class="table-responsive">
                    <table class="table table-bordered table-hover table-striped align-middle text-center mx-3">
                        <thead class="table-dark">
                            <tr>
                                <th>Sr.</th>
                                <th>Challan No</th>
                                <th>Date</th>
                                <th>Offence Type</th>
                                <th>Vehicle Type</th>
                                <th>Payment Type</th>
                                <th>Vehicle No</th>
                                <th>Location</th>
                                <th>Payment Time</th>
                                <th>Violation Charge</th>
                                <th>GST Charge</th>
                                <th>Total Charge</th>
                                <th>Operator</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($enforcements as $index => $row)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $row->challan_no }}</td>
                                    <td>{{ $row->date }}</td>
                                    <td>{{ $row->offense_type }}</td>
                                    <td>{{ $row->vehicle_type ?? 'N/A' }}</td>
                                    <td>
                                        <span class="text-white badge bg-{{ $row->payment_type === 'paid' ? 'success' : 'warning' }}">
                                            {{ ucfirst($row->payment_type) }}
                                        </span>
                                    </td>
                                    <td>{{ $row->vehicle_no }}</td>
                                    <td>{{ $row->location }}</td>
                                    <td>{{ $row->payment_date ?? 'N/A' }}</td>
                                    <td>₹{{ number_format($row->violation_charge, 2) }}</td>
                                    <td>₹{{ number_format($row->gst_charge, 2) }}</td>
                                    <td><strong>₹{{ number_format($row->total_charge, 2) }}</strong></td>
                                    <td>{{ $row->operator }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14" class="text-center text-muted">No enforcement data available.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection