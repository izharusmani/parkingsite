<?php 

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TicketReplyController extends Controller
{
    public function store(Request $request, $ticketId)
    {
        $request->validate([
            'message' => 'required|string',
            'attachment' => 'nullable|file|max:2048'
        ]);

        $ticket = Ticket::findOrFail($ticketId);

        $reply = new TicketReply();
        $reply->ticket_id = $ticket->id;
        //$reply->user_id = Auth::id();
        $reply->message = $request->message;

        if (Auth::check()) {
            $user = Auth::user();

            if ($user->hasRole('Super Admin')) {
                // Admin replying on behalf of agent (if assigned)
                $reply->user_id = $ticket->assigned_to; // assigned_to should be agent_id
            } elseif ($user->hasRole('Agent')) {
                // Agent replying
                $reply->user_id = Auth::id();

                // Auto-update ticket status to 'Answered'
                $ticket->status_id = TicketStatus::where('name', 'Answered')->value('id');
                $ticket->save();
            } else {
                // Default: frontend user
                $reply->user_id = Auth::id();
            }
        }


        if ($request->hasFile('attachment')) {
            $reply->attachment = $request->file('attachment')->store('ticket_attachments', 'public');
        }

        $reply->save();

        // Optionally update ticket status
        if (Auth::user()->hasRole('agent')) {
            $ticket->status_id = \App\Models\TicketStatus::where('name', 'Answered')->value('id');
            $ticket->save();
        }

        return back()->with('success', 'Reply added successfully.');
    }
}