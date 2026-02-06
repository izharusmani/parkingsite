@extends('layouts.app', ['title' => __('Pavtis')], ['activePage' => 'pavtis'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "Pavti List",
  'description' => '',
  'icon' => 'fas fa-receipt',
  'breadcrumb' => [['text' => 'Pavtis']]
])

<div class="container-fluid mt--7">
  <div class="row">
    <div class="col">
      <div class="card shadow">
        <div class="col-12 py-4">
          <form method="GET" action="{{ route('pavtis.index') }}" class="mb-3">
            <div class="d-flex flex-wrap align-items-end justify-content-between gap-2">

                <input type="text" name="receipt_number" class="form-control" placeholder="Receipt Number"
                      value="{{ request('receipt_number') }}" style="width: 280px;">

                <input type="text" name="challan_number" class="form-control" placeholder="Challan Number"
                      value="{{ request('challan_number') }}" style="width: 280px;">

                <input type="text" name="vehicle_number" class="form-control" placeholder="Vehicle Number"
                      value="{{ request('vehicle_number') }}" style="width: 280px;">

                <input type="date" name="payment_date" class="form-control"
                      value="{{ request('payment_date') }}" style="width: 280px;">

                <button type="submit" class="btn btn-primary">Filter</button>
                <a href="{{ route('pavtis.index') }}" class="btn btn-secondary">Reset</a>
            </div>
          </form>
        </div>

        <div class="card-body table-responsive">
          <table class="table datatable1 align-items-center table-flush">
            <thead class="thead-light">
              <tr>
                <th>#</th>
                <th>Receipt No.</th>
                <th>Challan No.</th>
                <th>Amount Paid</th>
                <th>Payment Date</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($pavtis as $pavti)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $pavti->receipt_number }}</td>
                <td>{{ $pavti->challan->challan_number ?? '-' }}</td>
                <td>{{ number_format($pavti->amount_paid, 2) }}</td>
                <td>{{ \Carbon\Carbon::parse($pavti->payment_date)->format('d M, Y') }}</td>
                <td><span class="badge badge-success">Paid</span></td>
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
