@extends('layouts.app', ['title' => __('Ticket Details')], ['activePage' => 'tickets'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Ticket Details',
    'icon' => 'fas fa-ticket-alt',
    'breadcrumb' => [
        ['text' => 'Tickets', 'url' => route('tickets.index')],
        ['text' => 'Ticket Details']
    ]
])

<div class="container-fluid mt--7">
    <div class="card shadow p-4">
        <h4 class="mb-3">Ticket #{{ $ticket->ticket_id }}</h4>

        <p><strong>Subject:</strong> {{ $ticket->subject }}</p>
        <p><strong>Description:</strong> {{ $ticket->description }}</p>
        <p><strong>Category:</strong> {{ $ticket->category->name }}</p>
        <p><strong>Priority:</strong> {{ $ticket->priority->name }}</p>
        <p><strong>Status:</strong> {{ $ticket->status->name }}</p>
        <p><strong>Assigned To:</strong> {{ $ticket->assignedUser->name }}</p>
        <p><strong>Created by:</strong> {{ optional($ticket->user)->name ?? 'Unknown User' }}</p>
        <p><strong>Created at:</strong> {{ $ticket->created_at->format('d M Y H:i') }}</p>

        @if($ticket->assigned_to)
            @if ($ticket->replies->count())
                <hr>
                <h5>Replies:</h5>
                <ul class="list-group">
                    @foreach ($ticket->replies as $reply)
                        <li class="list-group-item">
                            <strong>{{ optional($reply->user)->name ?? 'Unknown' }}</strong> 
                            ({{ $reply->created_at->diffForHumans() }})
                            <p>{{ $reply->message }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif

            <hr>
            <form action="{{ route('tickets.replies.store', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label for="message">Your Reply <span class="text-danger">*</span></label>
                    <textarea name="message" id="message" rows="4" class="form-control" required></textarea>
                </div>

                <div class="form-group">
                    <label>Attachment (optional)</label>
                    <input type="file" name="attachment" class="form-control">
                </div>

                <div class="form-group text-right">
                    <button type="submit" class="btn btn-success">Send Reply</button>
                </div>
            </form>
        @else
            <div class="alert alert-warning mt-4">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                This ticket has not been assigned to an agent yet. Replies are disabled until assignment.
            </div>
        @endif

        <a href="{{ route('tickets.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</div>
@endsection
