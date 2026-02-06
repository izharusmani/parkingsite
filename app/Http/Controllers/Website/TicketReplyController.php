<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketReplyController extends Controller
{
    /**
     * Store a user reply from frontend.
     */
    public function store(Request $request, $ticketId)
    {
        $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:2048',
        ]);

        $ticket = Ticket::where('user_id', Auth::id())->findOrFail($ticketId);

        $reply = new TicketReply();
        $reply->ticket_id = $ticket->id;
        $reply->user_id = Auth::id();
        $reply->message = $request->message;

        if ($request->hasFile('attachment')) {
            $reply->attachment = $request->file('attachment')->store('ticket_attachments', 'public');
        }

        $reply->save();

        return redirect()->back()->with('success', 'Your reply has been submitted.');
    }
}
