@extends('layouts.app', ['title' => __('Menus ')],['activePage' => 'menus'])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>"Menus",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Menus'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="shadow card">
                <div class="border-0 card-header">
                    <div class="row align-items-center">
                        <div class="text-right col-12">
                            <a href="{{ route('menus.create') }}" class="btn btn-sm btn-primary">{{ __('Add Menu') }}</a>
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
                                <th scope="col">{{ __('Menu Name') }}</th>
                                <th scope="col">{{ __('URL') }}</th>
                                <th scope="col">{{ __('Parent') }}</th>
                                <th scope="col">{{ __('Submenus') }}</th>
                                <th scope="col"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($menus as $index => $menu)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $menu->name }}</td>
                                    <td>{{ $menu->url }}</td>
                                    <td>{{ $menu->parent_id ? $menu->parent->name : 'Main Menu' }}</td>
                                    <td>
                                        @if($menu->submenus->count() > 0)
                                            <span class="badge badge-info">Has Submenus</span>
                                        @else
                                            <span class="badge badge-secondary">No Submenus</span>
                                        @endif
                                    </td>
                                    <td class="text-right">
                                        <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('menus.destroy', $menu->id) }}" method="POST" style="display:inline;">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                @foreach($menu->submenus as $submenu)
                                    <tr>
                                        <td>—</td>
                                        <td>→ {{ $submenu->name }}</td>
                                        <td>{{ $submenu->url }}</td>
                                        <td>{{ $menu->name }}</td>
                                        <td><span class="badge badge-secondary">Submenu</span></td>
                                        <td class="text-right">
                                            <a href="{{ route('menus.edit', $submenu->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                            <form action="{{ route('menus.destroy', $submenu->id) }}" method="POST" style="display:inline;">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?');">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection