@extends('layouts.app', ['title' => __('Membership')],['activePage' => 'buyer_history'])
@section('content')
@include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Membership History",'description'=>'',
          'icon'=>'fas fa-home',
          'breadcrumb'=>array([
            'text'=>'Membership History'
])))
    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col">
                <div class="card shadow">
                    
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

                    <div class="table-responsive" style="padding: 20px">
                        <table class="table datatable align-items-center table-flush p-3">
                            <thead class="thead-light">
                                <tr>
                                    <th scope="col">{{ __('#') }}</th>
                                    <th scope="col">{{ __('Owner name') }}</th>
                                    <th scope="col">{{ __('Membership Name') }}</th>
                                    <th scope="col">{{ __('Duration') }}</th>
                                    <th scope="col">{{ __('Start Date') }}</th>
                                    <th scope="col">{{ __('End Date') }}</th>
                                    <th scope="col">{{ __('Payment token') }}</th>
                                    <th scope="col">{{ __('Status') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($memberships as $membership)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $membership['owner']->name }}</td>
                                    <td>{{ $membership['membership']->membership_name }}</td>
                                    <td>{{ $membership->duration }}</td>
                                    <td>{{ $membership->start_at }}</td>
                                    <td>{{ $membership->end_at }}</td>
                                    <td>{{ $membership->payment_token }}</td>
                                    <td>
                                        <span class="badge badge-pill badge-{{$membership->status == 0 ? 'warning' : 'success'}}">
                                            {{$membership->status == 1 ? 'Active':'Expire'}}
                                        </span>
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
