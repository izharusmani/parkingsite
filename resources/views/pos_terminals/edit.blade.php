@extends('layouts.app', ['title' => __('Edit POS Terminal')], ['activePage' => 'pos-terminals'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => "Edit POS Terminal",
    'description' => '',
    'icon' => 'fas fa-terminal',
    'breadcrumb' => [['text' => 'Edit POS Terminal']]
])

<div class="container-fluid mt--4">
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('pos-terminals.update', $posTerminal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Terminal Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $posTerminal->name) }}">
                </div>

                <div class="form-group">
                    <label>Terminal ID <span class="text-danger">*</span></label>
                    <input type="text" name="terminal_id" class="form-control" required value="{{ old('terminal_id', $posTerminal->terminal_id) }}">
                </div>
                <div class="form-group">
                    <label>Merchant ID</label>
                    <input type="text" name="merchant_id" class="form-control" value="{{ old('merchant_id', $posTerminal->merchant_id) }}">
                </div>
                <div class="form-group">
                    <label>Store ID</label>
                    <input type="text" name="store_id" class="form-control" value="{{ old('store_id', $posTerminal->store_id) }}">
                </div>

                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="{{ old('location', $posTerminal->location) }}">
                </div>

                <div class="text-right">
                    <a href="{{ route('pos-terminals.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Terminal</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
