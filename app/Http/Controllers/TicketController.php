<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketPriority;
use App\Models\TicketStatus;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use App\User;
use Auth;
use App\ParkingSpace;

class TicketController extends Controller
{
    // Show all tickets
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = Ticket::with(['category', 'priority', 'status', 'user', 'parkingSpace']);

        // Site Manager → tickets related to owned parking spaces
        if ($user->hasRole('Site Manager')) {
            $ownedParkingSpaceIds = ParkingSpace::where('owner_id', $user->id)->pluck('id');
            $query->whereIn('parking_space_id', $ownedParkingSpaceIds);
        }
        // Non Super Admin → Only assigned tickets
        elseif (!$user->hasRole('Super Admin')) {
            $query->where('assigned_to', $user->id);
        }

        // 🔍 Apply filters
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('id', 'like', '%' . $request->search . '%')
                ->orWhere('subject', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('parking_space_id')) {
            $query->where('parking_space_id', $request->parking_space_id);
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        if ($request->filled('status_id')) {
            $query->where('status_id', $request->status_id);
        }

        if ($request->filled('priority_id')) {
            $query->where('priority_id', $request->priority_id);
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(30);

        return view('tickets.index', [
            'tickets' => $tickets,
            'parkingSpaces' => ParkingSpace::all(),
            'users' => User::all(),
            'categories' => TicketCategory::all(),
            'statuses' => TicketStatus::all(),
            'priorities' => TicketPriority::all(),
        ]);
    }

    // Show create form
    public function create()
    {
        $categories = TicketCategory::all();
        $priorities = TicketPriority::all();
        $statuses = TicketStatus::all();
        $agents = User::role('agent')->get();

        if (auth()->user()->hasRole('Site Manager')) {
            $parkingSpaces = ParkingSpace::where('owner_id', auth()->id())->get();
        } else {
            $parkingSpaces = ParkingSpace::all();
        }

        return view('tickets.add', compact('categories', 'priorities', 'statuses', 'agents', 'parkingSpaces'));
    }

    // Store new ticket
    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority_id' => 'required|exists:ticket_priorities,id',
            'assigned_to' => 'nullable|exists:users,id',
            'parking_space_id' => 'required|exists:parking_space,id',
        ]);

        // Optional: Add access restriction check
        if (auth()->user()->hasRole('Site Manager')) {
            $isOwner = ParkingSpace::where('id', $request->parking_space_id)
                ->where('owner_id', auth()->id())
                ->exists();
            abort_unless($isOwner, 403, 'Unauthorized parking space access');
        }

        $ticket = Ticket::create([
            'user_id' => Auth::id(),
            'ticket_id' => Ticket::generateTicketId(),
            'parking_space_id' => $request->parking_space_id,
            'subject' => $request->subject,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'priority_id' => $request->priority_id,
            'status_id' => TicketStatus::where('name', 'Open')->first()->id ?? 1,
            'assigned_to' => $request->assigned_to,
        ]);

        return redirect()->route('tickets.show', $ticket->id)->with('success', 'Ticket created successfully.');
    }

    // Show a ticket
    public function show($id)
    {
        $ticket = Ticket::with(['category', 'priority', 'status', 'replies.user'])->findOrFail($id);
        return view('tickets.show', compact('ticket'));
    }

    // Show edit form
    public function edit($id)
    {
        $ticket = Ticket::with(['category', 'priority', 'status', 'parkingSpace'])->findOrFail($id);

        // Check if Site Manager has permission to edit this ticket
        if (auth()->user()->hasRole('Site Manager')) {
            abort_unless($ticket->parkingSpace && $ticket->parkingSpace->owner_id == auth()->id(), 403, 'Unauthorized access');
            $parkingSpaces = ParkingSpace::where('owner_id', auth()->id())->get();
        } else {
            $parkingSpaces = ParkingSpace::all();
        }

        $categories = TicketCategory::all();
        $priorities = TicketPriority::all();
        $statuses = TicketStatus::all();
        $agents = User::role('agent')->get();

        return view('tickets.edit', compact('ticket', 'categories', 'priorities', 'statuses', 'agents', 'parkingSpaces'));
    }

    // Update a ticket
    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        // Prevent Site Manager from updating unauthorized tickets
        if (auth()->user()->hasRole('Site Manager')) {
            abort_unless(
                ParkingSpace::where('id', $ticket->parking_space_id)
                    ->where('owner_id', auth()->id())
                    ->exists(),
                403,
                'Unauthorized ticket access'
            );
        }

        $request->validate([
            'subject' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'required|exists:ticket_categories,id',
            'priority_id' => 'required|exists:ticket_priorities,id',
            'status_id' => 'required|exists:ticket_statuses,id',
            'assigned_to' => 'nullable|exists:users,id',
            'parking_space_id' => 'required|exists:parking_space,id',
        ]);

        // Additional check: Site Manager can only assign their own parking space
        if (auth()->user()->hasRole('Site Manager')) {
            $isOwner = ParkingSpace::where('id', $request->parking_space_id)
                ->where('owner_id', auth()->id())
                ->exists();
            abort_unless($isOwner, 403, 'Unauthorized parking space assignment');
        }

        $ticket->update([
            'subject' => $request->subject,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'priority_id' => $request->priority_id,
            'status_id' => $request->status_id,
            'assigned_to' => $request->assigned_to,
            'parking_space_id' => $request->parking_space_id,
        ]);
        
        return redirect()->route('tickets.index')->with('success', 'Ticket updated successfully.');
    }

    // Delete a ticket
    public function destroy($id)
    {
        Ticket::findOrFail($id)->delete();
        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }
}
