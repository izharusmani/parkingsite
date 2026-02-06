@extends('layouts.app', ['title' => __('Add Role')], ['activePage' => 'roles'])

@section('content')
    @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Add Role", 'description'=>'',
          'icon'=>'fas fa-user-shield',
          'breadcrumb'=>array([
            'text'=>'Roles'
          ],['text'=>'Add New']))
    )

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('roles.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('roles.store') }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>Role Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>

                            <!--<div class="form-group">
                                <label>Permissions</label><br>
                                @foreach($permissions as $permission)
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"> {{ $permission->name }}<br>
                                @endforeach
                            </div>-->

                            <div class="form-group">
                                <label>Menu Access</label>
                                <div style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                                    @foreach($menus as $menu)
                                        <div class="mb-2">
                                            <label>
                                                <input type="checkbox" name="menus[]" value="{{ $menu->id }}"> {{ $menu->name }}
                                            </label>
                                            @if($menu->submenus->count())
                                                <div style="margin-left: 20px;">
                                                    @foreach($menu->submenus as $submenu)
                                                        <label>
                                                            <input type="checkbox" name="menus[]" value="{{ $submenu->id }}"> {{ $submenu->name }}
                                                        </label><br>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Save</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
