<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\MembershipPlan;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    /**
     * Display a listing of subscriptions.
     */
    public function index(Request $request)
    {
        try {
            $query = Subscription::with(['user', 'membershipPlan']);

            // For non-admin users, only show their own subscriptions
            if (!Auth::user()->hasRole('admin')) {
                $query->where('user_id', Auth::id());
            }

            // Filter by user_id (admin only)
            if ($request->has('user_id') && Auth::user()->hasRole('admin')) {
                $query->where('user_id', $request->user_id);
            }

            // Filter by membership_plan_id
            if ($request->has('membership_plan_id')) {
                $query->where('membership_plan_id', $request->membership_plan_id);
            }

            // Filter by status
            if ($request->has('status')) {
                $query->where('status', $request->status);
            }

            // Filter by payment_status
            if ($request->has('payment_status')) {
                $query->where('payment_status', $request->payment_status);
            }

            // Filter by date range
            if ($request->has('start_date') && $request->has('end_date')) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date]);
            }

            // Pagination
            $perPage = $request->get('per_page', 15);
            $subscriptions = $query->paginate($perPage);

            return response()->json([
                'success' => true,
                'data' => $subscriptions,
                'message' => 'Subscriptions retrieved successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve subscriptions.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created subscription.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $validator = Validator::make($request->all(), [
                'membership_plan_id' => 'required|exists:membership_plans,id',
                'start_date' => 'required|date',
                'paid_amount' => 'required|numeric|min:0',
                'payment_method' => 'required|in:card,cash,bank_transfer,wallet',
                'payment_status' => 'sometimes|in:0,1,2,3',
                'status' => 'sometimes|in:active,expired,cancelled',
                'transaction_id' => 'nullable|string|max:255',
                'auto_renew' => 'boolean',
                'notes' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Get membership plan to calculate end date
            $plan = MembershipPlan::findOrFail($request->membership_plan_id);
            $endDate = \Carbon\Carbon::parse($request->start_date)->addDays($plan->duration_days);

            $subscription = Subscription::create([
                'user_id' => Auth::id(), // Use authenticated user's ID
                'membership_plan_id' => $request->membership_plan_id,
                'start_date' => $request->start_date,
                'end_date' => $endDate,
                'paid_amount' => $request->paid_amount,
                'payment_method' => $request->payment_method,
                'payment_status' => $request->payment_status ?? 'pending',
                'status' => $request->status ?? 'active',
                'transaction_id' => $request->transaction_id,
                'auto_renew' => $request->auto_renew ?? false,
                'notes' => $request->notes
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $subscription->load(['user', 'membershipPlan']),
                'message' => 'Subscription created successfully.'
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to create subscription.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified subscription.
     */
    public function show($id)
    {
        try {
            $subscription = Subscription::with(['user', 'membershipPlan'])->findOrFail($id);

            // Check if user is authorized to view this subscription
            if (!Auth::user()->hasRole('admin') && $subscription->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view this subscription.'
                ], 403);
            }

            return response()->json([
                'success' => true,
                'data' => $subscription,
                'message' => 'Subscription retrieved successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Subscription not found.',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Update the specified subscription.
     */
    public function update(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $subscription = Subscription::findOrFail($id);

            // Check if user is authorized to update this subscription
            if (!Auth::user()->hasRole('admin') && $subscription->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to update this subscription.'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'membership_plan_id' => 'sometimes|exists:membership_plans,id',
                'start_date' => 'sometimes|date',
                'end_date' => 'sometimes|date',
                'paid_amount' => 'sometimes|numeric|min:0',
                'payment_method' => 'sometimes|in:card,cash,bank_transfer,wallet',
                'payment_status' => 'sometimes|in:0,1,2,3',
                'status' => 'sometimes|in:active,expired,cancelled',
                'transaction_id' => 'nullable|string|max:255',
                'auto_renew' => 'boolean',
                'notes' => 'nullable|string'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors()
                ], 422);
            }

            // Remove user_id from update data to prevent changing ownership
            $updateData = $request->all();
            unset($updateData['user_id']);

            $subscription->update($updateData);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $subscription->fresh(['user', 'membershipPlan']),
                'message' => 'Subscription updated successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to update subscription.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified subscription.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $subscription = Subscription::findOrFail($id);

            // Check if user is authorized to delete this subscription
            if (!Auth::user()->hasRole('admin') && $subscription->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to delete this subscription.'
                ], 403);
            }

            $subscription->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Subscription deleted successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete subscription.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's subscriptions (for current user or admin-specified user)
     */
    public function getUserSubscriptions(Request $request, $userId = null)
    {
        try {
            // If userId is provided and user is admin, use that userId
            if ($userId && Auth::user()->hasRole('admin')) {
                $targetUserId = $userId;
            } else {
                // Otherwise, use the authenticated user's ID
                $targetUserId = Auth::id();
            }

            $user = User::findOrFail($targetUserId);
            $subscriptions = Subscription::with('membershipPlan')
                ->where('user_id', $targetUserId)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => $user,
                    'subscriptions' => $subscriptions
                ],
                'message' => 'User subscriptions retrieved successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve user subscriptions.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get user's active subscription (for current user or admin-specified user)
     */
    public function getUserActiveSubscription($userId = null)
    {
        try {
            // If userId is provided and user is admin, use that userId
            if ($userId && Auth::user()->hasRole('admin')) {
                $targetUserId = $userId;
            } else {
                // Otherwise, use the authenticated user's ID
                $targetUserId = Auth::id();
            }

            $activeSubscription = Subscription::getActiveUserSubscription($targetUserId);

            return response()->json([
                'success' => true,
                'data' => $activeSubscription,
                'message' => $activeSubscription 
                    ? 'Active subscription found.' 
                    : 'No active subscription found.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve active subscription.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Mark subscription as paid.
     */
    public function markAsPaid(Request $request, $id)
    {
        DB::beginTransaction();

        try {
            $subscription = Subscription::findOrFail($id);

            // Only admin can mark subscriptions as paid
            if (!Auth::user()->hasRole('Site Manager')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to perform this action.'
                ], 403);
            }

            $validator = Validator::make($request->all(), [
                'transaction_id' => 'nullable|string|max:255'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $validator->errors()
                ], 422);
            }

            $subscription->markAsPaid($request->transaction_id);

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $subscription->fresh(),
                'message' => 'Subscription marked as paid successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to mark subscription as paid.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Cancel subscription.
     */
    public function cancel($id)
    {
        DB::beginTransaction();

        try {
            $subscription = Subscription::findOrFail($id);

            // Check if user is authorized to cancel this subscription
            if (!Auth::user()->hasRole('admin') && $subscription->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to cancel this subscription.'
                ], 403);
            }

            $subscription->cancel();

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $subscription->fresh(),
                'message' => 'Subscription cancelled successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel subscription.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Renew subscription.
     */
    public function renew($id)
    {
        DB::beginTransaction();

        try {
            $subscription = Subscription::findOrFail($id);

            // Check if user is authorized to renew this subscription
            if (!Auth::user()->hasRole('admin') && $subscription->user_id !== Auth::id()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to renew this subscription.'
                ], 403);
            }

            $subscription->renew();

            DB::commit();

            return response()->json([
                'success' => true,
                'data' => $subscription->fresh(),
                'message' => 'Subscription renewed successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Failed to renew subscription.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get subscription statistics (admin only)
     */
    public function getStats(Request $request)
    {
        try {
            // Only admin can view statistics
            if (!Auth::user()->hasRole('Site Manager')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view statistics.'
                ], 403);
            }

            $startDate = $request->get('start_date');
            $endDate = $request->get('end_date');

            $stats = Subscription::getRevenueStats($startDate, $endDate);

            // Additional stats
            $stats['active_subscriptions'] = Subscription::active()->count();
            $stats['pending_payments'] = Subscription::pendingPayment()->count();
            $stats['expiring_soon'] = Subscription::getExpiringSubscriptions(7)->count();

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Subscription statistics retrieved successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve statistics.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get subscriptions expiring soon (admin only)
     */
    public function getExpiringSubscriptions(Request $request)
    {
        try {
            // Only admin can view expiring subscriptions
            if (!Auth::user()->hasRole('Site Manager')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized to view expiring subscriptions.'
                ], 403);
            }

            $days = $request->get('days', 7);
            $subscriptions = Subscription::getExpiringSubscriptions($days);

            return response()->json([
                'success' => true,
                'data' => $subscriptions,
                'message' => 'Expiring subscriptions retrieved successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve expiring subscriptions.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}