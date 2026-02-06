<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\ParkingSpace;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Auth;

class TicketSupportController extends Controller
{
    public function index()
    {
        $tickets = Ticket::where('user_id', Auth::id())->latest()->paginate(10);
        return view('website.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $categories = TicketCategory::all();
        $priorities = TicketPriority::all();
        $parkingSpaces = ParkingSpace::all(); // fetch parking spaces

        return view('website.tickets.create', compact('categories', 'priorities', 'parkingSpaces'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'description' => 'required',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority_id' => 'required|exists:ticket_priorities,id',
            'parking_space_id' => 'required|exists:parking_space,id',
        ]);

        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'ticket_id' => 'TCK-' . strtoupper(Str::random(6)) . '-' . time(),
            'subject' => $request->subject,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'priority_id' => $request->priority_id,
            'parking_space_id' => $request->parking_space_id,
            'status_id' => TicketStatus::where('name', 'Open')->first()->id ?? 1,
        ]);

        return redirect()->route('support.tickets.show', $ticket->id)->with('success', 'Ticket submitted successfully.');
    }

    public function show($id)
    {
        $ticket = Ticket::with(['category', 'priority', 'status', 'replies.user'])
            ->where('user_id', Auth::id())
            ->where('id', $id)
            ->first();

        return view('website.tickets.show', compact('ticket'));
    }

    public function close($id)
    {
        $ticket = Ticket::findOrFail($id);
        $closedStatus = TicketStatus::where('name', 'Closed')->first();

        if ($closedStatus) {
            $ticket->status_id = $closedStatus->id;
            $ticket->save();
        }

        return back()->with('success', 'Ticket closed successfully.');
    }

    public function reopen($id)
    {
        $ticket = Ticket::findOrFail($id);
        $openStatus = TicketStatus::where('name', 'Open')->first();

        if ($openStatus) {
            $ticket->status_id = $openStatus->id;
            $ticket->save();
        }

        return back()->with('success', 'Ticket reopened successfully.');
    }

    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);

        if (auth()->user()->hasRole('Super Admin') || auth()->id() === $ticket->user_id) {
            $ticket->replies()->delete();
            $ticket->delete();

            return redirect()->route('support.tickets.index')->with('success', 'Ticket deleted successfully.');
        }

        return redirect()->back()->with('error', 'You are not authorized to delete this ticket.');
    }
}
