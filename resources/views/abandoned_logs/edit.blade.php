@extends('layouts.app', ['title' => __('Edit Abandoned Log')], ['activePage' => 'abandoned-logs'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'danger',
  'title' => "Edit Abandoned Log",
  'description' => '',
  'icon' => 'fas fa-edit',
  'breadcrumb' => [['text' => 'Abandoned Logs', 'url' => route('abandoned.index')], ['text' => 'Edit']]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="card-body">
          <form method="POST" action="{{ route('abandoned.update', $offenseLog->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
              <label>Vehicle Number</label>
              <input type="hidden" name="vehicle_number" value="{{ $offenseLog->vehicle_number }}">
              <input type="text" class="form-control" value="{{ $offenseLog->vehicle_number }}" readonly>
            </div>

            <div class="form-group">
              <label>Offense Date</label>
              <input type="hidden" name="offense_date" value="{{ $offenseLog->offense_date }}">
              <input type="text" class="form-control" 
                value="{{ \Carbon\Carbon::parse($offenseLog->offense_date)->format('d/m/Y') }}" 
                readonly>
            </div>

            <div class="form-group">
              <label>Offense Time</label>
              <input type="hidden" name="offense_time" value="{{ $offenseLog->offense_time }}">
              <input type="time" class="form-control" value="{{ $offenseLog->offense_time }}" readonly>
            </div>

            <div class="form-group">
              <label>Location</label>
              <input type="hidden" name="location" class="form-control" value="{{ old('location', $offenseLog->location) }}">
              <input type="text" name="location" class="form-control" value="{{ old('location', $offenseLog->location) }}" readonly>
            </div>

            <div class="form-group">
              <label>Offense Type</label>
              <input type="hidden" name="offense_type_id" value="{{ $offenseLog->offense_type_id }}">
              <select class="form-control" disabled>
                <option selected>{{ $offenseLog->offenseType->name ?? 'N/A' }}</option>
              </select>
            </div>

            <div class="form-group">
              <label>Parking Space</label>
              <input type="hidden" name="parking_space_id" value="{{ $offenseLog->parking_space_id }}">
              <select class="form-control" disabled>
                @foreach ($parkingSpaces as $space)
                  <option value="{{ $space->id }}" {{ $offenseLog->parking_space_id == $space->id ? 'selected' : '' }}>
                    {{ $space->title }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label>Charges</label>
              <input type="hidden" step="0.01" name="towing_charge" class="form-control" value="{{ old('towing_charge', $offenseLog->towing_charge) }}">
              <input type="number" step="0.01" name="towing_charge" class="form-control" value="{{ old('towing_charge', $offenseLog->towing_charge) }}" readonly>
            </div>

            <div class="form-group">
              <label>Status</label>
              <select name="status" class="form-control" required>
                <option value="1" {{ $offenseLog->status == 1 ? 'selected' : '' }}>Actionable</option>
                <option value="2" {{ $offenseLog->status == 2 ? 'selected' : '' }}>Abandoned</option>
              </select>
            </div>

            <div class="form-group">
              <label>Offense Reason</label>
              <textarea name="offense_reason" class="form-control" required>{{ old('offense_reason', $offenseLog->offense_reason) }}</textarea>
            </div>

            <div class="form-group">
              <label>OCR Image (optional)</label>
              <input type="file" name="ocr_image_path" class="form-control">
              @if($offenseLog->ocr_image_path)
                <small>Current: <a href="{{ asset('storage/' . $offenseLog->ocr_image_path) }}" target="_blank">View File</a></small>
              @endif
            </div>

            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('abandoned.index') }}" class="btn btn-secondary">Cancel</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
