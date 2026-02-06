{{-- resources/views/offense_logs/create.blade.php --}}
@extends('layouts.app', ['title' => __('Add Offense Log')], ['activePage' => 'offense-logs'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "Add Offense Log",
  'description' => '',
  'icon' => 'fas fa-exclamation-triangle',
  'breadcrumb' => [['text' => 'Offense Logs', 'url' => route('offense-logs.index')], ['text' => 'Add']]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="card-body">
          <form method="POST" action="{{ route('offense-logs.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
              <label for="offense_time">Time</label>
              <input type="time" name="offense_time" class="form-control" required>
            </div>

            <div class="form-group">
              <label for="offense_date">Date</label>
              <input type="text" name="offense_date" id="offense_date" class="form-control" required>
            </div>

            <div class="form-group">
              <label for="location">Location</label>
              <input type="text" name="location" class="form-control">
            </div>

            <div class="form-group">
              <label for="ocr_image_path">OCR Image Path</label>
              <input type="file" name="ocr_image_path" class="form-control">
            </div>

            <div class="form-group">
              <label for="vehicle_number">Vehicle Number</label>
              <input type="text" name="vehicle_number" class="form-control" required>
            </div>

            <div class="form-group">
              <label for="offense_type_id">Offense Type</label>
              <select id="offense_type_id" name="offense_type_id" class="form-control" required>
                <option value="">-- Choose Offense Type --</option>  
                @foreach($offenseTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
                @endforeach
              </select>
            </div>

            <div class="form-group">
              <label for="towing_charge">Offense Charge</label>
              <input type="number" step="0.01" id="towing_charge" name="towing_charge" class="form-control">
            </div>

            <div class="form-group">
              <label for="offense_reason">Offense Reason</label>
              <textarea name="offense_reason" class="form-control"></textarea>
            </div>

            <div class="form-group">
              <label for="parking_space_id">Parking Space</label>
              <select name="parking_space_id" class="form-control" required>
                <option value="">-- Choose Parking Space --</option>
                @foreach($parkingSpaces as $space)
                <option value="{{ $space->id }}">{{ $space->title }}</option>
                @endforeach
              </select>
            </div>

            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('js')
<script>
  $(document).ready(function () {
    $('#offense_type_id').change(function () {
      let offenseTypeId = $(this).val();

      if (offenseTypeId) {
        $.ajax({
          url: '/offense-types/' + offenseTypeId + '/charge',
          type: 'GET',
          success: function (data) {
            $('#towing_charge').val(data.charge);
          },
          error: function () {
            $('#towing_charge').val('');
            alert('Unable to fetch offense charge.');
          }
        });
      } else {
        $('#towing_charge').val('');
      }
    });
  });
</script>
@endpush