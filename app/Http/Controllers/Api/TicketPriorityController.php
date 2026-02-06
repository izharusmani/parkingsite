<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TicketPriority;
use Illuminate\Http\Request;

class TicketPriorityController extends Controller
{
    public function index()
    {
        return response()->json(TicketPriority::all());
    }

    public function store(Request $request)
    {
        $priority = TicketPriority::create($request->all());
        return response()->json($priority, 201);
    }

    public function edit(TicketPriority $ticketPriority)
    {
        return response()->json($ticketPriority);
    }

    public function update(Request $request, TicketPriority $ticketPriority)
    {
        $ticketPriority->update($request->all());
        return response()->json($ticketPriority);
    }

    public function destroy($id)
    {
        $ticketPriority = TicketPriority::find($id);

        if (!$ticketPriority) {
            return response()->json([
                'message' => 'Ticket priority not found.'
            ], 404);
        }

        $ticketPriority->delete();

        return response()->json([
            'message' => 'Ticket priority deleted successfully.'
        ], 200);
    }
}
