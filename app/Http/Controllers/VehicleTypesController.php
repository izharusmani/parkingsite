<?php

namespace App\Http\Controllers;

use App\VehicleType;
use App\Models\rateChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class VehicleTypesController extends Controller
{
    public function index(Request $request)
    {
        // Get search and status filter values from the request
        $searchQuery = $request->get('search');
        $statusFilter = $request->get('status');

        // Start the query to fetch vehicle types with search and status filter
        $VehicleType = VehicleType::query()
            ->when($searchQuery, function ($query, $searchQuery) {
                return $query->where('title', 'like', "%$searchQuery%");  // Search by title
            })
            ->when($statusFilter, function ($query, $statusFilter) {
                return $query->where('status', $statusFilter);  // Filter by status
            })
            ->paginate(10);  // Paginate the results (adjust the number as needed)

        // Pass the filtered data and filter values to the view
        return view('vehicleType.index', compact('VehicleType', 'searchQuery', 'statusFilter'));
    }

    public function create()
    {
        return view('vehicleType.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'bail|required|unique:vehicle_type,title|max:10',
            'status' => 'bail|required|numeric',
            'total_slots' => 'bail|required|numeric|min:0', // Added total_slots
            'available_slots' => 'bail|required|numeric|min:0|max:'.$request->total_slots, // available_slots cannot exceed total_slots
            'image' => 'bail|image',
        ]);

        $vehicle = new VehicleType();
        $vehicle->title = $request->title;
        $vehicle->status = $request->status;
        $vehicle->total_slots = $request->total_slots; // Storing total_slots
        $vehicle->available_slots = $request->available_slots; // Storing available_slots

        if ($image = $request->file('image')) {
            $imageDestinationPath = public_path().'/vehicleType/';
            $postImage = uniqid() . "." . $image->getClientOriginalExtension();
            $image->move($imageDestinationPath, $postImage);
            $vehicle->image = $postImage;
        }

        $vehicle->save();

        return redirect()->route('vehicle_type.index')->withStatus(__('Vehicle Type added successfully.'));
    }

    public function edit($id)
    {
        $vehicleType = VehicleType::find($id);
        return view('vehicleType.edit', compact('vehicleType'));
    }

    public function update(Request $request, $id)
    {
        $vehicle = VehicleType::where('id', $id)->first();

        $request->validate([
            'title' => 'bail|required|max:10|unique:vehicle_type,title,'.$id,
            'status' => 'bail|required|numeric',
            'total_slots' => 'bail|required|numeric|min:0',
            'available_slots' => 'bail|required|numeric|min:0|max:'.$request->total_slots,
            'image' => 'bail|image',
        ]);

        $vehicle->title = $request->title;
        $vehicle->status = $request->status;
        $vehicle->total_slots = $request->total_slots;
        $vehicle->available_slots = $request->available_slots;

        if ($request->hasFile('image')) {
            $destination = public_path("vehicleType/{$vehicle->image}");
            if (File::exists($destination)) {
                File::delete($destination);
            }
            $file = $request->file('image');
            $filename = uniqid() . "." . $file->getClientOriginalExtension();
            $file->move(public_path('/vehicleType'), $filename);
            $vehicle->image = $filename;
        }

        $vehicle->save();

        return redirect()->route('vehicle_type.index')->withStatus(__('Vehicle Type updated successfully.'));
    }

    public function destroy($id)
    {
        VehicleType::find($id)->delete();
        return redirect()->route('vehicle_type.index')->withStatus(__('Vehicle Type deleted successfully.'));
    }
}
