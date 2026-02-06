@extends('layouts.app', ['title' => __('Edit POS Settings')], ['activePage' => 'pos-settings'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit POS Settings',
    'description' => '',
    'icon' => 'fas fa-cogs',
    'breadcrumb' => [['text' => 'Edit POS Settings']]
])

<div class="container-fluid mt--4">
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('pos-settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>API Key</label>
                    <input type="text" name="api_key" class="form-control" value="{{ old('api_key', $setting->api_key) }}">
                </div>

                <div class="form-group">
                    <label>API Secret</label>
                    <input type="text" name="api_secret" class="form-control" value="{{ old('api_secret', $setting->api_secret) }}">
                </div>

                <div class="form-group">
                    <label>Base URL</label>
                    <input type="url" name="base_url" class="form-control" value="{{ old('base_url', $setting->base_url) }}">
                </div>

                <div class="form-group">
                    <label>Mode</label>
                    <select name="mode" class="form-control">
                        <option value="sandbox" {{ $setting->mode == 'sandbox' ? 'selected' : '' }}>Sandbox</option>
                        <option value="live" {{ $setting->mode == 'live' ? 'selected' : '' }}>Live</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Enable POS Integration</label>
                    <select name="enable_pos" class="form-control">
                        <option value="1" {{ $setting->enable_pos ? 'selected' : '' }}>Enabled</option>
                        <option value="0" {{ !$setting->enable_pos ? 'selected' : '' }}>Disabled</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control">{{ old('notes', $setting->notes) }}</textarea>
                </div>

                <div class="text-right">
                    <a href="{{ route('pos-settings.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Save Settings</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
