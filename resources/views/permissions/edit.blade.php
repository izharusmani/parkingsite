@extends('layouts.app', ['title' => __('Edit Permission')], ['activePage' => 'permissions'])

@section('content')
    @include('layouts.headers.header',
        array(
            'class'=>'info',
            'title'=>"Edit Permission", 'description'=>'',
            'icon'=>'fas fa-user-shield',
            'breadcrumb'=>array([
                'text'=>'Permissions'
            ],['text'=>'Edit'])
        )
    )

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('permissions.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('permissions.update', $permission->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Permission Name</label>
                                <input type="text" name="name" value="{{ $permission->name }}" class="form-control" required>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-warning">{{ __('Update') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
