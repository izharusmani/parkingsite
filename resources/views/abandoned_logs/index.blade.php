@extends('layouts.app', ['title' => __('Abandoned Offense Logs')], ['activePage' => 'abandoned-logs'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'danger',
  'title' => "Abandoned Offense Logs",
  'description' => '',
  'icon' => 'fas fa-car-crash',
  'breadcrumb' => [['text' => 'Abandoned Logs']]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="card-header border-0">
          <h3 class="mb-0">All Abandoned Offense Logs</h3>
        </div>

        <div class="col-12">
          @if (session('success'))
          <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          @endif
          @if (session('error'))
          <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          @endif
        </div>

        <div class="table-responsive">
          <table class="table align-items-center table-flush">
            <thead class="thead-light">
              <tr>
                <th>#</th>
                <th>Offense Number</th>
                <th>Date</th>
                <th>Time</th>
                <th>Location</th>
                <th>Vehicle No.</th>
                <th>Offense Type</th>
                <th>Parking Space</th>
                <th>Towing Charge</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($logs as $index => $log)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $log->offense_number }}</td>
                <td>{{ \Carbon\Carbon::parse($log->offense_date)->format('d M, Y') }}</td>
                <td>{{ $log->offense_time }}</td>
                <td>{{ $log->location }}</td>
                <td>{{ $log->vehicle_number }}</td>
                <td>{{ $log->offenseType->name ?? '' }}</td>
                <td>{{ $log->parkingSpace->title ?? '' }}</td>
                <td>{{ $log->towing_charge }}</td>
                <td class="text-left">
                  <a href="{{ route('abandoned.edit', $log->id) }}" class="btn btn-sm btn-primary">Edit</a>
                  <form action="{{ route('abandoned.destroy', $log->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                  </form>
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
