{{-- resources/views/offense_logs/index.blade.php --}}
@extends('layouts.app', ['title' => __('Offense Logs')], ['activePage' => 'offense-logs'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "Offense Logs",
  'description' => '',
  'icon' => 'fas fa-exclamation-triangle',
  'breadcrumb' => [['text' => 'Offense Logs']]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="card-header border-0">
          <div class="row align-items-center">
            <div class="col-md-6 text-left">
              <a href="{{ route('abandoned.index') }}" class="btn btn-sm btn-warning">
                {{ __('View Abandoned Logs') }}
              </a>
            </div>
            <div class="col-md-6 text-right">
              <a href="{{ route('offense-logs.create') }}" class="btn btn-sm btn-primary">
                {{ __('Add Offense Log') }}
              </a>
            </div>
          </div>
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

        <div class="col-12">
          <form method="GET" action="{{ route('offense-logs.index') }}" class="row mb-4">
            <div class="col-md-2">
                <input type="text" name="search" class="form-control" placeholder="Search vehicle/offense number"
                      value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <select name="offense_type_id" class="form-control">
                    <option value="">All Offense Types</option>
                    @foreach($offenseTypes as $type)
                        <option value="{{ $type->id }}" {{ request('offense_type_id') == $type->id ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="parking_space_id" class="form-control">
                    <option value="">All Parking Spaces</option>
                    @foreach($parkingSpaces as $space)
                        <option value="{{ $space->id }}" {{ request('parking_space_id') == $space->id ? 'selected' : '' }}>
                            {{ $space->title }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
            </div>
            <div class="col-md-2">
                <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
            </div>
            <div class="col-md-1 d-grid">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
            <div class="col-md-1 d-grid">
                <a href="{{ route('offense-logs.index') }}" class="btn btn-secondary">Reset</a>
            </div>
          </form>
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
                <td>{{ $log->offenseType->name ?? '' }}</td>
                <td>{{ $log->parkingSpace->title ?? '' }}</td>
                <td>{{ $log->towing_charge }}</td>
                <td class="text-left">
                  <a href="{{ route('offense-logs.edit', $log->id) }}" class="btn btn-sm btn-primary">Edit</a>
                  <form action="{{ route('offense-logs.destroy', $log->id) }}" method="POST" class="d-inline">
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
