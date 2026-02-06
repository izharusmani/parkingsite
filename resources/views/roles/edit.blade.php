@extends('layouts.app', ['title' => __('Edit Role')], ['activePage' => 'roles'])

@section('content')
    @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>'Edit Role', 'description'=>'',
          'icon'=>'fas fa-user-shield',
          'breadcrumb'=>array([
            'text'=>'Roles'
          ],['text'=>'Edit']))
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
                        <form action="{{ route('roles.update', $role->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="form-group">
                                <label>Role Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $role->name }}" required>
                            </div>

                            <!--<div class="form-group">
                                <label>Permissions</label><br>
                                @foreach($permissions as $permission)
                                    <input type="checkbox" name="permissions[]" value="{{ $permission->name }}" 
                                        {{ $role->hasPermissionTo($permission->name) ? 'checked' : '' }}> 
                                    {{ $permission->name }}<br>
                                @endforeach
                            </div>-->

                            <div class="form-group">
                                <label>Menu Access</label>
                                <div style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
                                    @foreach($menus as $menu)
                                        <div class="mb-2">
                                            <label>
                                                <input type="checkbox" name="menus[]" value="{{ $menu->id }}" 
                                                    {{ in_array($menu->id, $roleMenus) ? 'checked' : '' }}> 
                                                {{ $menu->name }}
                                            </label>
                                            @if($menu->submenus->count())
                                                <div style="margin-left: 20px;">
                                                    @foreach($menu->submenus as $submenu)
                                                        <label>
                                                            <input type="checkbox" name="menus[]" value="{{ $submenu->id }}"
                                                                {{ in_array($submenu->id, $roleMenus) ? 'checked' : '' }}>
                                                            {{ $submenu->name }}
                                                        </label><br>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection