<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TicketStatus;
use Illuminate\Http\Request;

class TicketStatusController extends Controller
{
    public function index()
    {
        return response()->json(TicketStatus::all());
    }

    public function store(Request $request)
    {
        $status = TicketStatus::create($request->all());
        return response()->json($status, 201);
    }

    public function edit(TicketStatus $ticketStatus)
    {
        return response()->json($ticketStatus);
    }

    public function update(Request $request, TicketStatus $ticketStatus)
    {
        $ticketStatus->update($request->all());
        return response()->json($ticketStatus);
    }

    public function destroy($id)
    {
        $ticketStatus = TicketStatus::find($id);

        if (!$ticketStatus) {
            return response()->json([
                'message' => 'Ticket status not found.'
            ], 404);
        }

        $ticketStatus->delete();

        return response()->json([
            'message' => 'Ticket status deleted successfully.'
        ], 200);
    }
}
