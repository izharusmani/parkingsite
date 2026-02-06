<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ParkingSpaceDetail;
use App\Models\AdminSlots;

class ParkingSpaceDetailController extends Controller
{
    public function getZonesBySpaceId(Request $request)
    {
        $request->validate([
            'space_id' => 'required|exists:parking_space,id',
        ]);

        $zones = ParkingSpaceDetail::where('space_id', $request->space_id)
            ->where('status', 1)
            ->get([
                'id', 'space_id', 'owner_id', 'name', 'space_ip', 'max_slots', 'available_slots', 'status', 'created_at', 'updated_at', 'deleted_at'
            ]);

        return response()->json([
            'success' => true,
            'data' => $zones
        ]);
    }

    function getSlotsByZoneIdSpaceId(Request $request)
    {
        $request->validate([
            'space_id' => 'required|exists:parking_space,id',
            'zone_id' => 'required|exists:space_zone,id',
        ]);

        $slots = AdminSlots::where('space_id', $request->space_id)
            ->where('zone_id', $request->zone_id) // Add this line
            ->where('status', 1)
            ->get([
                'id', 'space_id', 'zone_id', 'vehicle_type_id', 'name', 'ip_address',
                'position', 'camera_id', 'sensor_id', 'status', 'created_at',
                'updated_at', 'deleted_at'
            ]);
            
        return response()->json([
            'success' => true,
            'data' => $slots
        ]);
    }
}
