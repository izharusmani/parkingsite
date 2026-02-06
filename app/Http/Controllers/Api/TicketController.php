<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $tickets = Ticket::whereHas('parkingSpace', function ($query) use ($userId) {
            $query->where('owner_id', $userId);
        })->get();

        return response()->json($tickets);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:ticket_categories,id',
            'priority_id' => 'required|exists:ticket_priorities,id',
            'status_id' => 'required|exists:ticket_statuses,id',
            'parking_space_id' => 'required|exists:parking_space,id',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id(); // 🔥 Ensure authenticated user is attached

        // Auto-generate unique ticket ID
        $validated['ticket_id'] = 'TCK-' . strtoupper(Str::random(6)) . '-' . time();

        $ticket = Ticket::create($validated);

        return response()->json($ticket, 201);
    }

    public function show(Ticket $ticket)
    {
        return response()->json($ticket);
    }

    public function update(Request $request, Ticket $ticket)
    {
        $ticket->update($request->all());
        return response()->json($ticket);
    }

    public function destroy(Ticket $ticket)
    {
        $ticket->delete();
        return response()->json(null, 204);
    }
}
