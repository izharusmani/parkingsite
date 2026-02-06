@extends('layouts.app', ['title' => __('Expense Report ')],['activePage' => 'expense-report'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"Expense Report",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Expense Report'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <div class="row align-items-center">
                        <!-- <div class="text-right col-12">
                            <a href="" class="btn btn-sm btn-primary">{{ __('Add Expense Report') }}</a>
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
                                <th scope="col">{{ __('Expense Type') }}</th>
                                <th scope="col">{{ __('Amount') }}</th>
                                <th scope="col">{{ __('Description') }}</th>
                                <th scope="col">{{ __('Date') }}</th>
                                <th scope="col">{{ __('Status') }}</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>Maintenance</td>
                                <td>₹500.00</td>
                                <td>Routine parking lot maintenance</td>
                                <td>12/03/2025</td>
                                <td><span class="badge badge-success">Approved</span></td>
                                <td class="text-right">
                                    <a href="#" class="btn btn-sm btn-info">View</a>
                                    <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="#" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Equipment Purchase</td>
                                <td>₹1,200.00</td>
                                <td>New parking sensors</td>
                                <td>14/03/2025</td>
                                <td><span class="badge badge-warning">Pending</span></td>
                                <td class="text-right">
                                    <a href="#" class="btn btn-sm btn-info">View</a>
                                    <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="#" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td>Staff Salary</td>
                                <td>₹3,000.00</td>
                                <td>Monthly salaries for parking staff</td>
                                <td>15/03/2025</td>
                                <td><span class="badge badge-success">Approved</span></td>
                                <td class="text-right">
                                    <a href="#" class="btn btn-sm btn-info">View</a>
                                    <a href="#" class="btn btn-sm btn-warning">Edit</a>
                                    <a href="#" class="btn btn-sm btn-danger">Delete</a>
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