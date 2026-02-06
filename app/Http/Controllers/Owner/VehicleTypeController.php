<?php

namespace App\Http\Controllers\Owner;

use App\VehicleType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\Controller;

class VehicleTypeController extends Controller
{
    public function index()
    {
        //$ownerId = Auth::guard('owner')->user()->id;
        //$vehicleTypes = VehicleType::where('owner_id', $ownerId)->get();
        $vehicleTypes = VehicleType::all();
        return view('owner.vehicleType.index', compact('vehicleTypes'));
    }

    // public function create()
    // {
    //     return view('owner.vehicleType.create');
    // }

    // public function store(Request $request)
    // {
    //     $ownerId = Auth::guard('owner')->user()->id;
        
    //     $request->validate([
    //         'title' => 'bail|required|unique:vehicle_type,title|max:10',
    //         'status' => 'bail|required|numeric',
    //         'total_slots' => 'bail|required|numeric|min:0',
    //         'available_slots' => 'bail|required|numeric|min:0|max:'.$request->total_slots,
    //         'image' => 'bail|image',
    //     ]);
        
    //     $vehicle = new VehicleType();
    //     $vehicle->owner_id = $ownerId;
    //     $vehicle->title = $request->title;
    //     $vehicle->status = $request->status;
    //     $vehicle->total_slots = $request->total_slots;
    //     $vehicle->available_slots = $request->available_slots;
        
    //     if ($image = $request->file('image')) {
    //         $imageDestinationPath = public_path().'/vehicleType/';
    //         $postImage = uniqid() . "." . $image->getClientOriginalExtension();
    //         $image->move($imageDestinationPath, $postImage);
    //         $vehicle->image = $postImage;
    //     }
        
    //     $vehicle->save();

    //     return redirect()->route('owner.vehicle_type.index')->withStatus(__('Vehicle Type added successfully.'));
    // }

    // public function edit($id)
    // {
    //     $ownerId = Auth::guard('owner')->user()->id;
    //     $vehicleType = VehicleType::where('id', $id)->where('owner_id', $ownerId)->firstOrFail();
    //     return view('owner.vehicleType.edit', compact('vehicleType'));
    // }

    // public function update(Request $request, $id)
    // {
    //     $ownerId = Auth::guard('owner')->user()->id;
    //     $vehicle = VehicleType::where('id', $id)->where('owner_id', $ownerId)->firstOrFail();

    //     $request->validate([
    //         'title' => 'bail|required|max:10|unique:vehicle_type,title,'.$id,
    //         'status' => 'bail|required|numeric',
    //         'total_slots' => 'bail|required|numeric|min:0',
    //         'available_slots' => 'bail|required|numeric|min:0|max:'.$request->total_slots,
    //         'image' => 'bail|image',
    //     ]);

    //     $vehicle->title = $request->title;
    //     $vehicle->status = $request->status;
    //     $vehicle->total_slots = $request->total_slots;
    //     $vehicle->available_slots = $request->available_slots;

    //     if ($request->hasFile('image')) {
    //         $destination = public_path("vehicleType/{$vehicle->image}");
    //         if (File::exists($destination)) {
    //             File::delete($destination);
    //         }
    //         $file = $request->file('image');
    //         $filename = uniqid() . "." . $file->getClientOriginalExtension();
    //         $file->move(public_path('/vehicleType'), $filename);
    //         $vehicle->image = $filename;
    //     }

    //     $vehicle->save();

    //     return redirect()->route('owner.vehicle_type.index')->withStatus(__('Vehicle Type updated successfully.'));
    // }

    // public function destroy($id)
    // {
    //     $ownerId = Auth::guard('owner')->user()->id;
    //     $vehicle = VehicleType::where('id', $id)->where('owner_id', $ownerId)->firstOrFail();
    //     $vehicle->delete();
    //     return redirect()->route('owner.vehicle_type.index')->withStatus(__('Vehicle Type deleted successfully.'));
    // }
}
