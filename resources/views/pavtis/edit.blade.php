@extends('layouts.app', ['title' => __('Edit Pavti')], ['activePage' => 'pavtis'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "Edit Pavti",
  'description' => '',
  'icon' => 'fas fa-receipt',
  'breadcrumb' => [
    ['text' => 'Pavtis', 'url' => route('pavtis.index')],
    ['text' => 'Edit']
  ]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="card-body">
          <form action="{{ route('pavtis.update', $pavti->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
              <label>Receipt Number</label>
              <input type="text" class="form-control" value="{{ $pavti->receipt_number }}" readonly>
            </div>

            <div class="form-group">
              <label>Challan Number</label>
              <input type="text" class="form-control" value="{{ $pavti->challan->challan_number ?? '-' }}" readonly>
            </div>

            <div class="form-group">
              <label>Amount Paid</label>
              <input type="number" name="amount_paid" class="form-control" step="0.01" value="{{ old('amount_paid', $pavti->amount_paid) }}" required>
            </div>

            <div class="form-group">
              <label>Payment Date</label>
              <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', $pavti->payment_date) }}" required>
            </div>

            <button type="submit" class="btn btn-success">Update Pavti</button>
            <a href="{{ route('pavtis.index') }}" class="btn btn-secondary">Back</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
