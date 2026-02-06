<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MembershipPlan;
use App\Models\ParkingSpace;
use App\Models\VehicleType;
use App\Models\MembershipType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MembershipPlanController extends Controller
{
    /**
     * Display a listing of the membership plans.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $membershipPlans = MembershipPlan::with(['space', 'vehicleType', 'planType'])
                ->where('is_active', true)
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $membershipPlans,
                'message' => 'Membership plans retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve membership plans.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created membership plan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'space_id' => 'required|exists:parking_space,id',
                'vehicle_type_id' => 'required|exists:vehicle_type,id',
                'plan_type' => 'required|exists:membership_types,id',
                'price' => 'required|numeric|min:0',
                'duration_days' => 'required|integer|min:1',
                'is_active' => 'boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error.',
                    'errors' => $validator->errors()
                ], 422);
            }

            $membershipPlan = MembershipPlan::create($request->all());

            return response()->json([
                'success' => true,
                'data' => $membershipPlan->load(['space', 'vehicleType', 'planType']),
                'message' => 'Membership plan created successfully.'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create membership plan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified membership plan.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $membershipPlan = MembershipPlan::with(['space', 'vehicleType', 'planType'])
                ->find($id);
            
            if (!$membershipPlan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membership plan not found.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $membershipPlan,
                'message' => 'Membership plan retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve membership plan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified membership plan.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $membershipPlan = MembershipPlan::find($id);
            
            if (!$membershipPlan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membership plan not found.'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'space_id' => 'exists:parking_spaces,id',
                'vehicle_type_id' => 'exists:vehicle_types,id',
                'plan_type' => 'exists:membership_types,id',
                'price' => 'numeric|min:0',
                'duration_days' => 'integer|min:1',
                'is_active' => 'boolean'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error.',
                    'errors' => $validator->errors()
                ], 422);
            }

            $membershipPlan->update($request->all());

            return response()->json([
                'success' => true,
                'data' => $membershipPlan->load(['space', 'vehicleType', 'planType']),
                'message' => 'Membership plan updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update membership plan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified membership plan.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $membershipPlan = MembershipPlan::find($id);
            
            if (!$membershipPlan) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membership plan not found.'
                ], 404);
            }

            $membershipPlan->delete();

            return response()->json([
                'success' => true,
                'message' => 'Membership plan deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete membership plan.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get membership plans by parking space.
     *
     * @param  int  $spaceId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBySpace($spaceId)
    {
        try {
            $membershipPlans = MembershipPlan::with(['space', 'vehicleType', 'planType'])
                ->where('space_id', $spaceId)
                ->where('is_active', true)
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $membershipPlans,
                'message' => 'Membership plans for space retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve membership plans for space.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get membership plans by vehicle type.
     *
     * @param  int  $vehicleTypeId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getByVehicleType($vehicleTypeId)
    {
        try {
            $membershipPlans = MembershipPlan::with(['space', 'vehicleType', 'planType'])
                ->where('vehicle_type_id', $vehicleTypeId)
                ->where('is_active', true)
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $membershipPlans,
                'message' => 'Membership plans for vehicle type retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve membership plans for vehicle type.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get membership plans by plan type.
     *
     * @param  int  $planTypeId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getByPlanType($planTypeId)
    {
        try {
            $membershipPlans = MembershipPlan::with(['space', 'vehicleType', 'planType'])
                ->where('plan_type', $planTypeId)
                ->where('is_active', true)
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $membershipPlans,
                'message' => 'Membership plans by type retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve membership plans by type.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}