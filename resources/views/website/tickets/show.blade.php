@extends('website.layout.app', ['activePage' => 'support'])

@section('content')


<div class="container mx-auto px-4" style="padding:0 130px">
<div class="pt-10 pb-20 w-full bg-gradient-to-r from-gradient-bg1 to-gradient-bg2 flex-1">
    <div class="xxxxl:px-[300px] s:px-[10px] xxl:px-[100px] xxxl:px-[150px]">
        <h5 class="font-poppins font-semibold text-[#404F65] text-2xl mb-6">
            <i class="fas fa-ticket-alt mr-2"></i> {{ $ticket->subject }}
        </h5>

        <div class="flex justify-end mb-6 space-x-3 gap-2">
            <!-- Back to all tickets -->
            <a href="{{ route('support.tickets.index') }}" class="bg-gray-200 text-gray-800 hover:bg-gray-300 px-4 py-2 rounded text-sm font-medium" style="background: blue; color:white">
                <i class="fas fa-arrow-left mr-1"></i> {{ __('All Tickets') }}
            </a>

            @if ($ticket->status->name !== 'Closed')
                <!-- Close Ticket Button -->
                <form method="POST" action="{{ route('support.tickets.close', $ticket->id) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-gray-200 text-gray-800 hover:bg-gray-300 px-4 py-2 rounded text-sm font-medium" style="background: orange; color:white">
                        <i class="fas fa-times-circle mr-1"></i> {{ __('Close Ticket') }}
                    </button>
                </form>
            @else
                <!-- Reopen Ticket Button -->
                <form method="POST" action="{{ route('support.tickets.reopen', $ticket->id) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="bg-gray-200 text-gray-800 hover:bg-gray-300 px-4 py-2 rounded text-sm font-medium" style="background: green; color:white">
                        <i class="fas fa-undo mr-1"></i> {{ __('Reopen Ticket') }}
                    </button>
                </form>
            @endif

            <!-- Delete Ticket Button -->
            <form method="POST" action="{{ route('support.tickets.destroy', $ticket->id) }}" onsubmit="return confirm('Are you sure you want to delete this ticket?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white hover:bg-red-600 px-4 py-2 rounded text-sm font-medium" style="background: red">
                    <i class="fas fa-trash-alt mr-1"></i> {{ __('Delete Ticket') }}
                </button>
            </form>
        </div>


        <div class="bg-white shadow rounded p-4 mb-6">
            <p class="text-sm text-gray-700 mb-2"><strong>{{ __('Description:') }}</strong> {{ $ticket->description }}</p>
            <p class="text-sm text-gray-600">
                <strong>{{ __('Category:') }}</strong> {{ $ticket->category->name }} |
                <strong>{{ __('Priority:') }}</strong> {{ $ticket->priority->name }} |
                <strong>{{ __('Status:') }}</strong> {{ $ticket->status->name }}
            </p>
        </div>

        <h6 class="font-semibold text-lg text-[#404F65] mb-3">{{ __('Conversation') }}</h6>

        @foreach($ticket->replies as $reply)
            <div class="mb-3 p-4 bg-white border-l-4 {{ $reply->user_id === $ticket->user_id ? 'border-blue-500' : 'border-green-500' }} rounded shadow">
                <div class="text-sm text-gray-800 font-medium">
                    {{ optional($reply->user)->name ?? 'Unknown User' }}
                    <span class="text-gray-500 text-xs float-right">{{ $reply->created_at->format('d M Y H:i') }}</span>
                </div>
                <p class="mt-2 text-sm text-gray-700">{{ $reply->message }}</p>
                @if($reply->attachment)
                    <div class="mt-2">
                        <a href="{{ asset('storage/' . $reply->attachment) }}" target="_blank" class="text-blue-600 text-sm underline">
                            <i class="fas fa-paperclip mr-1"></i> {{ __('View Attachment') }}
                        </a>
                    </div>
                @endif
            </div>
        @endforeach

        @if ($ticket->status->name !== 'Closed')
            <form method="POST" action="{{ route('support.tickets.replies.store', $ticket->id) }}" enctype="multipart/form-data" class="mt-8 bg-white p-4 shadow rounded">
                @csrf
                <h6 class="text-lg font-semibold text-[#404F65] mb-3">{{ __('Reply to Ticket') }}</h6>

                <div class="mb-4">
                    <textarea name="message" rows="4" class="w-full border border-gray-300 rounded px-3 py-2" placeholder="{{ __('Your reply...') }}" required></textarea>
                </div>

                <div class="mb-4">
                    <input type="file" name="attachment" class="block w-full text-sm text-gray-500">
                </div>

                <div class="text-right">
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700" style="background: green; color: #fff">
                        <i class="fas fa-reply mr-1"></i> {{ __('Send Reply') }}
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>
</div>
@endsection
