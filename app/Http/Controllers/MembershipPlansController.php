<?php

namespace App\Http\Controllers;

use App\Models\MembershipPlan;
use App\Models\MembershipType;
use App\Models\MembershipPlanDetail;
use App\ParkingSpace;
use App\VehicleType;
use Illuminate\Http\Request;

class MembershipPlansController extends Controller
{
    // public function index()
    // {
    //     $membershipPlans = MembershipPlan::with(['space', 'vehicleType', 'planType'])
    //         ->orderBy('created_at', 'desc')
    //         ->paginate(10);

    //     return view('membership_plans.index', compact('membershipPlans'));
    // }

    public function index(Request $request)
    {
        $query = MembershipPlan::with(['space', 'vehicleType', 'planType']);

        // Filters
        if ($request->filled('space_id')) {
            $query->where('space_id', $request->space_id);
        }

        if ($request->filled('vehicle_type_id')) {
            $query->where('vehicle_type_id', $request->vehicle_type_id);
        }

        if ($request->filled('plan_type')) {
            $query->where('plan_type', $request->plan_type);
        }

        $membershipPlans = $query->orderBy('created_at', 'desc')->paginate(10);

        // Dropdown data
        $spaces = ParkingSpace::all();
        $vehicleTypes = VehicleType::all();
        $membershipTypes = MembershipType::where('is_active', true)->get();

        return view('membership_plans.index', compact('membershipPlans', 'spaces', 'vehicleTypes', 'membershipTypes'));
    }

    public function create()
    {
        $spaces = ParkingSpace::all();
        $vehicleTypes = VehicleType::all();
        $membershipTypes = MembershipType::where('is_active', true)->get();

        return view('membership_plans.create', compact('spaces', 'vehicleTypes', 'membershipTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'space_id' => 'required|exists:parking_space,id',
            'vehicle_type_id' => 'required|exists:vehicle_type,id',
            'plan_type' => 'required|array',
            'plan_type.*' => 'required|exists:membership_types,id',
            'price' => 'required|array',
            'price.*' => 'required|numeric|min:0',
            'duration_days' => 'required|array',
            'duration_days.*' => 'required|integer|min:1',
        ]);

        // Check for any duplicates before saving
        foreach ($request->plan_type as $index => $typeId) {
            $exists = MembershipPlan::where('space_id', $request->space_id)
                ->where('vehicle_type_id', $request->vehicle_type_id)
                ->where('plan_type', $typeId)
                ->exists();

            if ($exists) {
                return redirect()->route('membership_plans.index')->with('error', "A membership plan already exists for the selected space and vehicle type.");
            }
        }

        // If all are unique, proceed with insertion
        foreach ($request->plan_type as $index => $typeId) {
            MembershipPlan::create([
                'space_id' => $request->space_id,
                'vehicle_type_id' => $request->vehicle_type_id,
                'plan_type' => $typeId,
                'price' => $request->price[$index],
                'duration_days' => $request->duration_days[$index],
                'is_active' => true,
            ]);
        }

        return redirect()->route('membership_plans.index')->with('success', 'Membership plan(s) created successfully.');
    }

    public function edit($id)
    {
        $plan = MembershipPlan::findOrFail($id);

        // Get all plans that share the same space & vehicle type
        $membershipPlans = MembershipPlan::where('space_id', $plan->space_id)
            ->where('vehicle_type_id', $plan->vehicle_type_id)
            ->get();

        $spaces = ParkingSpace::all();
        $vehicleTypes = VehicleType::all();
        $membershipTypes = MembershipType::where('is_active', true)->get();

        return view('membership_plans.edit', compact('membershipPlans', 'spaces', 'vehicleTypes', 'membershipTypes'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'space_id' => 'required|exists:parking_space,id',
            'vehicle_type_id' => 'required|exists:vehicle_type,id',
            'plan_type' => 'required|array',
            'plan_type.*' => 'required|exists:membership_types,id',
            'price' => 'required|array',
            'price.*' => 'required|numeric|min:0',
            'duration_days' => 'required|array',
            'duration_days.*' => 'required|integer|min:1',
        ]);

        // Get base plan to match group
        $basePlan = MembershipPlan::findOrFail($id);

        // Delete existing grouped plans
        MembershipPlan::where('space_id', $basePlan->space_id)
            ->where('vehicle_type_id', $basePlan->vehicle_type_id)
            ->delete();

        // Re-create updated plan entries
        foreach ($request->plan_type as $index => $typeId) {
            MembershipPlan::create([
                'space_id' => $request->space_id,
                'vehicle_type_id' => $request->vehicle_type_id,
                'plan_type' => $typeId,
                'price' => $request->price[$index],
                'duration_days' => $request->duration_days[$index],
                'is_active' => true,
            ]);
        }

        return redirect()->route('membership_plans.index')->with('success', 'Membership plans updated successfully.');
    }

    public function destroy($id)
    {
        $plan = MembershipPlan::findOrFail($id);
        $plan->delete();

        return redirect()->route('membership_plans.index')->with('success', 'Membership plan deleted successfully.');
    }
}
