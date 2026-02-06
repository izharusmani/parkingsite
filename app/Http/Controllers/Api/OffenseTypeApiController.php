<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\OffenseType;
use Illuminate\Http\Request;

class OffenseTypeApiController extends Controller
{
    public function index()
    {
        return response()->json(OffenseType::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:offense_types,name',
            'description' => 'nullable|string',
            'offense_charge' => 'required|numeric|min:0',
        ]);

        $offenseType = OffenseType::create($data);
        return response()->json($offenseType, 201);
    }

    public function show($id)
    {
        $offenseType = OffenseType::find($id);
        if (!$offenseType) {
            return response()->json(['message' => 'Not found'], 404);
        }
        return response()->json($offenseType);
    }

    public function update(Request $request, $id)
    {
        $offenseType = OffenseType::find($id);
        if (!$offenseType) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:offense_types,name,' . $offenseType->id,
            'description' => 'nullable|string',
            'offense_charge' => 'required|numeric|min:0',
        ]);

        $offenseType->update($data);
        return response()->json($offenseType);
    }

    public function destroy($id)
    {
        $offenseType = OffenseType::find($id);
        if (!$offenseType) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $offenseType->delete();
        return response()->json(['message' => 'Deleted successfully']);
    }
}
