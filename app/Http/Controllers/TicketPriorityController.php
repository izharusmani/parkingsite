<?php

namespace App\Http\Controllers;

use App\Models\TicketPriority;
use Illuminate\Http\Request;

class TicketPriorityController extends Controller
{
    // Display a listing of the resource
    public function index()
    {
        $priorities = TicketPriority::all();
        return view('ticket_priorities.index', compact('priorities'));
    }

    // Show the form for creating a new resource
    public function create()
    {
        return view('ticket_priorities.create');
    }

    // Store a newly created resource in storage
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:ticket_priorities,name',
        ]);

        TicketPriority::create([
            'name' => $request->name,
        ]);

        return redirect()->route('ticket-priorities.index')->with('success', 'Priority created successfully.');
    }

    // Show the form for editing the specified resource
    public function edit($id)
    {
        $priority = TicketPriority::findOrFail($id);
        return view('ticket_priorities.edit', compact('priority'));
    }

    // Update the specified resource in storage
    public function update(Request $request, $id)
    {
        $priority = TicketPriority::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:ticket_priorities,name,' . $priority->id,
        ]);

        $priority->update([
            'name' => $request->name,
        ]);

        return redirect()->route('ticket-priorities.index')->with('success', 'Priority updated successfully.');
    }

    // Remove the specified resource from storage
    public function destroy($id)
    {
        TicketPriority::findOrFail($id)->delete();
        return redirect()->route('ticket-priorities.index')->with('success', 'Priority deleted successfully.');
    }
}
