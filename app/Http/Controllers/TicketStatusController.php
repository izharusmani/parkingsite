<?php

namespace App\Http\Controllers;

use App\Models\TicketStatus;
use Illuminate\Http\Request;

class TicketStatusController extends Controller
{
    // List all statuses
    public function index()
    {
        $statuses = TicketStatus::all();
        return view('ticket_statuses.index', compact('statuses'));
    }

    // Show form to create a status
    public function create()
    {
        return view('ticket_statuses.create');
    }

    // Store a new status
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:ticket_statuses,name'
        ]);

        TicketStatus::create([
            'name' => $request->name
        ]);

        return redirect()->route('ticket-statuses.index')->with('success', 'Status added successfully.');
    }

    // Show form to edit a status
    public function edit($id)
    {
        $status = TicketStatus::findOrFail($id);
        return view('ticket_statuses.edit', compact('status'));
    }

    // Update a status
    public function update(Request $request, $id)
    {
        $status = TicketStatus::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:ticket_statuses,name,' . $status->id
        ]);

        $status->update(['name' => $request->name]);

        return redirect()->route('ticket-statuses.index')->with('success', 'Status updated successfully.');
    }

    // Delete a status
    public function destroy($id)
    {
        TicketStatus::findOrFail($id)->delete();
        return redirect()->route('ticket-statuses.index')->with('success', 'Status deleted successfully.');
    }
}
