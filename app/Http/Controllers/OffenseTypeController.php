<?php

namespace App\Http\Controllers;

use App\Models\OffenseType;
use Illuminate\Http\Request;

class OffenseTypeController extends Controller
{
    public function index()
    {
        $offenseTypes = OffenseType::all();
        return view('offense_types.index', compact('offenseTypes'));
    }

    public function create()
    {
        return view('offense_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:offense_types,name',
            'offense_charge' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        OffenseType::create([
            'name' => $request->name,
            'offense_charge' => $request->offense_charge,
            'description' => $request->description,
        ]);

        return redirect()->route('offense-types.index')->with('success', 'Offense Type created successfully.');
    }

    public function edit(OffenseType $offenseType)
    {
        return view('offense_types.edit', compact('offenseType'));
    }

    public function update(Request $request, OffenseType $offenseType)
    {
        $request->validate([
            'name' => 'required|unique:offense_types,name,' . $offenseType->id,
            'offense_charge' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $offenseType->update([
            'name' => $request->name,
            'offense_charge' => $request->offense_charge,
            'description' => $request->description,
        ]);

        return redirect()->route('offense-types.index')->with('success', 'Offense Type updated successfully.');
    }

    public function destroy(OffenseType $offenseType)
    {
        $offenseType->delete();
        return redirect()->route('offense-types.index')->with('success', 'Offense Type deleted.');
    }

    public function getCharge($id)
    {
        $offenseType = OffenseType::find($id);
        if (!$offenseType) {
            return response()->json(['charge' => 0]);
        }
        return response()->json(['charge' => $offenseType->offense_charge]);
    }
}
