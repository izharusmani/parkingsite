<?php

namespace App\Http\Controllers;

use App\Models\PosTerminal;
use Illuminate\Http\Request;

class PosTerminalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $terminals = PosTerminal::latest()->paginate(15);
        return view('pos_terminals.index', compact('terminals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pos_terminals.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'            => 'required|string',
            'terminal_id'     => 'required|string|max:255|unique:pos_terminals',
            'merchant_id'     => 'nullable|string|max:255',
            'location'        => 'nullable|string|max:255',
            'store_id'        => 'nullable|string|max:255',
            'model'           => 'nullable|string|max:255',
            'status'          => 'nullable|string|max:50',
            'last_used_at'    => 'nullable|date',
            'notes'           => 'nullable|string',
        ]);

        PosTerminal::create($validated);

        return redirect()->route('pos-terminals.index')
            ->with('success', 'POS Terminal created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PosTerminal $posTerminal)
    {
        return view('pos_terminals.show', compact('posTerminal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PosTerminal $posTerminal)
    {
        return view('pos_terminals.edit', compact('posTerminal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PosTerminal $posTerminal)
    {
        $validated = $request->validate([
            'name'            => 'required|string',
            'terminal_id'     => 'required|string|max:255|unique:pos_terminals,terminal_id,' . $posTerminal->id,
            'merchant_id'     => 'nullable|string|max:255',
            'location'        => 'nullable|string|max:255',
            'store_id'        => 'nullable|string|max:255',
            'model'           => 'nullable|string|max:255',
            'status'          => 'nullable|string|max:50',
            'last_used_at'    => 'nullable|date',
            'notes'           => 'nullable|string',
        ]);

        $posTerminal->update($validated);

        return redirect()->route('pos-terminals.index')
            ->with('success', 'POS Terminal updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PosTerminal $posTerminal)
    {
        $posTerminal->delete();

        return redirect()->route('pos-terminals.index')
            ->with('success', 'POS Terminal deleted successfully.');
    }
}
