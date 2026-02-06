@extends('layouts.app', ['title' => __('Create Challan')], ['activePage' => 'challans'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => "Create Challan",
    'description' => '',
    'icon' => 'fas fa-file-invoice',
    'breadcrumb' => [['text' => 'Challans', 'url' => route('challans.index')], ['text' => 'Create']]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('challans.store') }}">
                        @csrf

                        <div class="form-group">
                            <label for="offense_log_id">{{ __('Select Offense Log') }}</label>
                            <select name="offense_log_id" id="offense_log_id" class="form-control" required>
                                <option value="">-- Select Offense Log --</option>
                                @foreach ($offenseLogs as $log)
                                    <option value="{{ $log->id }}">{{ $log->id }} - {{ $log->offense_number }}</option>
                                @endforeach
                            </select>
                            @error('offense_log_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">{{ __('Create Challan') }}</button>
                        <a href="{{ route('challans.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
