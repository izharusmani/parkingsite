@extends('website.layout.app', ['activePage' => 'support'])

@section('content')
<div class="container mx-auto px-4" style="padding:0 130px">
<div class="pt-10 pb-20 w-full bg-gradient-to-r from-gradient-bg1 to-gradient-bg2 flex-1">
    <div class="xxxxl:px-[300px] s:px-[10px] xxl:px-[100px] xxxl:px-[150px]">
        <h5 class="font-poppins font-semibold text-[#404F65] text-2xl mb-10">{{ __('My Support Tickets') }}</h5>

        <div class="mb-6 text-right">
            <a href="{{ route('support.tickets.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                <i class="fas fa-plus-circle mr-2"></i> {{ __('Create Ticket') }}
            </a>
        </div>

        @if ($tickets->isEmpty())
            <div class="container mx-auto px-4 pt-20 pb-20">
                <div class="bg-white shadow rounded p-6 text-center">
                    <i class="fas fa-info-circle text-4xl text-blue-500 mb-4"></i>
                    <h4 class="text-xl font-semibold text-gray-800 mb-2">Ticket Not Available</h4>
                    <p class="text-sm text-gray-600 mb-4">The ticket you are looking for does not exist or has been deleted.</p>
                </div>
            </div>
        @else
            @foreach($tickets as $ticket)
                <div class="mb-4 p-4 bg-white shadow rounded">
                    <h6 class="font-semibold text-lg">{{ $ticket->subject }}</h6>
                    <p class="text-sm text-gray-600">{{ Str::limit($ticket->description, 100) }}</p>
                    <div class="text-sm mt-2 text-gray-500">
                        <span>{{ __('Category') }}: {{ $ticket->category->name }}</span> |
                        <span>{{ __('Priority') }}: {{ $ticket->priority->name }}</span> |
                        <span>{{ __('Status') }}: {{ $ticket->status->name }}</span>
                    </div>
                    <div class="text-right mt-3">
                        <a href="{{ route('support.tickets.show', $ticket->id) }}" class="text-blue-600 hover:underline">{{ __('View Details') }}</a>
                    </div>
                </div>
            @endforeach
            <div class="mt-6">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
</div>
</div>
@endsection
