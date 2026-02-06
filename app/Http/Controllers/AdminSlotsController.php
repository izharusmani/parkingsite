<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AdminSlots;
use App\ParkingSpace;
use App\VehicleType;
use App\SpaceZone;
use App\Models\ParkingSpaceDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class AdminSlotsController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = AdminSlots::with(['parkingSpace', 'vehicleType', 'zone']);

        // If the user is NOT a Super Admin, filter by their owned parking spaces
        if (!$user->hasRole('Super Admin')) {
            $query->whereHas('parkingSpace', function ($q) use ($user) {
                $q->where('owner_id', $user->id);
            });
        }

        // Search by slot name
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        // Filter by specific parking space
        if ($request->filled('space_id')) {
            $query->where('space_id', $request->space_id);
        }

        // Filter by vehicle type
        if ($request->filled('vehicle_type_id')) {
            $query->where('vehicle_type_id', $request->vehicle_type_id);
        }

        // Paginate results
        $slots = $query->orderBy('id', 'desc')->paginate(30)->appends($request->all());

        // Dropdown options: Super Admin sees all, others see their own
        $parkingSpaces = \App\ParkingSpace::when(!$user->hasRole('Super Admin'), function ($query) use ($user) {
            $query->where('owner_id', $user->id);
        })->get();

        $vehicleTypes = \App\VehicleType::all();

        return view('slots.index', compact('slots', 'parkingSpaces', 'vehicleTypes'));
    }

    public function create()
    {
        //$parkingSpaces = ParkingSpace::all();
        $user = Auth::user();
        $parkingSpaces = Auth::user()->hasRole('Super Admin')
            ? ParkingSpace::all()
            : ParkingSpace::where('owner_id', Auth::id())->get();

        $vehicleTypes = VehicleType::all();

        $zones = SpaceZone::all();
        return view('slots.create', compact('parkingSpaces', 'vehicleTypes', 'zones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'zone_id' => 'required|exists:space_zone,id',
            'space_id' => 'required|exists:parking_space,id',
            'vehicle_type_id' => 'nullable|exists:vehicle_type,id',
            'name' => 'required|string|max:255',
            'ip_address' => 'nullable|ip', // ✅ Added IP validation
            'position' => 'required|integer',
            'status' => 'required|integer',
        ]);

        AdminSlots::create($request->all());

        // Update available_slots count
        $this->updateAvailableSlots($request->zone_id);

        return redirect()->route('slots.index')->with('status', 'Slot created successfully!');
    }

    public function edit(AdminSlots $slot)
    {
        //$parkingSpaces = ParkingSpace::all();
        $user = Auth::user();
        // Check if Super Admin
        $isSuperAdmin = $user->hasRole('Super Admin');
        // Parking Spaces: all if Super Admin, else only owned ones
        $parkingSpaces = $isSuperAdmin
            ? ParkingSpace::all()
            : ParkingSpace::where('owner_id', $user->id)->get();

        $vehicleTypes = VehicleType::all();
        // load only the zones for this slot’s current space
        $zones = SpaceZone::where('space_id', $slot->space_id)->get();
        return view('slots.edit', compact('slot', 'parkingSpaces', 'vehicleTypes', 'zones'));
    }

    public function update(Request $request, AdminSlots $slot)
    {
        $request->validate([
            'zone_id' => 'required|exists:space_zone,id',
            'space_id' => 'required|exists:parking_space,id',
            'vehicle_type_id' => 'nullable|exists:vehicle_type,id',
            'name' => 'required|string|max:255',
            'ip_address' => 'nullable|ip',
            'position' => 'required|integer',
            'status' => 'required|integer',
        ]);

        $data = $request->all();

        // Fix: Ensure null is stored when no vehicle_type_id is selected
        if (empty($data['vehicle_type_id'])) {
            $data['vehicle_type_id'] = null;
        }

        $slot->update($data);

        $this->updateAvailableSlots($request->zone_id);

        return redirect()->route('slots.index')->with('status', 'Slot updated successfully!');
    }

    public function destroy(AdminSlots $slot)
    {
        $zoneId = $slot->zone_id;
        $slot->delete();
        // Update max_slots after deletion
        $this->updateMaxSlots($zoneId);
        // Update available_slots count
        $this->updateAvailableSlots($zoneId);
        return redirect()->route('slots.index')->with('status', 'Slot deleted successfully!');
    }

    private function updateAvailableSlots($zoneId)
    {
        $availableSlotCount = AdminSlots::where('zone_id', $zoneId)
            ->where('status', 1) // only count available slots
            ->count();

        ParkingSpaceDetail::where('id', $zoneId)->update([
            'available_slots' => $availableSlotCount
        ]);
    }

    private function updateMaxSlots($zoneId)
    {
        $totalSlots = AdminSlots::where('zone_id', $zoneId)->count();

        ParkingSpaceDetail::where('id', $zoneId)->update([
            'max_slots' => $totalSlots
        ]);
    }

    public function getZonesByParkingSpace($parkingSpaceId)
    {
        $zones = SpaceZone::where('space_id', $parkingSpaceId)->get();
        return response()->json($zones);
    }
}
