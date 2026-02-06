<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ParkingType;

class ParkingTypeController extends Controller
{
    public function index(Request $request)
    {
        $query = ParkingType::query();

        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $parkingTypes = $query->orderBy('id', 'desc')->paginate(10);

        return view('parkingtypes.index', compact('parkingTypes'));
    }

    public function create()
    {
        return view('parkingtypes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:parking_types',
            'description' => 'nullable|string'
        ]);

        ParkingType::create($request->all());

        return redirect()->route('parkingtypes.index')->with('success', 'Parking Type created successfully.');
    }

    public function edit($id)
    {
        $parkingType = ParkingType::findOrFail($id);
        return view('parkingtypes.edit', compact('parkingType'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:parking_types,name,' . $id,
            'description' => 'nullable|string'
        ]);

        $parkingType = ParkingType::findOrFail($id);
        $parkingType->update($request->all());

        return redirect()->route('parkingtypes.index')->with('success', 'Parking Type updated successfully.');
    }

    public function destroy($id)
    {
        $parkingType = ParkingType::findOrFail($id);
        $parkingType->delete();

        return redirect()->route('parkingtypes.index')->with('success', 'Parking Type deleted successfully.');
    }
}
