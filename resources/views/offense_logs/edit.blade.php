{{-- resources/views/offense_logs/edit.blade.php --}}
@extends('layouts.app', ['title' => __('Edit Offense Log')], ['activePage' => 'offense-logs'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "Edit Offense Log",
  'description' => '',
  'icon' => 'fas fa-exclamation-triangle',
  'breadcrumb' => [['text' => 'Offense Logs', 'url' => route('offense-logs.index')], ['text' => 'Edit']]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="card-body">
          <form method="POST" action="{{ route('offense-logs.update', $offenseLog->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- <div class="form-group">
              <label for="offense_name">Offense Name</label>
              <input type="text" name="offense_name" class="form-control"  value="{{ $offenseLog->offense_name }}" required>
            </div> -->

            <div class="form-group">
              <label for="offense_time">Time</label>
              <input type="time" name="offense_time" class="form-control" value="{{ $offenseLog->offense_time }}" required>
            </div>

            <div class="form-group">
              <label for="offense_date">Date</label>
              <input type="text" name="offense_date" id="offense_date" class="form-control" value="{{ $offenseLog->offense_date }}" required>
            </div>

            <div class="form-group">
              <label for="location">Location</label>
              <input type="text" name="location" class="form-control" value="{{ $offenseLog->location }}">
            </div>

            <div class="form-group">
              <label for="ocr_image_path">OCR Image Path</label>
              <input type="file" name="ocr_image_path" class="form-control" value="{{ $offenseLog->ocr_image_path }}">
                @if($offenseLog->ocr_image_path)
                    <p>Current File: <a href="{{ asset('storage/' . $offenseLog->ocr_image_path) }}" target="_blank">View</a></p>
                @endif
            </div>

            <div class="form-group">
              <label for="vehicle_number">Vehicle Number</label>
              <input type="text" name="vehicle_number" class="form-control" required value="{{ $offenseLog->vehicle_number }}">
            </div>

            

            <div class="form-group">
              <label for="offense_type_id">Offense Type</label>
              <select id="offense_type_id" name="offense_type_id" class="form-control" required>
                <option value="">-- Choose Offense Type --</option>
                @foreach($offenseTypes as $type)
                <option value="{{ $type->id }}" {{ $offenseLog->offense_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label for="towing_charge">Towing Charge</label>
              <input type="number" step="0.01" name="towing_charge" class="form-control" value="{{ $offenseLog->towing_charge }}">
            </div>

            <div class="form-group">
              <label for="offense_reason">Offense Reason</label>
              <textarea name="offense_reason" class="form-control">{{ $offenseLog->offense_reason }}</textarea>
            </div>

            <div class="form-group">
              <label for="parking_space_id">Parking Space</label>
              <select name="parking_space_id" class="form-control" required>
                <option value="">-- Choose Parking Space --</option>
                @foreach($parkingSpaces as $space)
                <option value="{{ $space->id }}" {{ $offenseLog->parking_space_id == $space->id ? 'selected' : '' }}>{{ $space->title }}</option>
                @endforeach
              </select>
            </div>

            <button type="submit" class="btn btn-primary">Update</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
