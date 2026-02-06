@extends('website.layout.app', ['activePage' => 'editprofile'])

@section('content')
<div class="container">
    <div class="content_section row" style="padding: 60px 0;">
        <div class="bg-white shadow-md rounded-lg p-8 max-w-3xl mx-auto">
            <h2 class="text-2xl font-semibold text-[#404F65] mb-6 flex items-center gap-2">
                <img src="{{ asset('website/icon/upload.png') }}" class="importicon w-6" alt="Upload Icon">
                {{ __('Import Vehicles via CSV') }}
            </h2>

            <a href="{{ asset('website/sample_vehicles.csv') }}"  download class="sample_vehicle_link mb-6 text-sm text-blue-600 hover:underline">
            {{ __('Download Sample CSV File') }}
            </a>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if(session('csv_errors'))
                <div class="alert alert-danger mb-4 pl-0">
                    <strong>Some rows were not imported:</strong>
                    <ul class="list-disc pl-0">
                        @foreach(session('csv_errors') as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Upload Form --}}
            <form method="POST" action="{{ route('user-vehicles.import') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label for="csv_file" class="block text-sm font-medium text-gray-700 mb-2">
                        {{ __('Select CSV File') }}
                        <span class="text-gray-400 text-xs block">
                            Format: brand, model, color, vehicle_no, vehicle_type_id, default_vehicle
                        </span>
                    </label>
                    <input type="file" name="csv_file" accept=".csv" required
                        class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary focus:border-primary">
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-primary text-white px-6 py-2 rounded-md hover:bg-opacity-90 font-medium text-sm transition-all duration-200">
                        {{ __('Upload CSV') }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
