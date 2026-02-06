<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\AppHelper;
use App\Http\Controllers\Controller;
use App\UserVehicle;
use App\VehicleType;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;

class UserVehiclesController extends Controller
{
    public function getUserVehicle()
    {
        
        $vehicle = UserVehicle::where('user_id', Auth::guard('appuser')->user()->id)->get();             
        $vehicletype = VehicleType::where('status',1)->get();
       
        return view('website.vehicle', compact('vehicle','vehicletype'));
    }

    public function userVehicleStore(Request $request)
    {
        $rules = [
            'brand' => 'bail|required',
            'model' => 'bail|required',
            'color' => 'bail|required',
            'rc' => 'nullable|file|mimes:webp,jpg,jpeg,png,pdf',
            'vehicle_no' => 'bail|required',
            'vehicle_type_id' => 'bail|required',
        ];
        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }   
        $reqData = $request->all();    
        $reqData['user_id'] = Auth::guard('appuser')->id();
        
        // Handle RC file upload
        if ($request->hasFile('rc')) {
            $file = $request->file('rc');
            $destinationPath = public_path('/rc_uploads/');
            
            // Ensure directory exists
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
        
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $filename);
        
            $reqData['rc'] = $filename; // Save only the filename or path as per your need
        }

        UserVehicle::create($reqData);
        return response()->json(['status' => true, 'message' => 'Vehicle added successfully']);
    }

    public function userVehicleUpdate(Request $request, $id) 
    {
        
        $rules = [
            'brand' => 'bail|required',
            'model' => 'bail|required',
            'color' => 'bail|nullable',
            'vehicle_no' => 'bail|required',
            'rc' => 'nullable|file|mimes:webp,jpg,jpeg,png,pdf',
        ];

        $validate = Validator::make($request->all(), $rules);
        if ($validate->fails()) {
            return response()->json($validate->errors(), 400);
        }

        $vehicles = UserVehicle::findOrFail($id);
        $vehicles->brand = $request->brand;
        $vehicles->model = $request->model;
        $vehicles->vehicle_no = $request->vehicle_no;
        $vehicles->color = $request->color;

        if ($request->hasFile('rc')) {
            $file = $request->file('rc');
            $destinationPath = public_path('/rc_uploads/');
            
            // Ensure directory exists
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }
        
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $filename);
        
            $reqData['rc'] = $filename; // Save only the filename or path as per your need
        }

        $vehicles->update();

        return response()->json(['success' => true, 'message' => 'Vehicle updated successfully.']);
    }

    public function userVehicleDestroy($id)
    {
        UserVehicle::find($id)->delete($id); 
        return response()->json(['success' => true, 'message' => 'Record deleted successfully']);
    }

    public function showUploadForm()
    {
        if (auth()->user()->role_type != 2) {
            return redirect('/')->with('error', 'Unauthorized access.');
        }
        return view('website.user_vehicles.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $file = fopen($path, 'r');
        $header = fgetcsv($file);

        $expectedHeaders = ['brand', 'model', 'color', 'vehicle_no', 'vehicle_type_id', 'default_vehicle'];

        if ($header !== $expectedHeaders) {
            return back()->withErrors(['csv_file' => 'Invalid CSV format. Required headers: ' . implode(', ', $expectedHeaders)]);
        }

        $errors = [];
        $rowNumber = 1;

        while (($row = fgetcsv($file)) !== false) {
            $rowNumber++;
            $data = array_combine($expectedHeaders, $row);

            $validator = Validator::make($data, [
                'brand' => 'required|string|max:50',
                'model' => 'required|string|max:50',
                'color' => 'nullable|string|max:191',
                'vehicle_no' => 'required|string|max:50|unique:user_vehicle,vehicle_no',
                'vehicle_type_id' => 'required|integer|exists:vehicle_type,id',
                'default_vehicle' => 'nullable|integer|in:0,1',
            ]);

            if ($validator->fails()) {
                $errors[] = "Row {$rowNumber}: " . implode(', ', $validator->errors()->all());
                continue;
            }

            UserVehicle::create([
                'user_id' => auth()->id(),
                'brand' => $data['brand'],
                'model' => $data['model'],
                'color' => $data['color'],
                'vehicle_no' => $data['vehicle_no'],
                'vehicle_type_id' => $data['vehicle_type_id'],
                'default_vehicle' => $data['default_vehicle'] ?? 0,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }

        if ($errors) {
            return back()->with('csv_errors', $errors);
        }

        //return back()->with('success', 'Vehicles uploaded successfully.');
        return redirect('/user_vehicle')->with('success', 'Vehicles uploaded successfully.');
    }
}
