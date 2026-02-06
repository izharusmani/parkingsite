<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;

class TicketReplyController extends Controller
{
    public function store(Request $request, Ticket $ticket)
    {
        $reply = new TicketReply();
        $reply->ticket_id = $ticket->id;
        $reply->user_id = auth()->id(); // Or pass user_id via request
        $reply->message = $request->input('message');
        $reply->save();

        return response()->json($reply, 201);
    }
}
