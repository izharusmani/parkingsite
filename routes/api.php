<?php

use App\Http\Controllers\Api\GuardApiController;
use App\Http\Controllers\Api\OwnerApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\OffenseTypeApiController;
use App\Http\Controllers\Api\OffenseLogApiController;
use App\Http\Controllers\Api\UserVehicleController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ParkingSpaceDetailController;
use App\Http\Controllers\Api\PosPaymentHookController;
use App\Http\Controllers\Api\ParkomateController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\TicketCategoryController;
use App\Http\Controllers\Api\TicketPriorityController;
use App\Http\Controllers\Api\TicketStatusController;
use App\Http\Controllers\Api\TicketReplyController;
use App\Http\Controllers\Api\MembershipTypeController;
use App\Http\Controllers\Api\MembershipPlanController;
use App\Http\Controllers\Api\SubscriptionController;
use App\Http\Controllers\Api\ParkingSyncApiController;
use App\Http\Controllers\EntryGateController;
use App\Http\Controllers\ExitGateController;
use App\Http\Controllers\TollPlazaController;
use App\Http\Controllers\BarrierController;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use App\ParkingBooking;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
 */

Route::middleware('auth:api')->get('/user/data', function (Request $request) {
    return $request->user();
});
Route::group(['prefix' => 'owner'], function () {
    Route::group(['middleware' => ['auth:api']], function () {
        Route::resource('space', 'ParkingSpaceController');
        Route::resource('guard', 'ParkingGuardController');
        Route::get('profile', function (Request $request) {
            return $request->user();
        });

        Route::post('images', [OwnerApiController::class,'storeParkingImage']);
        Route::get('images/{id}/space', [OwnerApiController::class,'parkingImages']);
        Route::delete('images/{id}', [OwnerApiController::class,'destroyParkingImage']);
        Route::post('profile/update', [OwnerApiController::class,'profileUpdate']);
        Route::post('profile/update/password',[OwnerApiController::class,'passwordUpdate']);
        Route::post('profile/setting', [OwnerApiController::class,'settingUpdate']);
        Route::get('available/guard',[OwnerApiController::class,'availableGuard']);
        Route::get('review', [OwnerApiController::class,'allReview']);
        Route::get('transaction/{id}/{type}', [OwnerApiController::class,'transactionAllInOne']);
        Route::post('transaction/{id}/custom', [OwnerApiController::class,'transactionCustom']);
        Route::get('space/{id}/live', [OwnerApiController::class,'liveSlotLocation']);
        Route::get('booking/scanner/{order}',[OwnerApiController::class,'ownerShowScanner']);
        Route::post('profile/picture/update', [OwnerApiController::class,'profilePictureUpdate']);
        Route::post('guard-space',[OwnerApiController::class,'guardSpace']);
        Route::get('/owner-setting', [OwnerApiController::class,'ownerSetting']);
        Route::get('space/{id}', [OwnerApiController::class,'showParkingSpace']);

        // Membership
        Route::get('membership',[OwnerApiController::class,'getMembership']);
        Route::get('membership_history',[OwnerApiController::class,'membershipHistory']);
        Route::post('purchase_subsciption',[OwnerApiController::class,'purchaseMembership']);
        
        // Ticketing
        Route::apiResource('tickets', TicketController::class);
        Route::apiResource('ticket-categories', TicketCategoryController::class)->except(['show']);
        Route::apiResource('ticket-priorities', TicketPriorityController::class)->except(['show']);
        Route::apiResource('ticket-statuses', TicketStatusController::class)->except(['show']);
        Route::post('/tickets/{ticket}/replies', [TicketReplyController::class, 'store'])->name('api.tickets.replies.store');
        
        // Maintenance Tasks
        Route::apiResource('maintenance-tasks', \App\Http\Controllers\Api\MaintenanceTaskController::class);
        Route::apiResource('equipment', \App\Http\Controllers\Api\EquipmentController::class);
        Route::apiResource('maintenance-tasks.logs', \App\Http\Controllers\Api\MaintenanceLogController::class);
    
        Route::apiResource('membership-types', MembershipTypeController::class);
    
        // Membership Plan Routes
        Route::prefix('membership-plans')->group(function () {
            Route::get('/', [MembershipPlanController::class, 'index']);
            Route::post('/', [MembershipPlanController::class, 'store']);
            Route::get('/{id}', [MembershipPlanController::class, 'show']);
            Route::put('/{id}', [MembershipPlanController::class, 'update']);
            Route::delete('/{id}', [MembershipPlanController::class, 'destroy']);
            
            // Filter routes
            Route::get('/space/{spaceId}', [MembershipPlanController::class, 'getBySpace']);
            Route::get('/vehicle-type/{vehicleTypeId}', [MembershipPlanController::class, 'getByVehicleType']);
            Route::get('/plan-type/{planTypeId}', [MembershipPlanController::class, 'getByPlanType']);
        });

        // Subscription Routes
        Route::apiResource('subscriptions', SubscriptionController::class);

        // Additional subscription routes
        Route::get('users/{userId}/subscriptions', [SubscriptionController::class, 'getUserSubscriptions']);
        Route::get('users/{userId}/active-subscription', [SubscriptionController::class, 'getUserActiveSubscription']);
        Route::post('subscriptions/{id}/mark-paid', [SubscriptionController::class, 'markAsPaid']);
        Route::post('subscriptions/{id}/cancel', [SubscriptionController::class, 'cancel']);
        Route::post('subscriptions/{id}/renew', [SubscriptionController::class, 'renew']);
        Route::get('subscriptions-stats', [SubscriptionController::class, 'getStats']);
        Route::get('expiring-subscriptions', [SubscriptionController::class, 'getExpiringSubscriptions']);
    });

    Route::get('setting', [OwnerApiController::class,'allSetting']);
    Route::post('store', [OwnerApiController::class,'storeParkingOwner']);
    Route::post('login', [OwnerApiController::class,'login']);
    Route::post('forgot', [OwnerApiController::class,'forgotPassword']);
    Route::get('facilities', [OwnerApiController::class,'displayFacilities']);

    // unused
    // Route::put('zone/{id}/update',[OwnerApiController::class,'updateSpaceZone']);
    // Route::post('zone',[OwnerApiController::class,'storeSpaceZone']);
    // Route::delete('zone/{id}', [OwnerApiController::class,'deleteSpaceZone']);
    // Route::get('booking/{id}', [OwnerApiController::class,'ownerShow']);
    // Route::get('review/{id}',[OwnerApiController::class,'spaceReview']);
    // Route::get('zone/{id}/space', [OwnerApiController::class,'zoneForSpace']);
    // Route::get('membership/{id}/buy',[OwnerApiController::class,'purchaseMembership']);
    // Route::put('slot/{id}/update',[OwnerApiController::class,'updateSpaceSlot']);
    // Route::delete('slot/{id}', [OwnerApiController::class,'deleteSpaceSlot']);
    // Route::put('booking/{id}/update', [OwnerApiController::class,'updateParkingBooking']);
    // Route::get('vehicleType', [OwnerApiController::class,'displayVehicleType']);
});

// Admin routes
Route::group(['prefix' => 'admin', 'middleware' => ['auth:adminApi']], function () {
    Route::apiResource('maintenance-tasks', \App\Http\Controllers\Api\MaintenanceTaskController::class);
    Route::apiResource('equipment', \App\Http\Controllers\Api\EquipmentController::class);
    Route::apiResource('maintenance-tasks.logs', \App\Http\Controllers\Api\MaintenanceLogController::class);
    // ...other admin routes
});

// Site Engineer routes

    // ...other site engineer routes
Route::group(['prefix' => 'it-engineer'], function () {
    Route::group(['middleware' => ['auth:api']], function () {
        Route::apiResource('maintenance-tasks.logs', \App\Http\Controllers\Api\MaintenanceLogController::class);
    });
    Route::get('setting', [UserApiController::class,'allSetting']);
    Route::post('forgot', [UserApiController::class,'forgotPassword']);
    Route::post('store', [UserApiController::class,'storeUser']);
    Route::post('reqForOTP', [UserApiController::class,'reqForOTP']);
    Route::post('verifyMe', [UserApiController::class,'verifyMe']);
    Route::post('login', [UserApiController::class,'login']);
    Route::post('space', [UserApiController::class,'getNearByParking']);
    Route::post('space/{id}',[UserApiController::class,'getNearByParkingSingle']);
    Route::post('space/{id}/zone', [UserApiController::class,'getParkingZone']);
    Route::get('pp', [UserApiController::class,'ppApi']);
    Route::get('/time-policy', [UserApiController::class, 'getTimePolicy']);
});

Route::group(['prefix' => 'guard'], function () {
    Route::post('login', [GuardApiController::class,'login']);
    Route::post('forgot', [GuardApiController::class,'guardForgotPassword']);
    Route::post('/update-password', [GuardApiController::class, 'updatePassword']);
    Route::post('/create-guard', [GuardApiController::class, 'createGuardUser']);
    Route::group(['middleware' => ['auth:guardApi']], function () 
    {
        Route::get('space/{id}', [GuardApiController::class,'showParkingSpace']);
        Route::get('profile', function (Request $request) {
            return $request->user();
        });
        Route::post('profile/update', [GuardApiController::class,'profileUpdate']);
        Route::post('profile/update/password', [GuardApiController::class,'passwordUpdate']);

        Route::get('review/{id}', [GuardApiController::class,'spaceReview']);
        Route::get('transaction/{id}/{type}', [GuardApiController::class,'transactionAllInOne']);
        Route::post('transaction/{id}/custom', [GuardApiController::class,'transactionCustom']);
        Route::get('booking/{id}', [GuardApiController::class,'ownerShow']);
        Route::get('booking/scanner/{order}', [GuardApiController::class,'ownerShowScanner']);
        Route::put('booking/{id}/update',[GuardApiController::class,'updateParkingBooking']);
        Route::get('space/{id}/live', [GuardApiController::class,'liveSlotLocation']);
        Route::post('images', [GuardApiController::class,'storeParkingImage']);
        Route::get('images/{id}/space', [GuardApiController::class,'displayParkingImages']);
        Route::delete('images/{id}', [GuardApiController::class,'destroyParkingImage']);
        Route::post('profile/picture/update', [GuardApiController::class,'profilePictureUpdate']);
        Route::post('change-status',[GuardApiController::class,'changeStatus']);

        Route::prefix('offense-types')->group(function () {
            Route::get('/', [OffenseTypeApiController::class, 'index']);       // List all offense types
            Route::post('/', [OffenseTypeApiController::class, 'store']);      // Create new offense type
            Route::get('{id}', [OffenseTypeApiController::class, 'show']);     // Get offense type by ID
            Route::put('{id}', [OffenseTypeApiController::class, 'update']);   // Update offense type
            Route::delete('{id}', [OffenseTypeApiController::class, 'destroy']); // Delete offense type
        });
        Route::prefix('offense-logs')->group(function () {
            Route::get('/', [OffenseLogApiController::class, 'index']);
            Route::post('/', [OffenseLogApiController::class, 'store']);
            Route::get('{id}', [OffenseLogApiController::class, 'show']);
            Route::put('{id}', [OffenseLogApiController::class, 'update']);
            Route::delete('{id}', [OffenseLogApiController::class, 'destroy']);
        });
    });
    Route::get('setting', [GuardApiController::class,'allSetting']);
});


Route::group(['prefix' => 'user'], function () {
    Route::group(['middleware' => ['auth:userApi']], function () {
        Route::get('vehicles', [UserVehicleController::class,'getVehicles']);
        Route::post('vehicle/{id}', [UserVehicleController::class,'updateVehicle']);
        Route::post('addvehicle', [UserVehicleController::class,'addVehicle']);
        Route::post('deletevehicle/{id}', [UserVehicleController::class,'deleteVehicle']);
        Route::post('booking', [UserApiController::class,'storeParkingBooking']);
        Route::get('booking/cancel/{id}', [UserApiController::class,'bookingCancel']);
        Route::post('review', [UserApiController::class,'storeReview']);
        Route::get('booking/{id}', [UserApiController::class,'showParkingBooking']);
        Route::get('booking', [UserApiController::class,'displayParkingBooking']);
        Route::get('profile', function (Request $request) {
            return $request->user();
        });
        Route::post('profile/update', [UserApiController::class,'profileUpdate']);
        Route::post('profile/picture/update',[UserApiController::class,'profilePictureUpdate']);
        Route::get('delete-account', [UserApiController::class,'deleteAccount']);
        Route::get('setting/{owner_id}', [UserApiController::class,'settingShow']);
        Route::post('/get-space-zones', [ParkingSpaceDetailController::class, 'getZonesBySpaceId']);
        Route::post('/get-slots', [ParkingSpaceDetailController::class, 'getSlotsByZoneIdSpaceId']);
        Route::post('/calculate-price', [UserApiController::class, 'calculatePrice']);
        Route::post('/get-plans', [UserApiController::class, 'getMembershipPlans']);
        Route::post('/billing-plan', [UserApiController::class, 'billingPlan']);
        Route::post('/userplan', [UserApiController::class, 'membershipByUser']);
        // PostPaymentHook
        Route::post('/android-payment', [PosPaymentHookController::class, 'storeAndroid']);
        Route::get('/check-payment-status', [PosPaymentHookController::class, 'checkPaymentStatus']);
    
        Route::get('/fetch-occupancy', [ParkomateController::class, 'fetchOccupancy']);
        Route::get('/occupancy/summary', [ParkomateController::class, 'fetchOccupancySummary']);
    
        // Subscription Routes
        Route::apiResource('subscriptions', SubscriptionController::class);

        // Additional subscription routes
        Route::get('users/{userId}/subscriptions', [SubscriptionController::class, 'getUserSubscriptions']);
        Route::get('users/{userId}/active-subscription', [SubscriptionController::class, 'getUserActiveSubscription']);
        Route::post('subscriptions/{id}/mark-paid', [SubscriptionController::class, 'markAsPaid']);
        Route::post('subscriptions/{id}/cancel', [SubscriptionController::class, 'cancel']);
        Route::post('subscriptions/{id}/renew', [SubscriptionController::class, 'renew']);
        Route::get('subscriptions-stats', [SubscriptionController::class, 'getStats']);
        Route::get('expiring-subscriptions', [SubscriptionController::class, 'getExpiringSubscriptions']);
    });
    Route::get('setting', [UserApiController::class,'allSetting']);
    Route::post('forgot', [UserApiController::class,'forgotPassword']);
    Route::post('store', [UserApiController::class,'storeUser']);
    Route::post('reqForOTP', [UserApiController::class,'reqForOTP']);
    Route::post('verifyMe', [UserApiController::class,'verifyMe']);
    Route::post('login', [UserApiController::class,'login']);
    Route::post('space', [UserApiController::class,'getNearByParking']);
    Route::post('space/{id}',[UserApiController::class,'getNearByParkingSingle']);
    Route::post('space/{id}/zone', [UserApiController::class,'getParkingZone']);
    Route::get('pp', [UserApiController::class,'ppApi']);
    Route::get('/time-policy', [UserApiController::class, 'getTimePolicy']);
    
    // unused
    // Route::get('facilities', [UserApiController::class,'displayFacilities']);
    Route::get('vehicleType', [UserApiController::class,'displayVehicleType']);
});
Route::post('/user/mosambee-payment', [PosPaymentHookController::class, 'storeMosambee'])
    ->middleware('verify.mosambee.token');


// Sync API endpoints on PRODUCTION server
Route::prefix('sync')->middleware('auth:api')->group(function () {

    // PRODUCTION → CLIENTS: Get bookings from production (for clients to sync)
    Route::get('/bookings', function (Request $request) {
        try {
            $lastSync = $request->input('last_sync');
            $deviceId = $request->input('device_id');

            Log::info("🔄 Sync request received", [
                'device_id' => $deviceId,
                'last_sync' => $lastSync
            ]);

            $query = ParkingBooking::query();

            // Handle first-time sync or normal sync
            if ($lastSync && $lastSync !== '1970-01-01T00:00:00.000000Z') {
                // Parse last_sync and format as Y-m-d H:i:s for DB comparison
                $parsed = Carbon::parse($lastSync)->format('Y-m-d H:i:s');
                Log::info("📅 Applying last_sync filter (DB format)", ['parsed_last_sync' => $parsed]);

                $query->where('updated_at', '>', $parsed);
            } else {
                Log::info("📅 First-time sync → returning all records");
            }

            $bookings = $query->orderBy('updated_at', 'asc')
                ->limit(100)
                ->get();

            $count = $bookings->count();
            $maxUpdatedAt = $count > 0 ? $bookings->max('updated_at') : null;

            Log::info("📦 Sync query results", [
                'records_found' => $count,
                'max_updated_at' => $maxUpdatedAt
            ]);

            // Ensure all bookings have server_id
            foreach ($bookings as $booking) {
                if (!$booking->server_id) {
                    $booking->server_id = (string) Str::uuid();
                    $booking->save();
                    Log::warning("⚠️ Added missing server_id to booking", ['id' => $booking->id]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $bookings,
                'has_more' => $count >= 100,
                'last_sync' => now()->format('Y-m-d H:i:s') // return last_sync in DB datetime format
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Sync bookings GET error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });


    // CLIENTS → PRODUCTION: Receive bookings from clients
    Route::post('/bookings', function (Request $request) {
        try {
            $payload = $request->all();

            // Assign a unique server_id if missing
            if (empty($payload['server_id'])) {
                $payload['server_id'] = (string) Str::uuid();
            }

            // Check if booking already exists by server_id
            $booking = ParkingBooking::where('server_id', $payload['server_id'])->first();

            if ($booking) {
                // Update existing booking - server data wins in conflicts
                $booking->update([
                    'order_no' => $payload['order_no'],
                    'user_id' => $payload['user_id'],
                    'owner_id' => $payload['owner_id'],
                    'space_id' => $payload['space_id'],
                    'vehicle_id' => $payload['vehicle_id'],
                    'payment_type' => $payload['payment_type'],
                    'payment_status' => $payload['payment_status'],
                    'status' => $payload['status'],
                    'arriving_time' => $payload['arriving_time'],
                    'leaving_time' => $payload['leaving_time'],
                    'total_amount' => $payload['total_amount'],
                    'tax' => $payload['tax'],
                    'base_price' => $payload['base_price'],
                    'discount' => $payload['discount'],
                    'payment_token' => $payload['payment_token'],
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                // Create new booking
                $booking = ParkingBooking::create([
                    'server_id' => $payload['server_id'],
                    'order_no' => $payload['order_no'],
                    'user_id' => $payload['user_id'],
                    'owner_id' => $payload['owner_id'],
                    'space_id' => $payload['space_id'],
                    'vehicle_id' => $payload['vehicle_id'],
                    'payment_type' => $payload['payment_type'],
                    'payment_status' => $payload['payment_status'],
                    'status' => $payload['status'],
                    'arriving_time' => $payload['arriving_time'],
                    'leaving_time' => $payload['leaving_time'],
                    'total_amount' => $payload['total_amount'],
                    'tax' => $payload['tax'],
                    'base_price' => $payload['base_price'],
                    'discount' => $payload['discount'],
                    'payment_token' => $payload['payment_token'],
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'created_at' => $payload['created_at'] ?? now(),
                    'updated_at' => $payload['updated_at'] ?? now()
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $booking->id,
                'server_id' => $booking->server_id,
                'message' => 'Booking synced successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Sync booking POST error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // PRODUCTION → CLIENTS: Get subscriptions from production (for clients to sync)
    Route::get('/memberships', function (Request $request) {
        try {
            $lastSync = $request->input('last_sync');
            $deviceId = $request->input('device_id');

            Log::info("🔄 Subscriptions sync request received", [
                'device_id' => $deviceId,
                'last_sync' => $lastSync
            ]);

            $query = \App\Models\Subscription::query();

            // Handle first-time sync or normal sync
            if ($lastSync && $lastSync !== '1970-01-01T00:00:00.000000Z') {
                // Parse last_sync and format as Y-m-d H:i:s for DB comparison
                $parsed = Carbon::parse($lastSync)->format('Y-m-d H:i:s');
                Log::info("📅 Applying last_sync filter for subscriptions", ['parsed_last_sync' => $parsed]);

                $query->where('updated_at', '>', $parsed);
            } else {
                Log::info("📅 First-time subscriptions sync → returning all records");
            }

            $subscriptions = $query->orderBy('updated_at', 'asc')
                ->limit(100)
                ->get();

            $count = $subscriptions->count();
            $maxUpdatedAt = $count > 0 ? $subscriptions->max('updated_at') : null;

            Log::info("📦 Subscriptions sync query results", [
                'records_found' => $count,
                'max_updated_at' => $maxUpdatedAt
            ]);

            // Ensure all subscriptions have server_id
            foreach ($subscriptions as $subscription) {
                if (!$subscription->server_id) {
                    $subscription->server_id = (string) Str::uuid();
                    $subscription->save();
                    Log::warning("⚠️ Added missing server_id to subscription", ['id' => $subscription->id]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $subscriptions,
                'has_more' => $count >= 100,
                'last_sync' => now()->format('Y-m-d H:i:s')
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Sync subscriptions GET error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // CLIENTS → PRODUCTION: Receive subscriptions from clients
    Route::post('/memberships', function (Request $request) {
        try {
            $payload = $request->all();

            // Assign a unique server_id if missing
            if (empty($payload['server_id'])) {
                $payload['server_id'] = (string) Str::uuid();
            }

            // Check if booking already exists by server_id
            $subscription = \App\Models\Subscription::where('server_id', $payload['server_id'])->first();
            
            if ($subscription) {

                $updateData = [
                    'user_id' => $payload['user_id'],
                    'membership_plan_id' => $payload['membership_plan_id'],
                    'start_date' => $payload['start_date'],
                    'end_date' => $payload['end_date'],
                    'status' => $payload['status'],
                    'payment_status' => $payload['payment_status'],
                    'payment_method' => $payload['payment_method'],
                    'transaction_id' => $payload['transaction_id'] ?? $subscription->transaction_id,
                    'paid_amount' => $payload['paid_amount'],
                    'notes' => $payload['notes'] ?? $subscription->notes,
                    'auto_renew' => $payload['auto_renew'],
                    'server_id' => $payload['server_id'], // Update server_id
                    'local_id' => $payload['local_id'] ?? $subscription->local_id, // Update local_id
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'updated_at' => now()
                ];
                
                $subscription->update($updateData);

            } else {

                $subscription = \App\Models\Subscription::create([
                    'server_id' => $payload['server_id'],
                    'local_id' => $payload['local_id'] ?? null,
                    'user_id' => $payload['user_id'],
                    'membership_plan_id' => $payload['membership_plan_id'],
                    'start_date' => $payload['start_date'],
                    'end_date' => $payload['end_date'],
                    'status' => $payload['status'],
                    'payment_status' => $payload['payment_status'],
                    'payment_method' => $payload['payment_method'],
                    'transaction_id' => $payload['transaction_id'],
                    'paid_amount' => $payload['paid_amount'],
                    'notes' => $payload['notes'],
                    'auto_renew' => $payload['auto_renew'],
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'created_at' => $payload['created_at'] ?? now(),
                    'updated_at' => $payload['updated_at'] ?? now()
                ]);
                
                Log::info("✅ Created NEW subscription", [
                    'new_subscription_id' => $subscription->id
                ]);
            }

            Log::info("🎯 Subscription sync completed", [
                'subscription_id' => $subscription->id,
                'server_id' => $subscription->server_id,
                'action' => $subscription->wasRecentlyCreated ? 'created' : 'updated',
                'found_by_method' => $searchMethod
            ]);

            return response()->json([
                'success' => true,
                'id' => $subscription->id,
                'server_id' => $subscription->server_id,
                'message' => 'Subscription synced successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Sync subscription POST error: ' . $e->getMessage(), [
                'payload' => $request->except(['notes']) // Exclude large fields for cleaner logs
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });


    // PRODUCTION → CLIENTS: Get transactions from production (for clients to sync)
    Route::get('/transactions', function (Request $request) {
        try {
            $lastSync = $request->input('last_sync');
            $deviceId = $request->input('device_id');

            Log::info("🔄 Transactions sync request received", [
                'device_id' => $deviceId,
                'last_sync' => $lastSync
            ]);

            $query = \App\Models\Transaction::query();

            // Handle first-time sync or normal sync
            if ($lastSync && $lastSync !== '1970-01-01T00:00:00.000000Z') {
                // Parse last_sync and format as Y-m-d H:i:s for DB comparison
                $parsed = Carbon::parse($lastSync)->format('Y-m-d H:i:s');
                Log::info("📅 Applying last_sync filter for transactions", ['parsed_last_sync' => $parsed]);

                $query->where('updated_at', '>', $parsed);
            } else {
                Log::info("📅 First-time transactions sync → returning all records");
            }

            $transactions = $query->orderBy('updated_at', 'asc')
                ->limit(100)
                ->get();

            $count = $transactions->count();
            $maxUpdatedAt = $count > 0 ? $transactions->max('updated_at') : null;

            Log::info("📦 Transactions sync query results", [
                'records_found' => $count,
                'max_updated_at' => $maxUpdatedAt
            ]);

            // Ensure all transactions have server_id
            foreach ($transactions as $transaction) {
                if (!$transaction->server_id) {
                    $transaction->server_id = (string) Str::uuid();
                    $transaction->save();
                    Log::warning("⚠️ Added missing server_id to transaction", ['id' => $transaction->id]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $transactions,
                'has_more' => $count >= 100,
                'last_sync' => now()->format('Y-m-d H:i:s')
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Sync transactions GET error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // CLIENTS → PRODUCTION: Receive transactions from clients
    Route::post('/transactions', function (Request $request) {
        try {
            $payload = $request->all();

            // Assign a unique server_id if missing
            if (empty($payload['server_id'])) {
                $payload['server_id'] = (string) Str::uuid();
            }

            // Check if transaction already exists by server_id
            $transaction = \App\Models\Transaction::where('server_id', $payload['server_id'])->first();

            if ($transaction) {
                // Update existing transaction - server data wins in conflicts
                $transaction->update([
                    'user_id' => $payload['user_id'],
                    'local_id' => $payload['local_id'] ?? null,
                    'parking_space_id' => $payload['parking_space_id'],
                    'vehicle_id' => $payload['vehicle_id'],
                    'in_time' => $payload['in_time'],
                    'out_time' => $payload['out_time'],
                    'vehicle_number' => $payload['vehicle_number'],
                    'actual_amount' => $payload['actual_amount'],
                    'collected_amount' => $payload['collected_amount'],
                    'transaction_date' => $payload['transaction_date'],
                    'status' => $payload['status'],
                    'msg_id' => $payload['msg_id'],
                    'org_id' => $payload['org_id'],
                    'txn_id' => $payload['txn_id'],
                    'type' => $payload['type'],
                    'request_timestamp' => $payload['request_timestamp'],
                    'response_timestamp' => $payload['response_timestamp'],
                    'request_payload' => $payload['request_payload'],
                    'response_payload' => $payload['response_payload'],
                    'tag_id' => $payload['tag_id'],
                    'approval_num' => $payload['approval_num'],
                    'fare_type' => $payload['fare_type'],
                    'payment_mode' => $payload['payment_mode'],
                    'plaza_id' => $payload['plaza_id'],
                    'lane_id' => $payload['lane_id'],
                    'resp_code' => $payload['resp_code'],
                    'bank_reference' => $payload['bank_reference'],
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                // Create new transaction
                $transaction = \App\Models\Transaction::create([
                    'server_id' => $payload['server_id'],
                    'local_id' => $payload['local_id'] ?? null,
                    'user_id' => $payload['user_id'],
                    'parking_space_id' => $payload['parking_space_id'],
                    'vehicle_id' => $payload['vehicle_id'],
                    'in_time' => $payload['in_time'],
                    'out_time' => $payload['out_time'],
                    'vehicle_number' => $payload['vehicle_number'],
                    'actual_amount' => $payload['actual_amount'],
                    'collected_amount' => $payload['collected_amount'],
                    'transaction_date' => $payload['transaction_date'],
                    'status' => $payload['status'],
                    'msg_id' => $payload['msg_id'],
                    'org_id' => $payload['org_id'],
                    'txn_id' => $payload['txn_id'],
                    'type' => $payload['type'],
                    'request_timestamp' => $payload['request_timestamp'],
                    'response_timestamp' => $payload['response_timestamp'],
                    'request_payload' => $payload['request_payload'],
                    'response_payload' => $payload['response_payload'],
                    'tag_id' => $payload['tag_id'],
                    'approval_num' => $payload['approval_num'],
                    'fare_type' => $payload['fare_type'],
                    'payment_mode' => $payload['payment_mode'],
                    'plaza_id' => $payload['plaza_id'],
                    'lane_id' => $payload['lane_id'],
                    'resp_code' => $payload['resp_code'],
                    'bank_reference' => $payload['bank_reference'],
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'created_at' => $payload['created_at'] ?? now(),
                    'updated_at' => $payload['updated_at'] ?? now()
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $transaction->id,
                'server_id' => $transaction->server_id,
                'message' => 'Transaction synced successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Sync transaction POST error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // ========== USERS SYNC ROUTES ========== //

    // PRODUCTION → CLIENTS: Get users from production (for clients to sync)
    Route::get('/users', function (Request $request) {
        try {
            $lastSync = $request->input('last_sync');
            $deviceId = $request->input('device_id');

            Log::info("🔄 Users sync request received", [
                'device_id' => $deviceId,
                'last_sync' => $lastSync
            ]);

            $query = \App\User::query();

            // Handle first-time sync or normal sync
            if ($lastSync && $lastSync !== '1970-01-01T00:00:00.000000Z') {
                // Parse last_sync and format as Y-m-d H:i:s for DB comparison
                $parsed = Carbon::parse($lastSync)->format('Y-m-d H:i:s');
                Log::info("📅 Applying last_sync filter for users", ['parsed_last_sync' => $parsed]);

                $query->where('updated_at', '>', $parsed);
            } else {
                Log::info("📅 First-time users sync → returning all records");
            }

            $users = $query->orderBy('updated_at', 'asc')
                ->limit(100)
                ->get();

            $count = $users->count();
            $maxUpdatedAt = $count > 0 ? $users->max('updated_at') : null;

            Log::info("📦 Users sync query results", [
                'records_found' => $count,
                'max_updated_at' => $maxUpdatedAt
            ]);

            // Ensure all users have server_id
            foreach ($users as $user) {
                if (!$user->server_id) {
                    $user->server_id = (string) Str::uuid();
                    $user->save();
                    Log::warning("⚠️ Added missing server_id to user", ['id' => $user->id]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $users,
                'has_more' => $count >= 100,
                'last_sync' => now()->format('Y-m-d H:i:s')
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Sync users GET error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // CLIENTS → PRODUCTION: Receive users from clients
    Route::post('/users', function (Request $request) {
        try {
            $payload = $request->all();

            // Assign a unique server_id if missing
            if (empty($payload['server_id'])) {
                $payload['server_id'] = (string) Str::uuid();
            }

            // Check if user already exists by server_id
            $user = \App\User::where('server_id', $payload['server_id'])->first();

            if (!$user) {
                // Also check by email or phone to avoid duplicates
                $user = \App\User::where('email', $payload['email'])
                    ->orWhere('phone_no', $payload['phone_no'])
                    ->first();
            }

            if ($user) {
                // Update existing user - server data wins in conflicts
                $user->update([
                    'name' => $payload['name'],
                    'email' => $payload['email'],
                    'phone_no' => $payload['phone_no'],
                    'role_type' => $payload['role_type'],
                    'verified' => $payload['verified'] ?? false,
                    'email_verified' => $payload['email_verified'] ?? false,
                    'status' => $payload['status'] ?? 'active',
                    'image' => $payload['image'] ?? null,
                    'device_token' => $payload['device_token'] ?? null,
                    'local_id' => $payload['local_id'] ?? null,
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                // Create new user - generate a temporary password for sync-created users
                $user = \App\User::create([
                    'server_id' => $payload['server_id'],
                    'local_id' => $payload['local_id'] ?? null,
                    'name' => $payload['name'],
                    'email' => $payload['email'],
                    'phone_no' => $payload['phone_no'],
                    'password' => Hash::make($payload['password'] ?? 'temporary_password_' . time()),
                    'role_type' => $payload['role_type'] ?? 'customer',
                    'verified' => $payload['verified'] ?? false,
                    'email_verified' => $payload['email_verified'] ?? false,
                    'status' => $payload['status'] ?? 'active',
                    'image' => $payload['image'] ?? null,
                    'device_token' => $payload['device_token'] ?? null,
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'created_at' => $payload['created_at'] ?? now(),
                    'updated_at' => $payload['updated_at'] ?? now()
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $user->id,
                'server_id' => $user->server_id,
                'message' => 'User synced successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Sync user POST error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // ========== USER VEHICLES SYNC ROUTES ========== //

    // PRODUCTION → CLIENTS: Get user vehicles from production (for clients to sync)
    Route::get('/user-vehicles', function (Request $request) {
        try {
            $lastSync = $request->input('last_sync');
            $deviceId = $request->input('device_id');

            Log::info("🔄 User vehicles sync request received", [
                'device_id' => $deviceId,
                'last_sync' => $lastSync
            ]);

            $query = \App\UserVehicle::query();

            // Handle first-time sync or normal sync
            if ($lastSync && $lastSync !== '1970-01-01T00:00:00.000000Z') {
                // Parse last_sync and format as Y-m-d H:i:s for DB comparison
                $parsed = Carbon::parse($lastSync)->format('Y-m-d H:i:s');
                Log::info("📅 Applying last_sync filter for user vehicles", ['parsed_last_sync' => $parsed]);

                $query->where('updated_at', '>', $parsed);
            } else {
                Log::info("📅 First-time user vehicles sync → returning all records");
            }

            $userVehicles = $query->with(['user', 'vehicleType'])
                ->orderBy('updated_at', 'asc')
                ->limit(100)
                ->get();

            $count = $userVehicles->count();
            $maxUpdatedAt = $count > 0 ? $userVehicles->max('updated_at') : null;

            Log::info("📦 User vehicles sync query results", [
                'records_found' => $count,
                'max_updated_at' => $maxUpdatedAt
            ]);

            // Ensure all user vehicles have server_id
            foreach ($userVehicles as $vehicle) {
                if (!$vehicle->server_id) {
                    $vehicle->server_id = (string) Str::uuid();
                    $vehicle->save();
                    Log::warning("⚠️ Added missing server_id to user vehicle", ['id' => $vehicle->id]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $userVehicles,
                'has_more' => $count >= 100,
                'last_sync' => now()->format('Y-m-d H:i:s')
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Sync user vehicles GET error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // CLIENTS → PRODUCTION: Receive user vehicles from clients
    Route::post('/user-vehicles', function (Request $request) {
        try {
            $payload = $request->all();

            // Assign a unique server_id if missing
            if (empty($payload['server_id'])) {
                $payload['server_id'] = (string) Str::uuid();
            }

            // Check if user vehicle already exists by server_id
            $userVehicle = \App\UserVehicle::where('server_id', $payload['server_id'])->first();

            if (!$userVehicle) {
                // Also check by vehicle number and user_id to avoid duplicates
                $userVehicle = \App\UserVehicle::where('vehicle_no', $payload['vehicle_no'])
                    ->where('user_id', $payload['user_id'])
                    ->first();
            }

            if ($userVehicle) {
                // Update existing user vehicle - server data wins in conflicts
                $userVehicle->update([
                    'user_id' => $payload['user_id'],
                    'local_id' => $payload['local_id'] ?? null,
                    'brand' => $payload['brand'],
                    'model' => $payload['model'],
                    'vehicle_no' => $payload['vehicle_no'],
                    'default_vehicle' => $payload['default_vehicle'] ?? false,
                    'vehicle_type_id' => $payload['vehicle_type_id'],
                    'rc' => $payload['rc'] ?? null,
                    'color' => $payload['color'] ?? null,
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'updated_at' => now()
                ]);

                // Handle default vehicle logic
                if ($userVehicle->default_vehicle) {
                    \App\UserVehicle::where('user_id', $payload['user_id'])
                        ->where('id', '!=', $userVehicle->id)
                        ->update(['default_vehicle' => false]);
                }
            } else {
                // Create new user vehicle
                $userVehicle = \App\UserVehicle::create([
                    'server_id' => $payload['server_id'],
                    'local_id' => $payload['local_id'] ?? null,
                    'user_id' => $payload['user_id'],
                    'brand' => $payload['brand'],
                    'model' => $payload['model'],
                    'vehicle_no' => $payload['vehicle_no'],
                    'default_vehicle' => $payload['default_vehicle'] ?? false,
                    'vehicle_type_id' => $payload['vehicle_type_id'],
                    'rc' => $payload['rc'] ?? null,
                    'color' => $payload['color'] ?? null,
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'created_at' => $payload['created_at'] ?? now(),
                    'updated_at' => $payload['updated_at'] ?? now()
                ]);

                // Handle default vehicle logic for new vehicle
                if ($userVehicle->default_vehicle) {
                    \App\UserVehicle::where('user_id', $payload['user_id'])
                        ->where('id', '!=', $userVehicle->id)
                        ->update(['default_vehicle' => false]);
                }
            }

            return response()->json([
                'success' => true,
                'id' => $userVehicle->id,
                'server_id' => $userVehicle->server_id,
                'message' => 'User vehicle synced successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Sync user vehicle POST error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // ========== PARKING SPACES SYNC ROUTES ========== //

    // PRODUCTION → CLIENTS: Get parking spaces from production (for clients to sync)
    Route::get('/parking-spaces', function (Request $request) {
        try {
            $lastSync = $request->input('last_sync');
            $deviceId = $request->input('device_id');

            Log::info("🔄 Parking spaces sync request received", [
                'device_id' => $deviceId,
                'last_sync' => $lastSync
            ]);

            $query = \App\ParkingSpace::query();

            // Handle first-time sync or normal sync
            if ($lastSync && $lastSync !== '1970-01-01T00:00:00.000000Z') {
                // Parse last_sync and format as Y-m-d H:i:s for DB comparison
                $parsed = Carbon::parse($lastSync)->format('Y-m-d H:i:s');
                Log::info("📅 Applying last_sync filter for parking spaces", ['parsed_last_sync' => $parsed]);

                $query->where('updated_at', '>', $parsed);
            } else {
                Log::info("📅 First-time parking spaces sync → returning all records");
            }

            $parkingSpaces = $query->with(['owner'])
                ->orderBy('updated_at', 'asc')
                ->limit(100)
                ->get();

            $count = $parkingSpaces->count();
            $maxUpdatedAt = $count > 0 ? $parkingSpaces->max('updated_at') : null;

            Log::info("📦 Parking spaces sync query results", [
                'records_found' => $count,
                'max_updated_at' => $maxUpdatedAt
            ]);

            // Ensure all parking spaces have server_id
            foreach ($parkingSpaces as $space) {
                if (!$space->server_id) {
                    $space->server_id = (string) Str::uuid();
                    $space->save();
                    Log::warning("⚠️ Added missing server_id to parking space", ['id' => $space->id]);
                }
            }

            return response()->json([
                'success' => true,
                'data' => $parkingSpaces,
                'has_more' => $count >= 100,
                'last_sync' => now()->format('Y-m-d H:i:s')
            ]);

        } catch (\Exception $e) {
            Log::error('❌ Sync parking spaces GET error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

    // CLIENTS → PRODUCTION: Receive parking spaces from clients
    Route::post('/parking-spaces', function (Request $request) {
        try {
            $payload = $request->all();

            // Assign a unique server_id if missing
            if (empty($payload['server_id'])) {
                $payload['server_id'] = (string) Str::uuid();
            }

            // Check if parking space already exists by server_id
            $parkingSpace = \App\ParkingSpace::where('server_id', $payload['server_id'])->first();

            if (!$parkingSpace) {
                // Also check by title and owner_id to avoid duplicates
                $parkingSpace = \App\ParkingSpace::where('title', $payload['title'])
                    ->where('owner_id', $payload['owner_id'])
                    ->first();
            }

            if ($parkingSpace) {
                // Update existing parking space - server data wins in conflicts
                $parkingSpace->update([
                    'owner_id' => $payload['owner_id'],
                    'local_id' => $payload['local_id'] ?? null,
                    'title' => $payload['title'],
                    'description' => $payload['description'],
                    'address' => $payload['address'],
                    'lat' => $payload['lat'],
                    'lng' => $payload['lng'],
                    'price_par_hour' => $payload['price_par_hour'],
                    'phone_number' => $payload['phone_number'],
                    'vehicle_types' => $payload['vehicle_types'],
                    'facilities' => $payload['facilities'],
                    'available_all_day' => $payload['available_all_day'] ?? false,
                    'offline_payment' => $payload['offline_payment'] ?? false,
                    'verified' => $payload['verified'] ?? false,
                    'status' => $payload['status'] ?? 'active',
                    'open_time' => $payload['open_time'],
                    'close_time' => $payload['close_time'],
                    'imageUri' => $payload['imageUri'] ?? null,
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'updated_at' => now()
                ]);
            } else {
                // Create new parking space
                $parkingSpace = \App\ParkingSpace::create([
                    'server_id' => $payload['server_id'],
                    'local_id' => $payload['local_id'] ?? null,
                    'owner_id' => $payload['owner_id'],
                    'title' => $payload['title'],
                    'description' => $payload['description'],
                    'address' => $payload['address'],
                    'lat' => $payload['lat'],
                    'lng' => $payload['lng'],
                    'price_par_hour' => $payload['price_par_hour'],
                    'phone_number' => $payload['phone_number'],
                    'vehicle_types' => $payload['vehicle_types'],
                    'facilities' => $payload['facilities'],
                    'available_all_day' => $payload['available_all_day'] ?? false,
                    'offline_payment' => $payload['offline_payment'] ?? false,
                    'verified' => $payload['verified'] ?? false,
                    'status' => $payload['status'] ?? 'active',
                    'open_time' => $payload['open_time'],
                    'close_time' => $payload['close_time'],
                    'imageUri' => $payload['imageUri'] ?? null,
                    'sync_status' => 'completed',
                    'last_sync_at' => now(),
                    'created_at' => $payload['created_at'] ?? now(),
                    'updated_at' => $payload['updated_at'] ?? now()
                ]);
            }

            return response()->json([
                'success' => true,
                'id' => $parkingSpace->id,
                'server_id' => $parkingSpace->server_id,
                'message' => 'Parking space synced successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Sync parking space POST error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    });

});

// Existing sync routes (for both local and production)
// Route::prefix('sync')->group(function () {
//     // Manual sync operations
//     Route::post('/manual', [ParkingSyncApiController::class, 'manualSync']);
//     Route::get('/status', [ParkingSyncApiController::class, 'checkSyncStatus']);
//     Route::post('/force', [ParkingSyncApiController::class, 'forceSync']);
    
//     // Offline operations
//     Route::post('/offline-booking', [ParkingSyncApiController::class, 'forceLocalUpdate']);
//     Route::get('/pending-records', [ParkingSyncApiController::class, 'getPendingRecords']);
//     Route::post('/retry-record/{id}', [ParkingSyncApiController::class, 'retryRecord']);
    
//     // Webhook for server to push updates to local
//     Route::post('/webhook', [ParkingSyncApiController::class, 'handleWebhook']);
// });

Route::prefix('sync')->group(function () {
    // Sync operations
    Route::post('/manual', [ParkingSyncApiController::class, 'manualSync']);
    Route::get('/status', [ParkingSyncApiController::class, 'checkSyncStatus']);
    Route::get('/stats', [ParkingSyncApiController::class, 'getSyncStats']);
    Route::post('/force', [ParkingSyncApiController::class, 'forceSync']);
    Route::post('/clear-cache', [ParkingSyncApiController::class, 'clearCache']);
    
    // Offline creation endpoints - Original
    Route::post('/offline/booking', [ParkingSyncApiController::class, 'forceLocalBooking']);
    Route::post('/offline/membership', [ParkingSyncApiController::class, 'forceLocalMembership']);
    Route::post('/offline/transaction', [ParkingSyncApiController::class, 'forceLocalTransaction']);
    
    // Offline creation endpoints - New models
    Route::post('/offline/user', [ParkingSyncApiController::class, 'forceLocalUser']);
    Route::post('/offline/user-vehicle', [ParkingSyncApiController::class, 'forceLocalUserVehicle']);
    Route::post('/offline/parking-space', [ParkingSyncApiController::class, 'forceLocalParkingSpace']);
    
    // Pending records
    Route::get('/pending-records', [ParkingSyncApiController::class, 'getPendingRecords']);
    Route::get('/pending/{type}', [ParkingSyncApiController::class, 'getPendingRecords']);
    
    // Retry endpoints
    Route::post('/retry/{type}/{id}', [ParkingSyncApiController::class, 'retryRecord']);
    Route::post('/retry/bulk', [ParkingSyncApiController::class, 'bulkRetry']);
    
    // Webhook
    Route::post('/webhook', [ParkingSyncApiController::class, 'handleWebhook']);
});

// Health check endpoint
Route::get('/health', function () {
    return response()->json(['status' => 'ok', 'timestamp' => now()]);
});

// Route::prefix('parking')->group(function () {
//     // Health and version checks
//     Route::get('health', [TollPlazaController::class, 'checkHealth']);
//     Route::get('version', [TollPlazaController::class, 'getVersion']);
//     Route::get('system-status', [TollPlazaController::class, 'systemStatus']);
    
//     // Time synchronization
//     Route::get('time-status', [TollPlazaController::class, 'timeStatus']);
//     Route::post('sync-time', [TollPlazaController::class, 'syncTime']);
    
//     // Tag operations
//     Route::post('tag-details', [TollPlazaController::class, 'getTagDetails']);
    
//     // Payment operations
//     Route::post('payment', [TollPlazaController::class, 'processPayment']);
//     Route::post('parking-payment', [TollPlazaController::class, 'processParkingPayment']);
    
//     // Transaction management
//     Route::get('transaction-status', [TollPlazaController::class, 'getTransactionStatus']);
//     Route::post('retry-transaction', [TollPlazaController::class, 'retryTransaction']);

//     Route::post('/entry', [EntryGateController::class, 'processEntry']);
//     Route::post('/exit', [ExitGateController::class, 'processExit']);
// });

Route::prefix('parking')->group(function () {
    // Health and version checks
    Route::get('health', [TollPlazaController::class, 'checkHealth']);
    Route::get('version', [TollPlazaController::class, 'getVersion']);
    Route::get('system-status', [TollPlazaController::class, 'systemStatus']);
    
    // Time synchronization
    Route::get('time-status', [TollPlazaController::class, 'timeStatus']);
    Route::post('sync-time', [TollPlazaController::class, 'syncTime']);
    
    // Tag operations
    Route::post('tag-details', [TollPlazaController::class, 'getTagDetails']);
    
    // Payment operations
    Route::post('payment', [TollPlazaController::class, 'processPayment']);
    Route::post('parking-payment', [TollPlazaController::class, 'processParkingPayment']);
    
    // Transaction management
    Route::get('transaction-status', [TollPlazaController::class, 'getTransactionStatus']);
    Route::post('retry-transaction', [TollPlazaController::class, 'retryTransaction']);

    Route::post('/entry', [EntryGateController::class, 'processEntry']);
    Route::post('/exit', [ExitGateController::class, 'processExit']);
});


// routes/api.php
Route::prefix('barrier')->group(function () {
    Route::get('/discover', [BarrierController::class, 'discover']);
    Route::get('/login-info', [BarrierController::class, 'loginInfo']);
    Route::get('/test-pins', [BarrierController::class, 'testPins']);
    Route::post('/open', [BarrierController::class, 'openBarrier']);
    Route::post('/close', [BarrierController::class, 'closeBarrier']);
    Route::get('/status', [BarrierController::class, 'barrierStatus']);
});