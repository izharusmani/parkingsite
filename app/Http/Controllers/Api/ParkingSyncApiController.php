<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ParkingSyncService;
use App\ParkingBooking;
use App\Models\Subscription;
use App\Models\Transaction;
use App\User;
use App\UserVehicle;
use App\ParkingSpace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class ParkingSyncApiController extends Controller
{
    protected $syncService;

    public function __construct(ParkingSyncService $syncService)
    {
        $this->syncService = $syncService;
    }

    /**
     * Manual sync - push local changes to server and pull server changes to local
     */
    public function manualSync(Request $request)
    {
        try {
            // Check if server is available first
            $isServerAvailable = $this->syncService->isServerAvailable();
            
            if (!$isServerAvailable) {
                return response()->json([
                    'success' => false,
                    'error' => 'Server is currently unavailable. Please check your internet connection.',
                    'is_online' => false
                ], 503);
            }

            // First, push local changes to server (Local → Production)
            $syncResult = $this->syncService->syncToServer();
            
            // Then, pull server changes to local (Production → Local)
            $receiveResult = $this->syncService->syncFromServer();

            $status = $this->syncService->getSyncStatus();

            return response()->json([
                'success' => true,
                'message' => 'Two-way sync completed successfully',
                'to_server' => $syncResult,    // Local → Production
                'from_server' => $receiveResult, // Production → Local
                'status' => $status,
                'is_online' => true
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Sync failed: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    /**
     * Clear sync cache and reset authentication
     */
    public function clearCache(Request $request)
    {
        try {
            $result = $this->syncService->clearAuthCache();
            
            return response()->json([
                'success' => true,
                'message' => 'Sync cache cleared successfully',
                'cache_cleared' => $result,
                'is_online' => $this->syncService->isServerAvailable()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to clear cache: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    /**
     * Check sync status
     */
    public function checkSyncStatus()
    {
        try {
            $status = $this->syncService->getSyncStatus();
            
            return response()->json([
                'success' => true,
                'status' => $status,
                'is_online' => $this->syncService->isServerAvailable(),
                'internet_connection' => $this->checkInternetConnection()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to get sync status: ' . $e->getMessage(),
                'is_online' => false
            ], 500);
        }
    }

    // ========== BOOKING METHODS ========== //

    /**
     * Force local booking update - for staff when server is down
     */
    public function forceLocalBooking(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:users,id',
                'owner_id' => 'required|integer|exists:users,id',
                'space_id' => 'required|integer|exists:parking_space,id',
                'vehicle_id' => 'required|integer|exists:user_vehicle,id',
                'slot_id' => 'required|integer|exists:space_slot,id',
                'payment_type' => 'required|string|in:cash,card,wallet,upi',
                'payment_status' => 'required|string|in:pending,completed,failed,refunded',
                'status' => 'required|string|in:booked,arrived,completed,cancelled',
                'arriving_time' => 'required|date',
                'leaving_time' => 'required|date|after:arriving_time',
                'total_amount' => 'required|numeric|min:0',
                'base_price' => 'required|numeric|min:0',
                'tax' => 'numeric|min:0',
                'discount' => 'numeric|min:0',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }

            // Generate order number
            $orderNo = 'OFFLINE-' . time() . '-' . rand(1000, 9999);

            $bookingData = array_merge($validator->validated(), [
                'order_no' => $orderNo,
                'sync_status' => ParkingBooking::SYNC_PENDING,
                'is_offline' => true,
                'sync_attempts' => 0,
                'last_sync_attempt' => null,
                'server_id' => null
            ]);

            $booking = ParkingBooking::create($bookingData);

            // Log the offline creation
            \Log::info('Offline booking created', [
                'local_id' => $booking->id,
                'order_no' => $booking->order_no,
                'user_id' => $booking->user_id,
                'created_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Local booking created successfully. Will sync when server is available.',
                'data' => [
                    'local_id' => $booking->id,
                    'order_no' => $booking->order_no,
                    'sync_status' => 'pending',
                    'is_offline' => true,
                    'created_at' => $booking->created_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create local booking: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    // ========== MEMBERSHIP METHODS ========== //

    /**
     * Force local membership creation - for staff when server is down
     */
    public function forceLocalMembership(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'owner_id' => 'required|integer|exists:parking_owners,id',
                'membership_id' => 'required|integer|exists:membership,id',
                'price' => 'required|numeric|min:0',
                'start_at' => 'required|date',
                'end_at' => 'required|date|after:start_at',
                'payment_status' => 'required|string|in:pending,completed,failed,refunded',
                'status' => 'required|string|in:active,inactive,expired',
                'duration' => 'required|integer|min:1',
                'payment_type' => 'required|string|in:cash,card,wallet,upi',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }

            $membershipData = array_merge($validator->validated(), [
                'sync_status' => Subscription::SYNC_PENDING,
                'is_offline' => true,
                'sync_attempts' => 0,
                'last_sync_attempt' => null,
                'server_id' => null
            ]);

            $membership = Subscription::create($membershipData);

            \Log::info('Offline membership created', [
                'local_id' => $membership->id,
                'owner_id' => $membership->owner_id,
                'created_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Local membership created successfully. Will sync when server is available.',
                'data' => [
                    'local_id' => $membership->id,
                    'sync_status' => 'pending',
                    'is_offline' => true,
                    'created_at' => $membership->created_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create local membership: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    // ========== TRANSACTION METHODS ========== //

    /**
     * Force local transaction creation - for staff when server is down
     */
    public function forceLocalTransaction(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:users,id',
                'parking_space_id' => 'required|integer|exists:parking_space,id',
                'vehicle_id' => 'required|integer|exists:user_vehicle,id',
                'in_time' => 'required|date',
                'out_time' => 'required|date|after:in_time',
                'vehicle_number' => 'required|string|max:20',
                'actual_amount' => 'required|numeric|min:0',
                'collected_amount' => 'required|numeric|min:0',
                'transaction_date' => 'required|date',
                'status' => 'required|string|in:SUCCESS,FAILED,PENDING',
                'type' => 'required|string|in:PARKING_ENTRY,PARKING_EXIT,DEBIT,CREDIT',
                'payment_mode' => 'required|string|in:cash,card,upi,wallet',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }

            // Generate transaction ID if not provided
            $txnId = $request->txn_id ?? 'OFFLINE-TXN-' . time() . '-' . rand(1000, 9999);

            $transactionData = array_merge($validator->validated(), [
                'txn_id' => $txnId,
                'sync_status' => Transaction::SYNC_PENDING,
                'is_offline' => true,
                'sync_attempts' => 0,
                'last_sync_attempt' => null,
                'server_id' => null
            ]);

            $transaction = Transaction::create($transactionData);

            \Log::info('Offline transaction created', [
                'local_id' => $transaction->id,
                'txn_id' => $transaction->txn_id,
                'user_id' => $transaction->user_id,
                'created_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Local transaction created successfully. Will sync when server is available.',
                'data' => [
                    'local_id' => $transaction->id,
                    'txn_id' => $transaction->txn_id,
                    'sync_status' => 'pending',
                    'is_offline' => true,
                    'created_at' => $transaction->created_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create local transaction: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    // ========== USER METHODS ========== //

    /**
     * Force local user creation - for staff when server is down
     */
    public function forceLocalUser(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone_no' => 'required|string|max:20|unique:users,phone_no',
                'password' => 'required|string|min:6',
                'role_type' => 'required|string|in:customer,owner,admin,staff',
                'status' => 'required|string|in:active,inactive',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }

            $userData = array_merge($validator->validated(), [
                'password' => Hash::make($request->password),
                'sync_status' => User::SYNC_PENDING,
                'is_offline' => true,
                'sync_attempts' => 0,
                'last_sync_attempt' => null,
                'server_id' => null,
                'verified' => false,
                'email_verified' => false
            ]);

            $user = User::create($userData);

            \Log::info('Offline user created', [
                'local_id' => $user->id,
                'email' => $user->email,
                'role_type' => $user->role_type,
                'created_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Local user created successfully. Will sync when server is available.',
                'data' => [
                    'local_id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone_no' => $user->phone_no,
                    'role_type' => $user->role_type,
                    'sync_status' => 'pending',
                    'is_offline' => true,
                    'created_at' => $user->created_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create local user: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    // ========== USER VEHICLE METHODS ========== //

    /**
     * Force local user vehicle creation - for staff when server is down
     */
    public function forceLocalUserVehicle(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_id' => 'required|integer|exists:users,id',
                'brand' => 'required|string|max:255',
                'model' => 'required|string|max:255',
                'vehicle_no' => 'required|string|max:20',
                'vehicle_type_id' => 'required|integer|exists:vehicle_types,id',
                'default_vehicle' => 'boolean',
                'color' => 'string|max:50',
                'rc' => 'string|max:255',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }

            $vehicleData = array_merge($validator->validated(), [
                'default_vehicle' => $request->boolean('default_vehicle', false),
                'sync_status' => UserVehicle::SYNC_PENDING,
                'is_offline' => true,
                'sync_attempts' => 0,
                'last_sync_attempt' => null,
                'server_id' => null
            ]);

            $userVehicle = UserVehicle::create($vehicleData);

            \Log::info('Offline user vehicle created', [
                'local_id' => $userVehicle->id,
                'user_id' => $userVehicle->user_id,
                'vehicle_no' => $userVehicle->vehicle_no,
                'created_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Local user vehicle created successfully. Will sync when server is available.',
                'data' => [
                    'local_id' => $userVehicle->id,
                    'user_id' => $userVehicle->user_id,
                    'brand' => $userVehicle->brand,
                    'model' => $userVehicle->model,
                    'vehicle_no' => $userVehicle->vehicle_no,
                    'sync_status' => 'pending',
                    'is_offline' => true,
                    'created_at' => $userVehicle->created_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create local user vehicle: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    // ========== PARKING SPACE METHODS ========== //

    /**
     * Force local parking space creation - for staff when server is down
     */
    public function forceLocalParkingSpace(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'owner_id' => 'required|integer|exists:users,id',
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'address' => 'required|string',
                'lat' => 'required|numeric',
                'lng' => 'required|numeric',
                'price_par_hour' => 'required|numeric|min:0',
                'phone_number' => 'required|string|max:20',
                'vehicle_types' => 'required|array',
                'facilities' => 'array',
                'available_all_day' => 'boolean',
                'offline_payment' => 'boolean',
                'status' => 'required|string|in:active,inactive',
                'open_time' => 'required|date_format:H:i',
                'close_time' => 'required|date_format:H:i|after:open_time',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Validation failed'
                ], 422);
            }

            $parkingSpaceData = array_merge($validator->validated(), [
                'vehicle_types' => implode(',', $request->vehicle_types),
                'facilities' => json_encode($request->facilities ?? []),
                'available_all_day' => $request->boolean('available_all_day', false),
                'offline_payment' => $request->boolean('offline_payment', false),
                'verified' => false,
                'sync_status' => ParkingSpace::SYNC_PENDING,
                'is_offline' => true,
                'sync_attempts' => 0,
                'last_sync_attempt' => null,
                'server_id' => null
            ]);

            $parkingSpace = ParkingSpace::create($parkingSpaceData);

            \Log::info('Offline parking space created', [
                'local_id' => $parkingSpace->id,
                'owner_id' => $parkingSpace->owner_id,
                'title' => $parkingSpace->title,
                'created_at' => now()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Local parking space created successfully. Will sync when server is available.',
                'data' => [
                    'local_id' => $parkingSpace->id,
                    'owner_id' => $parkingSpace->owner_id,
                    'title' => $parkingSpace->title,
                    'address' => $parkingSpace->address,
                    'sync_status' => 'pending',
                    'is_offline' => true,
                    'created_at' => $parkingSpace->created_at
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to create local parking space: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    // ========== SYNC MANAGEMENT METHODS ========== //

    /**
     * Force sync - clear cache and retry failed syncs
     */
    public function forceSync(Request $request)
    {
        try {
            // Clear all cache to force reauthentication and full sync
            $clearResult = $this->syncService->clearAuthCache();

            // Perform full two-way sync
            $syncResult = $this->syncService->syncToServer();
            $receiveResult = $this->syncService->syncFromServer();
            
            return response()->json([
                'success' => $syncResult['bookings']['success'] && $receiveResult['bookings']['success'],
                'message' => 'Force sync completed',
                'cache_cleared' => $clearResult,
                'to_server' => $syncResult,
                'from_server' => $receiveResult,
                'is_online' => $this->syncService->isServerAvailable()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Force sync failed: ' . $e->getMessage(),
                'is_online' => $this->checkInternetConnection()
            ], 500);
        }
    }

    /**
     * Get pending sync records for all models or specific type
     */
    public function getPendingRecords(Request $request, $type = null)
    {
        try {
            $type = $type ?: $request->get('type', 'all');
            
            $pendingData = [];
            $counts = [];

            // Original models
            if ($type === 'all' || $type === 'bookings') {
                $pendingBookings = ParkingBooking::where('sync_status', ParkingBooking::SYNC_PENDING)
                    ->orWhere('sync_status', ParkingBooking::SYNC_FAILED)
                    ->orderBy('created_at', 'asc')
                    ->get(['id', 'order_no', 'sync_status', 'sync_attempts', 'created_at', 'last_sync_attempt']);
                
                $pendingData['bookings'] = $pendingBookings;
                $counts['bookings'] = $pendingBookings->count();
            }

            if ($type === 'all' || $type === 'memberships') {
                $pendingMemberships = Subscription::where('sync_status', Subscription::SYNC_PENDING)
                    ->orWhere('sync_status', Subscription::SYNC_FAILED)
                    ->orderBy('created_at', 'asc')
                    ->get(['id', 'user_id', 'membership_plan_id', 'sync_status', 'sync_attempts', 'created_at', 'last_sync_attempt']);
                
                $pendingData['memberships'] = $pendingMemberships;
                $counts['memberships'] = $pendingMemberships->count();
            }

            if ($type === 'all' || $type === 'transactions') {
                $pendingTransactions = Transaction::where('sync_status', Transaction::SYNC_PENDING)
                    ->orWhere('sync_status', Transaction::SYNC_FAILED)
                    ->orderBy('created_at', 'asc')
                    ->get(['id', 'txn_id', 'type', 'sync_status', 'sync_attempts', 'created_at', 'last_sync_attempt']);
                
                $pendingData['transactions'] = $pendingTransactions;
                $counts['transactions'] = $pendingTransactions->count();
            }

            // New models
            if ($type === 'all' || $type === 'users') {
                $pendingUsers = User::where('sync_status', User::SYNC_PENDING)
                    ->orWhere('sync_status', User::SYNC_FAILED)
                    ->orderBy('created_at', 'asc')
                    ->get(['id', 'name', 'email', 'phone_no', 'role_type', 'sync_status', 'sync_attempts', 'created_at', 'last_sync_attempt']);
                
                $pendingData['users'] = $pendingUsers;
                $counts['users'] = $pendingUsers->count();
            }

            if ($type === 'all' || $type === 'user_vehicles') {
                $pendingUserVehicles = UserVehicle::where('sync_status', UserVehicle::SYNC_PENDING)
                    ->orWhere('sync_status', UserVehicle::SYNC_FAILED)
                    ->orderBy('created_at', 'asc')
                    ->get(['id', 'user_id', 'vehicle_no', 'brand', 'model', 'sync_status', 'sync_attempts', 'created_at', 'last_sync_attempt']);
                
                $pendingData['user_vehicles'] = $pendingUserVehicles;
                $counts['user_vehicles'] = $pendingUserVehicles->count();
            }

            if ($type === 'all' || $type === 'parking_spaces') {
                $pendingParkingSpaces = ParkingSpace::where('sync_status', ParkingSpace::SYNC_PENDING)
                    ->orWhere('sync_status', ParkingSpace::SYNC_FAILED)
                    ->orderBy('created_at', 'asc')
                    ->get(['id', 'title', 'owner_id', 'address', 'sync_status', 'sync_attempts', 'created_at', 'last_sync_attempt']);
                
                $pendingData['parking_spaces'] = $pendingParkingSpaces;
                $counts['parking_spaces'] = $pendingParkingSpaces->count();
            }

            $totalCount = array_sum($counts);

            return response()->json([
                'success' => true,
                'data' => $pendingData,
                'counts' => $counts,
                'total' => $totalCount,
                'type' => $type,
                'is_online' => $this->syncService->isServerAvailable()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to get pending records: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retry specific failed record by type and ID
     */
    public function retryRecord(Request $request, $type, $id)
    {
        try {
            $record = null;
            $pushMethod = '';

            switch ($type) {
                case 'booking':
                    $record = ParkingBooking::findOrFail($id);
                    $pushMethod = 'pushBookingRecord';
                    $validStatuses = [ParkingBooking::SYNC_PENDING, ParkingBooking::SYNC_FAILED];
                    break;
                    
                case 'membership':
                    $record = Subscription::findOrFail($id);
                    $pushMethod = 'pushMembershipRecord';
                    $validStatuses = [Subscription::SYNC_PENDING, Subscription::SYNC_FAILED];
                    break;
                    
                case 'transaction':
                    $record = Transaction::findOrFail($id);
                    $pushMethod = 'pushTransactionRecord';
                    $validStatuses = [Transaction::SYNC_PENDING, Transaction::SYNC_FAILED];
                    break;
                    
                case 'user':
                    $record = User::findOrFail($id);
                    $pushMethod = 'pushUserRecord';
                    $validStatuses = [User::SYNC_PENDING, User::SYNC_FAILED];
                    break;
                    
                case 'user_vehicle':
                    $record = UserVehicle::findOrFail($id);
                    $pushMethod = 'pushUserVehicleRecord';
                    $validStatuses = [UserVehicle::SYNC_PENDING, UserVehicle::SYNC_FAILED];
                    break;
                    
                case 'parking_space':
                    $record = ParkingSpace::findOrFail($id);
                    $pushMethod = 'pushParkingSpaceRecord';
                    $validStatuses = [ParkingSpace::SYNC_PENDING, ParkingSpace::SYNC_FAILED];
                    break;
                    
                default:
                    return response()->json([
                        'success' => false,
                        'error' => 'Invalid record type. Must be: booking, membership, transaction, user, user_vehicle, or parking_space'
                    ], 400);
            }

            if (!in_array($record->sync_status, $validStatuses)) {
                return response()->json([
                    'success' => false,
                    'error' => 'Record is not in pending or failed state'
                ], 400);
            }

            // Reset sync attempts and try again
            $record->update([
                'sync_attempts' => 0,
                'last_sync_attempt' => null
            ]);

            // Use the appropriate push method based on type
            $result = $this->syncService->$pushMethod($record);

            return response()->json([
                'success' => true,
                'message' => ucfirst(str_replace('_', ' ', $type)) . ' sync retried successfully',
                'record_id' => $id,
                'record_type' => $type,
                'sync_status' => $record->fresh()->sync_status
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to retry record: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk retry failed records
     */
    public function bulkRetry(Request $request)
    {
        try {
            $type = $request->get('type', 'all');
            $results = [];

            // Original models
            if ($type === 'all' || $type === 'bookings') {
                $pendingBookings = ParkingBooking::where('sync_status', ParkingBooking::SYNC_PENDING)
                    ->orWhere('sync_status', ParkingBooking::SYNC_FAILED)
                    ->get();

                foreach ($pendingBookings as $booking) {
                    try {
                        $booking->update(['sync_attempts' => 0, 'last_sync_attempt' => null]);
                        $this->syncService->pushBookingRecord($booking);
                        $results['bookings']['success'][] = $booking->id;
                    } catch (\Exception $e) {
                        $results['bookings']['failed'][] = ['id' => $booking->id, 'error' => $e->getMessage()];
                    }
                }
            }

            if ($type === 'all' || $type === 'memberships') {
                $pendingMemberships = Subscription::where('sync_status', Subscription::SYNC_PENDING)
                    ->orWhere('sync_status', Subscription::SYNC_FAILED)
                    ->get();

                foreach ($pendingMemberships as $membership) {
                    try {
                        $membership->update(['sync_attempts' => 0, 'last_sync_attempt' => null]);
                        $this->syncService->pushMembershipRecord($membership);
                        $results['memberships']['success'][] = $membership->id;
                    } catch (\Exception $e) {
                        $results['memberships']['failed'][] = ['id' => $membership->id, 'error' => $e->getMessage()];
                    }
                }
            }

            if ($type === 'all' || $type === 'transactions') {
                $pendingTransactions = Transaction::where('sync_status', Transaction::SYNC_PENDING)
                    ->orWhere('sync_status', Transaction::SYNC_FAILED)
                    ->get();

                foreach ($pendingTransactions as $transaction) {
                    try {
                        $transaction->update(['sync_attempts' => 0, 'last_sync_attempt' => null]);
                        $this->syncService->pushTransactionRecord($transaction);
                        $results['transactions']['success'][] = $transaction->id;
                    } catch (\Exception $e) {
                        $results['transactions']['failed'][] = ['id' => $transaction->id, 'error' => $e->getMessage()];
                    }
                }
            }

            // New models
            if ($type === 'all' || $type === 'users') {
                $pendingUsers = User::where('sync_status', User::SYNC_PENDING)
                    ->orWhere('sync_status', User::SYNC_FAILED)
                    ->get();

                foreach ($pendingUsers as $user) {
                    try {
                        $user->update(['sync_attempts' => 0, 'last_sync_attempt' => null]);
                        $this->syncService->pushUserRecord($user);
                        $results['users']['success'][] = $user->id;
                    } catch (\Exception $e) {
                        $results['users']['failed'][] = ['id' => $user->id, 'error' => $e->getMessage()];
                    }
                }
            }

            if ($type === 'all' || $type === 'user_vehicles') {
                $pendingUserVehicles = UserVehicle::where('sync_status', UserVehicle::SYNC_PENDING)
                    ->orWhere('sync_status', UserVehicle::SYNC_FAILED)
                    ->get();

                foreach ($pendingUserVehicles as $vehicle) {
                    try {
                        $vehicle->update(['sync_attempts' => 0, 'last_sync_attempt' => null]);
                        $this->syncService->pushUserVehicleRecord($vehicle);
                        $results['user_vehicles']['success'][] = $vehicle->id;
                    } catch (\Exception $e) {
                        $results['user_vehicles']['failed'][] = ['id' => $vehicle->id, 'error' => $e->getMessage()];
                    }
                }
            }

            if ($type === 'all' || $type === 'parking_spaces') {
                $pendingParkingSpaces = ParkingSpace::where('sync_status', ParkingSpace::SYNC_PENDING)
                    ->orWhere('sync_status', ParkingSpace::SYNC_FAILED)
                    ->get();

                foreach ($pendingParkingSpaces as $space) {
                    try {
                        $space->update(['sync_attempts' => 0, 'last_sync_attempt' => null]);
                        $this->syncService->pushParkingSpaceRecord($space);
                        $results['parking_spaces']['success'][] = $space->id;
                    } catch (\Exception $e) {
                        $results['parking_spaces']['failed'][] = ['id' => $space->id, 'error' => $e->getMessage()];
                    }
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Bulk retry completed',
                'results' => $results,
                'is_online' => $this->syncService->isServerAvailable()
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Bulk retry failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check internet connection
     */
    private function checkInternetConnection()
    {
        try {
            // Check multiple endpoints for better reliability
            $endpoints = [
                'www.google.com:80',
                '8.8.8.8:53', // Google DNS
                '1.1.1.1:53'  // Cloudflare DNS
            ];

            foreach ($endpoints as $endpoint) {
                list($host, $port) = explode(':', $endpoint);
                $connected = @fsockopen($host, $port, $errno, $errstr, 5);
                
                if ($connected) {
                    fclose($connected);
                    return true;
                }
            }

            return false;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Handle webhook from server for push updates
     */
    public function handleWebhook(Request $request)
    {
        try {
            // Verify webhook signature if needed
            $signature = $request->header('X-Signature');
            $payload = $request->all();

            // Process the webhook data based on type
            if (isset($payload['type']) && isset($payload['data']) && is_array($payload['data'])) {
                $type = $payload['type'];
                $data = $payload['data'];

                switch ($type) {
                    case 'bookings':
                        $this->syncService->processServerBookings($data);
                        break;
                    case 'memberships':
                        $this->syncService->processServerMemberships($data);
                        break;
                    case 'transactions':
                        $this->syncService->processServerTransactions($data);
                        break;
                    case 'users':
                        $this->syncService->processServerUsers($data);
                        break;
                    case 'user_vehicles':
                        $this->syncService->processServerUserVehicles($data);
                        break;
                    case 'parking_spaces':
                        $this->syncService->processServerParkingSpaces($data);
                        break;
                    default:
                        return response()->json([
                            'success' => false,
                            'error' => 'Invalid webhook type'
                        ], 400);
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Webhook processed successfully',
                    'type' => $type
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Invalid webhook payload'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Webhook processing failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get sync statistics
     */
    public function getSyncStats()
    {
        try {
            $status = $this->syncService->getSyncStatus();
            
            $stats = [
                'bookings' => [
                    'total' => ParkingBooking::count(),
                    'pending_sync' => ParkingBooking::where('sync_status', ParkingBooking::SYNC_PENDING)->count(),
                    'failed_sync' => ParkingBooking::where('sync_status', ParkingBooking::SYNC_FAILED)->count(),
                    'synced' => ParkingBooking::where('sync_status', ParkingBooking::SYNC_COMPLETED)->count(),
                    'last_sync' => $status['bookings']['last_sync'] ?? null
                ],
                'memberships' => [
                    'total' => Subscription::count(),
                    'pending_sync' => Subscription::where('sync_status', Subscription::SYNC_PENDING)->count(),
                    'failed_sync' => Subscription::where('sync_status', Subscription::SYNC_FAILED)->count(),
                    'synced' => Subscription::where('sync_status', Subscription::SYNC_COMPLETED)->count(),
                    'last_sync' => $status['memberships']['last_sync'] ?? null
                ],
                'transactions' => [
                    'total' => Transaction::count(),
                    'pending_sync' => Transaction::where('sync_status', Transaction::SYNC_PENDING)->count(),
                    'failed_sync' => Transaction::where('sync_status', Transaction::SYNC_FAILED)->count(),
                    'synced' => Transaction::where('sync_status', Transaction::SYNC_COMPLETED)->count(),
                    'last_sync' => $status['transactions']['last_sync'] ?? null
                ],
                'users' => [
                    'total' => User::count(),
                    'pending_sync' => User::where('sync_status', User::SYNC_PENDING)->count(),
                    'failed_sync' => User::where('sync_status', User::SYNC_FAILED)->count(),
                    'synced' => User::where('sync_status', User::SYNC_COMPLETED)->count(),
                ],
                'user_vehicles' => [
                    'total' => UserVehicle::count(),
                    'pending_sync' => UserVehicle::where('sync_status', UserVehicle::SYNC_PENDING)->count(),
                    'failed_sync' => UserVehicle::where('sync_status', UserVehicle::SYNC_FAILED)->count(),
                    'synced' => UserVehicle::where('sync_status', UserVehicle::SYNC_COMPLETED)->count(),
                ],
                'parking_spaces' => [
                    'total' => ParkingSpace::count(),
                    'pending_sync' => ParkingSpace::where('sync_status', ParkingSpace::SYNC_PENDING)->count(),
                    'failed_sync' => ParkingSpace::where('sync_status', ParkingSpace::SYNC_FAILED)->count(),
                    'synced' => ParkingSpace::where('sync_status', ParkingSpace::SYNC_COMPLETED)->count(),
                ],
                'server_status' => [
                    'is_online' => $this->syncService->isServerAvailable(),
                    'internet_connection' => $this->checkInternetConnection()
                ]
            ];

            return response()->json([
                'success' => true,
                'stats' => $stats
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to get sync stats: ' . $e->getMessage()
            ], 500);
        }
    }
}