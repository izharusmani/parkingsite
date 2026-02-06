<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ParkingSpace;
use App\ParkingOwner;
use App\Models\AdminSlots;
use App\Models\ParkingSpaceDetail;
use App\Models\RateChart;
use Carbon\Carbon;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class ParkingSpaceDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isSuperAdmin = $user->hasRole('Super Admin');

        $query = ParkingSpaceDetail::query()
            ->with('parkingSpace.ParkingOwner');

        // Filter by owner_id only if not super admin
        if (!$isSuperAdmin) {
            $query->whereHas('parkingSpace', function ($q) use ($user) {
                $q->where('owner_id', $user->id);
            });
        }

        // Search by detail name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by specific parking space
        if ($request->filled('space_id')) {
            $query->where('space_id', $request->space_id);
        }

        $parkingSpaces = $query->paginate(10)->appends($request->all());

        // For dropdown: Super Admin sees all, others only their own
        $allParkingSpaces = $isSuperAdmin
            ? ParkingSpace::all()
            : ParkingSpace::where('owner_id', $user->id)->get();

        return view('parking_space_details.index', compact('parkingSpaces', 'allParkingSpaces'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        $parkingSpaces = Auth::user()->hasRole('Super Admin')
            ? ParkingSpace::all()
            : ParkingSpace::where('owner_id', Auth::id())->get();
        $owners = $user->hasRole('Super Admin')
            ? User::role('Site Manager')->get()
            : collect([$user]); //ParkingOwner::all(); // Assuming parking owners exist
        return view('parking_space_details.create', compact('parkingSpaces', 'owners'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'space_id' => 'required|exists:parking_space,id',
            'owner_id' => 'required|exists:users,id',
            'name' => 'required|string',
            'space_ip' => 'required|ip',
            'max_slots' => 'required|integer|min:1',
            'status' => 'required|integer|in:0,1',
        ]);

        // Manually set available_slots = max_slots
        $data = $request->all();
        $data['available_slots'] = $request->available_slots;
        $data['occupied_slots'] = $request->occupied_slots;

        $parkingSpaceDetail = ParkingSpaceDetail::create($data);

        if ($parkingSpaceDetail && $request->name) {
            $slot = [];
            for ($i = 1; $i <= (int) $request->max_slots; $i++) {
                $slotData = [
                    'zone_id' => $parkingSpaceDetail->id,
                    'space_id' => $request->space_id,
                    'name' => $request->name . ' - Slot - ' . $i,
                    'ip_address' => '0.0.0.0',
                    'status' => 1,
                    'position' => $i,
                    'created_at' => now(),
                    'updated_at' => now()
                ];

                if ($request->filled('vehicle_type_id')) {
                    $slotData['vehicle_type_id'] = $request->vehicle_type_id;
                }

                $slot[] = $slotData;
            }
            AdminSlots::insert($slot);
        }

        return redirect()->route('parking-space-details.index')->with('success', 'Parking Space Detail added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $parkingSpaceDetail = ParkingSpaceDetail::findOrFail($id);
        $user = Auth::user();

        // Check if Super Admin
        $isSuperAdmin = $user->hasRole('Super Admin');

        // Parking Spaces: all if Super Admin, else only owned ones
        $parkingSpaces = $isSuperAdmin
            ? ParkingSpace::all()
            : ParkingSpace::where('owner_id', $user->id)->get();

        // Owners: all Site Managers if Super Admin, else only logged-in user
        $owners = $isSuperAdmin
            ? User::role('Site Manager')->get()
            : collect([$user]); // as collection to keep view loop unchanged

        return view('parking_space_details.edit', compact('parkingSpaceDetail', 'parkingSpaces', 'owners'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $parkingSpaceDetail = ParkingSpaceDetail::findOrFail($id);

        $request->validate([
            'owner_id' => 'required|exists:users,id',
            'name' => 'required|string',
            'space_ip' => 'required|ip',
            'status' => 'required|integer|in:0,1', 
        ]);

        // Exclude both 'available_slots' and 'max_slots' from the update
        $updateData = $request->except(['available_slots', 'max_slots']);

        $parkingSpaceDetail->update($updateData);

        return redirect()->route('parking-space-details.index')->with('success', 'Parking Space Detail updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */

    public function destroy($id)
    {
        $zone = ParkingSpaceDetail::findOrFail($id);

        // Delete related rate_chart and space_slot records using Eloquent
        RateChart::where('zone_id', $zone->id)->delete();
        AdminSlots::where('zone_id', $zone->id)->delete();

        // Delete the zone itself
        $zone->delete();

        return redirect()->route('parking-space-details.index')->with('success', 'Parking Space Detail deleted successfully.');
    }
}
