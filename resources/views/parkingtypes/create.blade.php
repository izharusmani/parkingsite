@extends('layouts.app', ['title' => __('Add Parking Type')], ['activePage' => 'parking_types'])

@section('content')
    @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Add Parking Type", 'description'=>'',
          'icon'=>'fas fa-parking',
          'breadcrumb'=>array([
            'text'=>'Parking Types'
          ],['text'=>'Add New']))
    )

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('parkingtypes.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('parkingtypes.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Parking Type Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Description</label>
                                <textarea name="description" class="form-control"></textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
