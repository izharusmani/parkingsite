@extends('layouts.app', ['title' => __('POS Settings')], ['activePage' => 'pos-settings'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'POS Settings',
    'description' => '',
    'icon' => 'fas fa-cogs',
    'breadcrumb' => [['text' => 'POS Settings']]
])

<div class="container-fluid mt--4">
    <div class="card shadow">
        <div class="card-body">
        <div class="card-header border-0 d-flex justify-content-between align-items-center">
                <h3 class="mb-0">POS Settings</h3>
                <a href="{{ route('pos-settings.edit') }}" class="btn btn-primary mb-3">
                    <i class="fas fa-edit"></i> Edit Settings
                </a>
            </div>

            <table class="table table-bordered">
                <tr><th>API Key</th><td>{{ $setting?->api_key ?? 'N/A' }}</td></tr>
                <tr><th>API Secret</th><td>{{ $setting->api_secret ?? 'N/A' }}</td></tr>
                <tr><th>Base URL</th><td>{{ $setting->base_url ?? 'N/A' }}</td></tr>
                <tr><th>Mode</th><td>{{ ucfirst($setting->mode ?? 'N/A') }}</td></tr>
                <tr><th>Enable POS</th><td>{{ optional($setting)->enable_pos ? 'Yes' : 'No' }}</td></tr>
                <tr><th>Notes</th><td>{{ $setting->notes ?? 'N/A' }}</td></tr>
            </table>
        </div>
    </div>
</div>
@endsection
