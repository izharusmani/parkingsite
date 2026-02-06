@extends('layouts.app', ['title' => __('Edit Challan')], ['activePage' => 'challans'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => "Edit Challan",
    'description' => '',
    'icon' => 'fas fa-file-invoice',
    'breadcrumb' => [['text' => 'Challans', 'url' => route('challans.index')], ['text' => 'Edit']]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-8 order-xl-1 mx-auto">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('challans.update', $challan->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="challan_number">{{ __('Challan Number') }}</label>
                            <input type="text" class="form-control" name="challan_number" value="{{ $challan->challan_number }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="status">{{ __('Status') }}</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="pending" {{ $challan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="paid" {{ $challan->status == 'paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-success">{{ __('Update Challan') }}</button>
                        <a href="{{ route('challans.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
