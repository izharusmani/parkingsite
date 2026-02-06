@extends('layouts.app', ['title' => __('POS Terminals')], ['activePage' => 'pos-terminals'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => "POS Terminals",
    'description' => '',
    'icon' => 'fas fa-terminal',
    'breadcrumb' => [['text' => 'POS Terminals']]
])

<div class="container-fluid mt--4">
    <div class="card shadow">
        <div class="card-body">
            <div class="card-header border-0 d-flex justify-content-between align-items-center">
                <h3 class="mb-0">All Terminals</h3>
                <a href="{{ route('pos-terminals.create') }}" class="btn btn-primary mb-3">
                    <i class="fas fa-plus"></i> Add Terminal
                </a>
            </div>
            

            <div class="table-responsive">
                <table class="table align-items-center table-flush">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Terminal Name</th>
                            <th>Terminal ID</th>
                            <th>Merchant ID</th>
                            <th>Store ID</th>
                            <th>Location</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($terminals as $terminal)
                            <tr>
                                <td>{{ $terminal->id }}</td>
                                <td>{{ $terminal->name }}</td>
                                <td>{{ $terminal->terminal_id }}</td>
                                <td>{{ $terminal->merchant_id }}</td>
                                <td>{{ $terminal->store_id }}</td>
                                <td>{{ $terminal->location }}</td>
                                <td>
                                    <a href="{{ route('pos-terminals.edit', $terminal->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('pos-terminals.destroy', $terminal->id) }}" method="POST" class="d-inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this terminal?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $terminals->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
