<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription; // Assuming you have a Subscription model
use App\Models\MembershipType;
use App\VehicleType;
use App\ParkingSpace;
use App\AppUsers;

class MembershipHistoryController extends Controller
{
    // public function index()
    // {
    //     $subscriptions = Subscription::with(['user', 'membershipPlan.space', 'membershipPlan.vehicleType', 'membershipPlan.planType'])
    //                                 ->latest()
    //                                 ->paginate(10);

    //     return view('membership_history.index', compact('subscriptions'));
    // }

    public function index(Request $request)
    {
        $query = Subscription::with(['user', 'membershipPlan.space', 'membershipPlan.vehicleType', 'membershipPlan.planType']);

        // Apply filters
        if ($request->filled('plan_type_id')) {
            $query->whereHas('membershipPlan.planType', function ($q) use ($request) {
                $q->where('id', $request->plan_type_id);
            });
        }

        if ($request->filled('vehicle_type_id')) {
            $query->whereHas('membershipPlan.vehicleType', function ($q) use ($request) {
                $q->where('id', $request->vehicle_type_id);
            });
        }

        if ($request->filled('parking_space_id')) {
            $query->whereHas('membershipPlan.space', function ($q) use ($request) {
                $q->where('id', $request->parking_space_id);
            });
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $subscriptions = $query->latest()->paginate(10);

        // Filter dropdown data
        $planTypes = MembershipType::all();
        $vehicleTypes = VehicleType::all();
        $parkingSpaces = ParkingSpace::all();
        $users = AppUsers::all();

        return view('membership_history.index', compact('subscriptions', 'planTypes', 'vehicleTypes', 'parkingSpaces', 'users'));
    }

    public function paymentStatus($id)
    {
        $subscription = Subscription::with(['user', 'membershipPlan.planType'])->findOrFail($id);

        $statusLabels = [
            0 => ['label' => 'Remaining', 'class' => 'warning'],
            1 => ['label' => 'Complete', 'class' => 'success'],
            2 => ['label' => 'Cancelled', 'class' => 'danger'],
        ];

        $statusInfo = $statusLabels[$subscription->payment_status] ?? ['label' => 'Unknown', 'class' => 'secondary'];

        return view('membership_history.payment_status', compact('subscription', 'statusInfo'));
    }

    public function setRfid(Request $request, $id)
    {
        $request->validate([
            'rfid' => 'required|string|max:100',
        ]);

        $subscription = Subscription::findOrFail($id);
        $subscription->rfid = $request->rfid;
        $subscription->save();

        return back()->with('success', 'RFID saved successfully.');
    }
}
