<?php

namespace App\Http\Controllers\Api;

use App\AdminSetting;
use App\AppUsers;
use App\Facilities;
use App\Http\Controllers\AppHelper;
use App\Http\Controllers\Controller;
use App\Notifications\SendPassword;
use App\NotificationTemplate;
use App\ParkingBooking;
use App\ParkingGuard;
use App\ParkingOwner;
use App\ParkingOwnerSetting;
use App\ParkingSpace;
use App\Review;
use App\SpaceZone;
use App\VehicleType;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Laravel\Passport\Client;
use App\Models\RateChart;
use App\UserVehicle;
use Illuminate\Support\Facades\File;

class UserVehicleController extends Controller
{

    public function getVehicles()
    {
        $uv = UserVehicle::where('user_id', Auth::user()->id)->get();
        return response()->json(['msg' => null, 'data' => $uv, 'success' => true], 200);
    }

    public function addVehicle(Request $request)
    {
        $request->validate([
            'brand' => 'bail|required',
            'model' => 'bail|required',
            'vehicle_no' => 'bail|required',
            'rc' => 'bail|required',
            'color' => 'bail|required',
            'vehicle_type_id' => 'bail|required',
        ]);
        $reqData = $request->except('rc');
        $reqData['user_id'] = Auth::user()->id;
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
        } else {
            // fallback for if rc is a string, in case you still allow that
            $reqData['rc'] = $request->rc;
        }
        UserVehicle::create($reqData);

        return response()->json(['msg' => 'Thanks', 'data' => null, 'success' => true], 200);
    }

    public function show($id)
    {
        //
        $uv = UserVehicle::findOrFail($id);
        return response()->json(['msg' => null, 'data' => $uv, 'success' => true], 200);
    }

    public function updateVehicle(Request $request, $id)
    {
        $request->validate([
            'brand' => 'bail|sometimes|required|string',
            'model' => 'bail|sometimes|required|string',
            'vehicle_no' => 'bail|sometimes|required|string',
            'rc' => 'bail|required', // required file or string
            'color' => 'bail|required|string',
        ]);

        // Get all request data except 'rc'
        $reqData = $request->except('rc');

        // If this vehicle is being marked as default, reset all others
        if ($request->default_vehicle) {
            UserVehicle::where('user_id', Auth::id())->update(['default_vehicle' => 0]);
            $reqData['default_vehicle'] = 1;
        }

        // Find the user's vehicle record
        $uv = UserVehicle::findOrFail($id);

        // Handle RC upload
        if ($request->hasFile('rc')) {
            $file = $request->file('rc');
            $destinationPath = public_path('/rc_uploads/');

            // Create directory if not exists
            if (!File::exists($destinationPath)) {
                File::makeDirectory($destinationPath, 0755, true);
            }

            // Create unique filename and move the file
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move($destinationPath, $filename);

            // Save the relative path (recommended for portability)
            $reqData['rc'] = 'rc_uploads/' . $filename;
        } else {
            // If RC is just a string path (already uploaded)
            $reqData['rc'] = $request->rc;
        }

        // Update the vehicle record
        $uv->update($reqData);

        return response()->json([
            'msg' => 'Vehicle updated successfully.',
            'data' => $uv,
            'success' => true,
        ], 200);
    }

    public function deleteVehicle($id)
    {
        $uv = UserVehicle::find($id);
        $uv->delete();
        return response()->json(['msg' => 'Deleted', 'data' => null, 'success' => true], 200);
    }
}
