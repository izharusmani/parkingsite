@extends('layouts.app', ['title' => __('Edit Menu')], ['activePage' => 'menus'])

@section('content')
    @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Edit Menu", 'description'=>'',
          'icon'=>'fas fa-home',
          'breadcrumb'=>array([
            'text'=>'Menus'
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
                                <a href="{{ route('menus.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('menus.update', $menu->id) }}" method="POST" autocomplete="off">
                            @csrf
                            @method('PUT')

                            <div class="form-group mt-2">
                                <label class="form-control-label" for="name">{{ __('Menu Name') }}</label>
                                <input type="text" name="name" class="form-control" value="{{ $menu->name }}" required>
                            </div>

                            <div class="form-group">
                                <label class="form-control-label" for="route">{{ __('URL') }}</label>
                                <input type="text" name="route" class="form-control" value="{{ $menu->route }}">
                            </div>

                            <div class="form-group">
                                <label class="form-control-label" for="icon">{{ __('Icon (FontAwesome)') }}</label>
                                <input type="text" name="icon" class="form-control" value="{{ $menu->icon }}">
                            </div>

                            <div class="form-group">
                                <label class="form-control-label" for="order">{{ __('Order') }}</label>
                                <input type="number" name="order" class="form-control" value="{{ $menu->order }}">
                            </div>

                            <div class="form-group">
                                <label class="form-control-label" for="parent_id">{{ __('Parent Menu') }}</label>
                                <select name="parent_id" class="form-control">
                                    <option value="">Main Menu</option>
                                    @foreach($menus as $m)
                                        <option value="{{ $m->id }}" {{ $menu->parent_id == $m->id ? 'selected' : '' }}>
                                            {{ $m->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- Multi-Select Dropdown for Roles -->
                            <!-- <div class="form-group">
                                <label class="form-control-label" for="roles">{{ __('Assign Roles') }}</label>
                                <select name="roles[]" class="form-control" multiple>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->name }}" 
                                            {{ in_array($role->name, $selectedRoles) ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Hold Ctrl (Windows) / Command (Mac) to select multiple roles</small>
                            </div> -->

                            <!-- Checkbox Group for Roles -->
                            <!--<div class="form-group">
                                <label class="form-control-label">{{ __('Assign Roles') }}</label>

                                <div class="row">
                                    @foreach($roles as $role)
                                        <div class="col-md-4">
                                            <div class="form-check">
                                                <input 
                                                    class="form-check-input" 
                                                    type="checkbox" 
                                                    name="roles[]" 
                                                    value="{{ $role->name }}" 
                                                    id="role_{{ $role->id }}"
                                                    {{ in_array($role->name, old('roles', $selectedRoles ?? [])) ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label" for="role_{{ $role->id }}">
                                                    {{ $role->name }}
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <small class="text-muted">Select one or more roles</small>
                            </div>-->

                            <div class="text-center">
                                <button type="submit" class="btn btn-warning mt-4">{{ __('Update') }}</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
