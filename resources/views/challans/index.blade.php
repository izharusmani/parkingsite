@extends('layouts.app', ['title' => __('Challans')], ['activePage' => 'challans'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "Challan List",
  'description' => '',
  'icon' => 'fas fa-file-invoice-dollar',
  'breadcrumb' => [['text' => 'Challans']]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="card-header border-0">
          <div class="row align-items-center">
            <div class="col-12 text-right">
              <a href="{{ route('challans.create') }}" class="btn btn-sm btn-primary">{{ __('Add Challan') }}</a>
            </div>
          </div>
        </div>

        <div class="col-12">
          <form method="GET" action="{{ route('challans.index') }}" class="mb-4">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-2">

                <input type="text" name="challan_number" class="form-control" placeholder="Challan Number" value="{{ request('challan_number') }}" style="width: 160px;">

                <select name="status" class="form-control" style="width: 150px;">
                    <option value="">All Statuses</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>

                <input type="text" name="vehicle_number" class="form-control" placeholder="Vehicle Number" value="{{ request('vehicle_number') }}" style="width: 170px;">

                <select name="offense_type_id" class="form-control" style="width: 190px;">
                    <option value="">All Offense Types</option>
                    @foreach($offenseTypes as $type)
                        <option value="{{ $type->id }}" {{ request('offense_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>

                <select name="parking_space_id" class="form-control" style="width: 190px;">
                    <option value="">All Parking Spaces</option>
                    @foreach($parkingSpaces as $space)
                        <option value="{{ $space->id }}" {{ request('parking_space_id') == $space->id ? 'selected' : '' }}>
                            {{ $space->title }}
                        </option>
                    @endforeach
                </select>

                <input type="date" name="offense_date" class="form-control" value="{{ request('offense_date') }}" style="width: 180px;">

                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('challans.index') }}" class="btn btn-secondary">Reset</a>

            </div>
        </form>
        </div>

        <div class="card-body table-responsive">
          <table class="table datatable1 align-items-center table-flush">
            <thead class="thead-light">
              <tr>
                <th>#</th>
                <th>Challan Number</th>
                <th>Offense Type</th>
                <th>Vehicle Number</th>
                <th>Towing Charges</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>  <!-- Added Action Column for Pay Button -->
              </tr>
            </thead>
            <tbody>
              @foreach ($challans as $challan)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $challan->challan_number }}</td>
                <td>{{ $challan->offenseLog->offenseType->name ?? '-' }}</td>
                <td>{{ $challan->offenseLog->vehicle_number ?? '-' }}</td>
                <td>{{ number_format($challan->offenseLog->towing_charge, 2) ?? '0.00' }}</td>
                <td>
                  <span class="badge badge-{{ $challan->status === 'paid' ? 'success' : 'warning' }}">
                    {{ ucfirst($challan->status) }}
                  </span>
                </td>
                <td>{{ $challan->created_at->format('d M Y') }}</td>
                <td>
                  <!-- Add a Pay button -->
                  @if($challan->status === 'pending')
                    <a href="{{ route('pavtis.create', $challan->id) }}" class="btn btn-sm btn-success">
                      <i class="fas fa-money-bill-wave"></i> Pay
                    </a>
                  @else
                    <span class="badge badge-success">Paid</span>
                  @endif
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
