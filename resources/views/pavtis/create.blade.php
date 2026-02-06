@extends('layouts.app', ['title' => __('Create Pavti')], ['activePage' => 'pavtis'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "Create Pavti",
  'description' => '',
  'icon' => 'fas fa-receipt',
  'breadcrumb' => [['text' => 'Pavtis', 'url' => route('pavtis.index')], ['text' => 'Create']]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="card-body">
          <form action="{{ route('pavtis.store') }}" method="POST">
            @csrf

            <input type="hidden" name="challan_id" value="{{ $challan->id }}">

            <div class="form-group">
              <label>Challan Number</label>
              <input type="text" class="form-control" value="{{ $challan->challan_number }}" readonly>
            </div>

            <!-- Towing Charge Display -->
            <div class="form-group">
              <label>Towing Charge</label>
              <input type="text" class="form-control" value="{{ $towingCharge ?? '0.00' }}" readonly>
            </div>

            <div class="form-group">
              <label>Amount Paid</label>
              <input type="number" name="amount_paid" class="form-control" step="0.01" required>
            </div>

            <div class="form-group">
              <label>Payment Date</label>
              <input type="date" name="payment_date" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary">Create Pavti</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
