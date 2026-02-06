<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the equipment.
     */
    public function index()
    {
        $equipment = Equipment::latest()->paginate(10);
        return view('equipment.index', compact('equipment'));
    }

    /**
     * Show the form for creating a new equipment.
     */
    public function create()
    {
        // Optional: If you're returning a view
        return view('equipment.create');
    }

    /**
     * Store a newly created equipment in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'model'       => 'nullable|string|max:255',
            'serial_no'   => 'nullable|string|max:255',
            'location'    => 'nullable|string|max:255',
            'status'      => 'required|in:active,inactive,maintenance',
            'type'        => 'nullable|string|max:255',
            'iot_config'  => 'nullable|json', // Must be valid JSON
        ]);

        Equipment::create($validated);

        return redirect()->route('equipment.index')->with('success', 'Equipment added successfully.');

    }

    /**
     * Display the specified equipment.
     */
    public function show(Equipment $equipment)
    {
        return view('equipment.show', compact('equipment'));
    }

    /**
     * Show the form for editing the specified equipment.
     */
    public function edit(Equipment $equipment)
    {
        // Optional: If you're returning a view
        return view('equipment.edit', compact('equipment'));
    }

    /**
     * Update the specified equipment in storage.
     */
    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'model'       => 'nullable|string|max:255',
            'serial_no'   => 'nullable|string|max:255',
            'location'    => 'nullable|string|max:255',
            'status'      => 'required|in:active,inactive,maintenance',
            'type'        => 'nullable|string|max:255',
            'iot_config'  => 'nullable|json',
        ]);

        $equipment->update($validated);

        return redirect()->route('equipment.index')->with('success', 'Equipment updated successfully.');
    }

    /**
     * Remove the specified equipment from storage.
     */
    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->route('equipment.index')->with('success', 'Equipment deleted successfully.');
    }
}
