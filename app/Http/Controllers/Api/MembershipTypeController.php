<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\MembershipType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class MembershipTypeController extends Controller
{
    /**
     * Display a listing of membership types.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        try {
            $membershipTypes = MembershipType::with('creator:id,name')
                ->where('is_active', true)
                ->get();
            
            return response()->json([
                'success' => true,
                'data' => $membershipTypes,
                'message' => 'Membership types retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve membership types.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created membership type.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        try {
            // Get the authenticated user
            $user = Auth::user();
            
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255|unique:membership_types,name',
                'description' => 'nullable|string',
                'is_active' => 'boolean',
                // Remove 'created_by' from validation as it will be set automatically
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Create membership type with authenticated user's ID
            $membershipTypeData = $request->all();
            $membershipTypeData['created_by'] = $user->id;
            
            $membershipType = MembershipType::create($membershipTypeData);

            return response()->json([
                'success' => true,
                'data' => $membershipType->load('creator:id,name'),
                'message' => 'Membership type created successfully.'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to create membership type.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified membership type.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($id)
    {
        try {
            $membershipType = MembershipType::with('creator:id,name')->find($id);

            if (!$membershipType) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membership type not found.'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $membershipType,
                'message' => 'Membership type retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve membership type.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified membership type.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function update(Request $request, $id)
    {
        try {
            $membershipType = MembershipType::find($id);

            if (!$membershipType) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membership type not found.'
                ], 404);
            }

            $validator = Validator::make($request->all(), [
                'name' => 'sometimes|required|string|max:255|unique:membership_types,name,' . $id,
                'description' => 'nullable|string',
                'is_active' => 'boolean',
                // Remove 'created_by' from validation as it shouldn't be updated
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Remove created_by from request if present to prevent updating it
            $updateData = $request->except(['created_by']);
            
            $membershipType->update($updateData);

            return response()->json([
                'success' => true,
                'data' => $membershipType->load('creator:id,name'),
                'message' => 'Membership type updated successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update membership type.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified membership type.
     *
     * @param  int  $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function destroy($id)
    {
        try {
            $membershipType = MembershipType::find($id);

            if (!$membershipType) {
                return response()->json([
                    'success' => false,
                    'message' => 'Membership type not found.'
                ], 404);
            }

            $membershipType->delete();

            return response()->json([
                'success' => true,
                'message' => 'Membership type deleted successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete membership type.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all membership types (including inactive) - Admin only
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAll()
    {
        try {
            // Optional: Add authorization check for admin users
            // if (!Auth::user()->isAdmin()) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Unauthorized access.'
            //     ], 403);
            // }
            
            $membershipTypes = MembershipType::with('creator:id,name')->get();
            
            return response()->json([
                'success' => true,
                'data' => $membershipTypes,
                'message' => 'All membership types retrieved successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve membership types.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}