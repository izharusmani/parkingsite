@extends('layouts.app', ['title' => __('ANPR Report ')],['activePage' => 'anpr-report'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"ANPR Report",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'ANPR Report'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <div class="row align-items-center">
                        <!-- <div class="text-right col-12">
                            <a href="" class="btn btn-sm btn-primary">{{ __('Add ANPR Report') }}</a>
                        </div> -->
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
                                <th scope="col">{{ __('Plate Number') }}</th>
                                <th scope="col">{{ __('System Capture') }}</th>
                                <th scope="col">{{ __('Manual Entry') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col">{{ __('Date & Time') }}</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>ABC-123</td>
                                <td>ABC-123</td>
                                <td>ABC-123</td>
                                <td><span class="badge badge-success">Match</span></td>
                                <td>12/03/2025 10:30</td>
                                <td class="text-right">
                                    <a href="#" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>XYZ-789</td>
                                <td>XYZ-789</td>
                                <td>XY-789</td>
                                <td><span class="badge badge-danger">Mismatch</span></td>
                                <td>12/03/2025 11:00</td>
                                <td class="text-right">
                                    <a href="#" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>LMN-456</td>
                                <td>LMN-456</td>
                                <td>LMN-456</td>
                                <td><span class="badge badge-success">Match</span></td>
                                <td>12/03/2025 11:30</td>
                                <td class="text-right">
                                    <a href="#" class="btn btn-sm btn-info">View</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection