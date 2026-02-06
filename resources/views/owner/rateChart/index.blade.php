@extends('owner.app', ['title' => __('Rate Card List')],['activePage' => 'rateChartList'])

@section('content')
@include('owner.layouts.headers.header',
array(
'class'=>'info',
'title'=>"Rate Card",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Rate Card'
])))

<div class="container-fluid mt--7">
  <div class="row">
      <div class="col">
          <div class="shadow card">
              <div class="border-0 card-header">
                  <div class="row align-items-center">
                      <div class="text-right col-12">
                          <a href="{{ route('rate-card.create') }}" class="btn btn-sm btn-primary">{{ __('Add Rate Card') }}</a>
                      </div>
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

              <div class="table-responsive">
                  <table class="table align-items-center table-flush">
                  <thead class="thead-light">
                    <tr>
                        <th scope="col">{{ __('#') }}</th>
                        <th scope="col">{{ __('Vehicle Type') }}</th>
                        <th scope="col">{{ __('From Time') }}</th>
                        <th scope="col">{{ __('To Time') }}</th>
                        <th scope="col">{{ __('Parking Space') }}</th>
                        <th scope="col">{{ __('Rate') }}</th>
                        <th scope="col">{{ __('Status') }}</th>
                        <th scope="col">{{ __('Creation Date') }}</th>
                        <th scope="col">{{ __('Action') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rateCharts as $rateChart)
                    <tr>
                        <td>{{ $rateChart->id }}</td>
                        <td>{{ $rateChart->vehicleType->title }}</td>
                        
                        <!-- Convert From Time to IST -->
                        <td>{{ $rateChart->from_time ? \Carbon\Carbon::parse($rateChart->from_time)->format('h:i A') : 'N/A' }}</td>

                        <!-- Convert To Time to IST -->
                        <td>{{ $rateChart->to_time ? \Carbon\Carbon::parse($rateChart->to_time)->format('h:i A') : 'N/A' }}</td>

                        <td>{{ $rateChart->parkingSpace->title ?? 'N/A' }}</td>
                        <td>{{ $rateChart->rate }}</td>
                        <td>
                            @if($rateChart->status == 1)
                                <span class="badge badge-success">Enable</span>
                            @else
                                <span class="badge badge-danger">Disable</span>
                            @endif
                        </td>
                        <td>{{ $rateChart->created_at->setTimezone('Asia/Kolkata')->format('d-m-Y h:i A') }}</td>
                        <td>
                            <a href="{{ route('rate-card.edit', $rateChart->id) }}" class="btn btn-primary">Edit</a>
                            <form action="{{ route('rate-card.destroy', $rateChart->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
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
