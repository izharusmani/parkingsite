@extends('website.layout.app', ['activePage' => 'support'])

@section('content')
<div class="container mx-auto px-4" style="padding:0 130px">
<div class="pt-10 pb-20 w-full bg-gradient-to-r from-gradient-bg1 to-gradient-bg2 flex-1">
    <div class="xxxxl:px-[300px] s:px-[10px] xxl:px-[100px] xxxl:px-[150px]">
        <h5 class="font-poppins font-semibold text-[#404F65] text-2xl mb-10">{{ __('Create New Ticket') }}</h5>

        <form method="POST" action="{{ route('support.tickets.store') }}">
            @csrf

            <div class="mb-4">
                <label for="subject" class="block text-[#404F65] mb-1 font-medium">{{ __('Subject') }}</label>
                <input type="text" name="subject" class="w-full border border-gray-300 rounded px-3 py-2" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-[#404F65] mb-1 font-medium">{{ __('Description') }}</label>
                <textarea name="description" rows="5" class="w-full border border-gray-300 rounded px-3 py-2" required></textarea>
            </div> 

            <div class="mb-4">
                <label class="block text-[#404F65] mb-1 font-medium" for="parking_space_id">Parking Space</label>
                <select name="parking_space_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    <option value="">-- Select Parking Space --</option>
                    @foreach($parkingSpaces as $space)
                        <option value="{{ $space->id }}">{{ $space->title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-[#404F65] mb-1 font-medium">{{ __('Category') }}</label>
                <select name="category_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    <option value="">{{ __('Select Category') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-[#404F65] mb-1 font-medium">{{ __('Priority') }}</label>
                <select name="priority_id" class="w-full border border-gray-300 rounded px-3 py-2" required>
                    <option value="">{{ __('Select Priority') }}</option>
                    @foreach ($priorities as $priority)
                        <option value="{{ $priority->id }}">{{ $priority->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="text-right">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    <i class="fas fa-paper-plane mr-1"></i> {{ __('Submit Ticket') }}
                </button>
            </div>
        </form>
    </div>
</div>
</div>
@endsection
