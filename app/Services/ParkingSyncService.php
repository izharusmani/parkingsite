<?php

namespace App\Services;

use App\ParkingBooking;
use App\Models\Subscription;
use App\Models\Transaction;
use App\User;
use App\UserVehicle;
use App\ParkingSpace;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class ParkingSyncService
{
    protected $apiBaseUrl;
    protected $authToken;
    protected $serverToken;

    public function __construct()
    {
        $this->apiBaseUrl = config('services.sync.api_url');
        $this->authToken = $this->getAuthToken();
        $this->serverToken = $this->getServerToken();
        
        Log::info("Sync service initialized. API URL: " . $this->apiBaseUrl);
    }

    private function getAuthToken()
    {
        // This token is for YOUR Laravel app's API (Passport)
        if (Auth::check() && Auth::user()->tokens) {
            return Auth::user()->tokens()->first()->token ?? null;
        }

        $staticApiKey = config('services.sync.api_key', env('SYNC_API_KEY'));
        if ($staticApiKey) {
            return $staticApiKey;
        }

        return $this->getTokenFromDirectLogin();
    }

    private function getServerToken()
    {
        // This token is for the EXTERNAL SERVER API (devpark.fyagroup.com)
        return Cache::remember('server_api_token', 3500, function() {
            $curl = curl_init();

            curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://devpark.fyagroup.com/api/owner/login',
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => 'email=sitemanager%40gmail.com&password=123456&device_token=dsfgdsfg&type=owner',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/x-www-form-urlencoded'
                ),
                // Disable SSL verification to avoid certificate issues
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ));

            $response = curl_exec($curl);
            
            if (curl_errno($curl)) {
                $error = curl_error($curl);
                curl_close($curl);
                throw new \Exception("cURL Error: " . $error);
            }
            
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);
            
            if ($httpCode !== 200) {
                throw new \Exception("Server login failed with HTTP code: " . $httpCode);
            }
            
            $responseData = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \Exception("JSON decode error: " . json_last_error_msg());
            }
            
            if (isset($responseData['success']) && 
                $responseData['success'] === true && 
                isset($responseData['data']['token'])) {
                
                Log::info("✅ Successfully obtained server token");
                return $responseData['data']['token'];
            }
            
            throw new \Exception("Failed to obtain server token from response: " . json_encode($responseData));
        });
    }

    private function getTokenFromDirectLogin()
    {
        $cacheKey = 'api_sync_token';
        
        return Cache::remember($cacheKey, 3600, function() {
            try {
                $email = config('services.sync.email', env('SYNC_EMAIL'));
                $password = config('services.sync.password', env('SYNC_PASSWORD'));
                
                Log::info("Attempting direct login for: " . $email);
                
                $user = User::where('email', $email)->first();
                if (!$user) {
                    throw new \Exception("User not found with email: " . $email);
                }

                if (!Hash::check($password, $user->password)) {
                    throw new \Exception("Invalid password for user: " . $email);
                }

                if ($user->verified != 1) {
                    throw new \Exception("User not verified: " . $email);
                }

                $token = $user->createToken('ParkingSyncService')->accessToken;

                $deviceToken = config('app.device_id', env('DEVICE_ID', gethostname()));
                if ($deviceToken) {
                    $user->device_token = $deviceToken;
                    $user->save();
                }

                return $token;
            } catch (\Exception $e) {
                Log::error('Direct login failed: ' . $e->getMessage());
                throw $e;
            }
        });
    }

    /**
     * Sync all local data to server
     */
    public function syncToServer()
    {
        $results = [
            'bookings' => $this->syncBookingsToServer(),
            'memberships' => $this->syncMembershipsToServer(),
            'transactions' => $this->syncTransactionsToServer(),
            'users' => $this->syncUsersToServer(),
            'user_vehicles' => $this->syncUserVehiclesToServer(),
            'parking_spaces' => $this->syncParkingSpacesToServer(),
        ];

        return $results;
    }

    /**
     * Sync all data from server to local
     */
    public function syncFromServer()
    {
        $results = [
            'bookings' => $this->syncBookingsFromServer(),
            'memberships' => $this->syncMembershipsFromServer(),
            'transactions' => $this->syncTransactionsFromServer(),
            'users' => $this->syncUsersFromServer(),
            'user_vehicles' => $this->syncUserVehiclesFromServer(),
            'parking_spaces' => $this->syncParkingSpacesFromServer(),
        ];

        return $results;
    }

    // ========== TO SERVER SYNC METHODS ========== //

    /**
     * Sync ParkingBooking records to server
     */
    private function syncBookingsToServer()
    {
        try {
            $pendingRecords = ParkingBooking::where('sync_status', ParkingBooking::SYNC_PENDING)
                ->orWhere('sync_status', ParkingBooking::SYNC_FAILED)
                ->where('sync_attempts', '<', 3)
                ->with(['user', 'space', 'vehicle'])
                ->get();

            $successCount = 0;
            $failCount = 0;
            $validationIssues = [];

            Log::info("🔄 Starting bookings sync to server", [
                'pending_count' => count($pendingRecords)
            ]);

            foreach ($pendingRecords as $record) {
                try {
                    $validationIssues = $this->validateBookingForSync($record);
                    
                    if (!empty($validationIssues)) {
                        Log::warning("⚠️ Skipping booking {$record->id} due to validation issues", [
                            'issues' => $validationIssues
                        ]);
                        continue;
                    }

                    Log::info("🔄 Syncing booking record ID: {$record->id}", [
                        'order_no' => $record->order_no,
                        'user_id' => $record->user_id,
                        'space_id' => $record->space_id
                    ]);

                    $this->pushBookingRecord($record);
                    $successCount++;
                    
                } catch (\Exception $e) {
                    $failCount++;
                    Log::error("❌ Failed to sync booking record {$record->id}: " . $e->getMessage(), [
                        'order_no' => $record->order_no,
                        'sync_attempts' => $record->sync_attempts
                    ]);
                }
            }

            return [
                'success' => true,
                'synced' => $successCount,
                'failed' => $failCount,
                'validation_issues' => count($validationIssues),
                'total' => count($pendingRecords)
            ];
        } catch (\Exception $e) {
            Log::error('💥 Bookings sync to server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync Subscription records to server
     */
    private function syncMembershipsToServer()
    {
        try {
            $pendingRecords = Subscription::where('sync_status', Subscription::SYNC_PENDING)
                ->orWhere('sync_status', Subscription::SYNC_FAILED)
                ->where('sync_attempts', '<', 3)
                ->get();

            $successCount = 0;
            $failCount = 0;

            foreach ($pendingRecords as $record) {
                try {
                    $this->pushMembershipRecord($record);
                    $successCount++;
                } catch (\Exception $e) {
                    $failCount++;
                    Log::error("Failed to sync membership record {$record->id}: " . $e->getMessage());
                }
            }

            return [
                'success' => true,
                'synced' => $successCount,
                'failed' => $failCount,
                'total' => count($pendingRecords)
            ];
        } catch (\Exception $e) {
            Log::error('Memberships sync to server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync Transaction records to server
     */
    private function syncTransactionsToServer()
    {
        try {
            $pendingRecords = Transaction::where('sync_status', Transaction::SYNC_PENDING)
                ->orWhere('sync_status', Transaction::SYNC_FAILED)
                ->where('sync_attempts', '<', 3)
                ->get();

            $successCount = 0;
            $failCount = 0;

            foreach ($pendingRecords as $record) {
                try {
                    $this->pushTransactionRecord($record);
                    $successCount++;
                } catch (\Exception $e) {
                    $failCount++;
                    Log::error("Failed to sync transaction record {$record->id}: " . $e->getMessage());
                }
            }

            return [
                'success' => true,
                'synced' => $successCount,
                'failed' => $failCount,
                'total' => count($pendingRecords)
            ];
        } catch (\Exception $e) {
            Log::error('Transactions sync to server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync User records to server
     */
    private function syncUsersToServer()
    {
        try {
            $pendingRecords = User::where('sync_status', User::SYNC_PENDING)
                ->orWhere('sync_status', User::SYNC_FAILED)
                ->where('sync_attempts', '<', 3)
                ->get();

            $successCount = 0;
            $failCount = 0;

            Log::info("🔄 Starting users sync to server", [
                'pending_count' => count($pendingRecords)
            ]);

            foreach ($pendingRecords as $record) {
                try {
                    $this->pushUserRecord($record);
                    $successCount++;
                } catch (\Exception $e) {
                    $failCount++;
                    Log::error("❌ Failed to sync user record {$record->id}: " . $e->getMessage(), [
                        'email' => $record->email,
                        'sync_attempts' => $record->sync_attempts
                    ]);
                }
            }

            return [
                'success' => true,
                'synced' => $successCount,
                'failed' => $failCount,
                'total' => count($pendingRecords)
            ];
        } catch (\Exception $e) {
            Log::error('💥 Users sync to server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync UserVehicle records to server
     */
    private function syncUserVehiclesToServer()
    {
        try {
            $pendingRecords = UserVehicle::where('sync_status', UserVehicle::SYNC_PENDING)
                ->orWhere('sync_status', UserVehicle::SYNC_FAILED)
                ->where('sync_attempts', '<', 3)
                ->with(['user', 'vehicleType'])
                ->get();

            $successCount = 0;
            $failCount = 0;

            Log::info("🔄 Starting user vehicles sync to server", [
                'pending_count' => count($pendingRecords)
            ]);

            foreach ($pendingRecords as $record) {
                try {
                    $this->pushUserVehicleRecord($record);
                    $successCount++;
                } catch (\Exception $e) {
                    $failCount++;
                    Log::error("❌ Failed to sync user vehicle record {$record->id}: " . $e->getMessage(), [
                        'vehicle_no' => $record->vehicle_no,
                        'sync_attempts' => $record->sync_attempts
                    ]);
                }
            }

            return [
                'success' => true,
                'synced' => $successCount,
                'failed' => $failCount,
                'total' => count($pendingRecords)
            ];
        } catch (\Exception $e) {
            Log::error('💥 User vehicles sync to server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync ParkingSpace records to server
     */
    private function syncParkingSpacesToServer()
    {
        try {
            $pendingRecords = ParkingSpace::where('sync_status', ParkingSpace::SYNC_PENDING)
                ->orWhere('sync_status', ParkingSpace::SYNC_FAILED)
                ->where('sync_attempts', '<', 3)
                ->with(['owner'])
                ->get();

            $successCount = 0;
            $failCount = 0;

            Log::info("🔄 Starting parking spaces sync to server", [
                'pending_count' => count($pendingRecords)
            ]);

            foreach ($pendingRecords as $record) {
                try {
                    $this->pushParkingSpaceRecord($record);
                    $successCount++;
                } catch (\Exception $e) {
                    $failCount++;
                    Log::error("❌ Failed to sync parking space record {$record->id}: " . $e->getMessage(), [
                        'title' => $record->title,
                        'sync_attempts' => $record->sync_attempts
                    ]);
                }
            }

            return [
                'success' => true,
                'synced' => $successCount,
                'failed' => $failCount,
                'total' => count($pendingRecords)
            ];
        } catch (\Exception $e) {
            Log::error('💥 Parking spaces sync to server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // ========== FROM SERVER SYNC METHODS ========== //

    /**
     * Sync bookings from server
     */
    private function syncBookingsFromServer()
    {
        try {
            $lastSync = Cache::get('last_booking_sync', now()->subDays(30));
            $allRecords = [];
            $deviceId = config('app.device_id', gethostname());

            Log::info("🚀 Starting bookings sync from server", [
                'last_sync' => $lastSync ? $lastSync->toDateTimeString() : null,
                'device_id' => $deviceId
            ]);

            $serverToken = $this->getServerToken();
            
            if (!$serverToken) {
                throw new \Exception("Failed to obtain server token");
            }

            do {
                $response = Http::withToken($serverToken)
                    ->withOptions([
                        'verify' => false,
                        'timeout' => 30,
                    ])
                    ->retry(3, 100)
                    ->get($this->apiBaseUrl . '/api/sync/bookings', [
                        'last_sync' => $lastSync ? $lastSync->format('Y-m-d H:i:s') : null,
                        'device_id' => $deviceId
                    ]);

                if ($response->status() === 401) {
                    Log::warning("⚠️ Server authentication failed, refreshing server token");
                    Cache::forget('server_api_token');
                    $serverToken = $this->getServerToken();
                    if (!$serverToken) {
                        throw new \Exception("Failed to refresh server token after 401");
                    }
                    continue;
                }

                if (!$response->successful()) {
                    $errorMsg = 'Server error: ' . $response->status() . ' - ' . $response->body();
                    Log::error($errorMsg);
                    return ['success' => false, 'error' => $errorMsg];
                }

                $data = $response->json();
                $serverRecords = $data['data'] ?? [];
                $allRecords = array_merge($allRecords, $serverRecords);

                // Process and save the records locally
                $this->processServerBookings($serverRecords);

                $lastSync = now();
            } while (!empty($data['has_more']));

            Cache::put('last_booking_sync', $lastSync, 86400);
            Log::info("✅ Bookings sync completed", [
                'total_processed' => count($allRecords),
                'final_last_sync' => $lastSync->toDateTimeString()
            ]);

            return [
                'success' => true,
                'received' => count($allRecords),
                'message' => 'Bookings sync from server completed'
            ];

        } catch (\Exception $e) {
            Log::error('❌ Bookings sync from server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync memberships from server
     */
    private function syncMembershipsFromServer()
    {
        try {
            $lastSync = Cache::get('last_membership_sync', now()->subDays(30));
            $deviceId = config('app.device_id', gethostname());

            Log::info("🚀 Starting memberships sync from server", [
                'last_sync' => $lastSync ? $lastSync->toDateTimeString() : null,
                'device_id' => $deviceId
            ]);

            $serverToken = $this->getServerToken();
            
            if (!$serverToken) {
                throw new \Exception("Failed to obtain server token");
            }

            $response = Http::withToken($serverToken)
                ->withOptions([
                    'verify' => false,
                    'timeout' => 30,
                ])
                ->retry(3, 100)
                ->get($this->apiBaseUrl . '/api/sync/memberships', [
                    'last_sync' => $lastSync ? $lastSync->format('Y-m-d H:i:s') : null,
                    'device_id' => $deviceId
                ]);

            if ($response->status() === 401) {
                Log::warning("⚠️ Server authentication failed, refreshing server token");
                Cache::forget('server_api_token');
                $serverToken = $this->getServerToken();
                if (!$serverToken) {
                    throw new \Exception("Failed to refresh server token after 401");
                }
            }

            if (!$response->successful()) {
                $errorMsg = 'Server error: ' . $response->status() . ' - ' . $response->body();
                Log::error($errorMsg);
                return ['success' => false, 'error' => $errorMsg];
            }

            $data = $response->json();
            $serverRecords = $data['data'] ?? [];

            // Process and save the records locally
            $processed = $this->processServerMemberships($serverRecords);

            Cache::put('last_membership_sync', now(), 86400);
            Log::info("✅ Memberships sync completed", [
                'total_processed' => $processed,
                'final_last_sync' => now()->toDateTimeString()
            ]);

            return [
                'success' => true,
                'received' => count($serverRecords),
                'processed' => $processed,
                'message' => 'Memberships sync from server completed'
            ];

        } catch (\Exception $e) {
            Log::error('❌ Memberships sync from server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync transactions from server
     */
    private function syncTransactionsFromServer()
    {
        try {
            $lastSync = Cache::get('last_transaction_sync', now()->subDays(30));
            $deviceId = config('app.device_id', gethostname());

            Log::info("🚀 Starting transactions sync from server", [
                'last_sync' => $lastSync ? $lastSync->toDateTimeString() : null,
                'device_id' => $deviceId
            ]);

            $serverToken = $this->getServerToken();
            
            if (!$serverToken) {
                throw new \Exception("Failed to obtain server token");
            }

            $response = Http::withToken($serverToken)
                ->withOptions([
                    'verify' => false,
                    'timeout' => 30,
                ])
                ->retry(3, 100)
                ->get($this->apiBaseUrl . '/api/sync/transactions', [
                    'last_sync' => $lastSync ? $lastSync->format('Y-m-d H:i:s') : null,
                    'device_id' => $deviceId
                ]);

            if ($response->status() === 401) {
                Log::warning("⚠️ Server authentication failed, refreshing server token");
                Cache::forget('server_api_token');
                $serverToken = $this->getServerToken();
                if (!$serverToken) {
                    throw new \Exception("Failed to refresh server token after 401");
                }
            }

            if (!$response->successful()) {
                $errorMsg = 'Server error: ' . $response->status() . ' - ' . $response->body();
                Log::error($errorMsg);
                return ['success' => false, 'error' => $errorMsg];
            }

            $data = $response->json();
            $serverRecords = $data['data'] ?? [];

            // Process and save the records locally
            $processed = $this->processServerTransactions($serverRecords);

            Cache::put('last_transaction_sync', now(), 86400);
            Log::info("✅ Transactions sync completed", [
                'total_processed' => $processed,
                'final_last_sync' => now()->toDateTimeString()
            ]);

            return [
                'success' => true,
                'received' => count($serverRecords),
                'processed' => $processed,
                'message' => 'Transactions sync from server completed'
            ];

        } catch (\Exception $e) {
            Log::error('❌ Transactions sync from server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync users from server
     */
    private function syncUsersFromServer()
    {
        try {
            $lastSync = Cache::get('last_user_sync', now()->subDays(30));
            $deviceId = config('app.device_id', gethostname());

            Log::info("🚀 Starting users sync from server", [
                'last_sync' => $lastSync ? $lastSync->toDateTimeString() : null,
                'device_id' => $deviceId
            ]);

            $serverToken = $this->getServerToken();
            
            if (!$serverToken) {
                throw new \Exception("Failed to obtain server token");
            }

            $response = Http::withToken($serverToken)
                ->withOptions([
                    'verify' => false,
                    'timeout' => 30,
                ])
                ->retry(3, 100)
                ->get($this->apiBaseUrl . '/api/sync/users', [
                    'last_sync' => $lastSync ? $lastSync->format('Y-m-d H:i:s') : null,
                    'device_id' => $deviceId
                ]);

            if ($response->status() === 401) {
                Log::warning("⚠️ Server authentication failed, refreshing server token");
                Cache::forget('server_api_token');
                $serverToken = $this->getServerToken();
                if (!$serverToken) {
                    throw new \Exception("Failed to refresh server token after 401");
                }
            }

            if (!$response->successful()) {
                $errorMsg = 'Server error: ' . $response->status() . ' - ' . $response->body();
                Log::error($errorMsg);
                return ['success' => false, 'error' => $errorMsg];
            }

            $data = $response->json();
            $serverRecords = $data['data'] ?? [];

            // Process and save the records locally
            $processed = $this->processServerUsers($serverRecords);

            Cache::put('last_user_sync', now(), 86400);
            Log::info("✅ Users sync completed", [
                'total_processed' => $processed,
                'final_last_sync' => now()->toDateTimeString()
            ]);

            return [
                'success' => true,
                'received' => count($serverRecords),
                'processed' => $processed,
                'message' => 'Users sync from server completed'
            ];

        } catch (\Exception $e) {
            Log::error('❌ Users sync from server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync user vehicles from server
     */
    private function syncUserVehiclesFromServer()
    {
        try {
            $lastSync = Cache::get('last_user_vehicle_sync', now()->subDays(30));
            $deviceId = config('app.device_id', gethostname());

            Log::info("🚀 Starting user vehicles sync from server", [
                'last_sync' => $lastSync ? $lastSync->toDateTimeString() : null,
                'device_id' => $deviceId
            ]);

            $serverToken = $this->getServerToken();
            
            if (!$serverToken) {
                throw new \Exception("Failed to obtain server token");
            }

            $response = Http::withToken($serverToken)
                ->withOptions([
                    'verify' => false,
                    'timeout' => 30,
                ])
                ->retry(3, 100)
                ->get($this->apiBaseUrl . '/api/sync/user-vehicles', [
                    'last_sync' => $lastSync ? $lastSync->format('Y-m-d H:i:s') : null,
                    'device_id' => $deviceId
                ]);

            if ($response->status() === 401) {
                Log::warning("⚠️ Server authentication failed, refreshing server token");
                Cache::forget('server_api_token');
                $serverToken = $this->getServerToken();
                if (!$serverToken) {
                    throw new \Exception("Failed to refresh server token after 401");
                }
            }

            if (!$response->successful()) {
                $errorMsg = 'Server error: ' . $response->status() . ' - ' . $response->body();
                Log::error($errorMsg);
                return ['success' => false, 'error' => $errorMsg];
            }

            $data = $response->json();
            $serverRecords = $data['data'] ?? [];

            // Process and save the records locally
            $processed = $this->processServerUserVehicles($serverRecords);

            Cache::put('last_user_vehicle_sync', now(), 86400);
            Log::info("✅ User vehicles sync completed", [
                'total_processed' => $processed,
                'final_last_sync' => now()->toDateTimeString()
            ]);

            return [
                'success' => true,
                'received' => count($serverRecords),
                'processed' => $processed,
                'message' => 'User vehicles sync from server completed'
            ];

        } catch (\Exception $e) {
            Log::error('❌ User vehicles sync from server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Sync parking spaces from server
     */
    private function syncParkingSpacesFromServer()
    {
        try {
            $lastSync = Cache::get('last_parking_space_sync', now()->subDays(30));
            $deviceId = config('app.device_id', gethostname());

            Log::info("🚀 Starting parking spaces sync from server", [
                'last_sync' => $lastSync ? $lastSync->toDateTimeString() : null,
                'device_id' => $deviceId
            ]);

            $serverToken = $this->getServerToken();
            
            if (!$serverToken) {
                throw new \Exception("Failed to obtain server token");
            }

            $response = Http::withToken($serverToken)
                ->withOptions([
                    'verify' => false,
                    'timeout' => 30,
                ])
                ->retry(3, 100)
                ->get($this->apiBaseUrl . '/api/sync/parking-spaces', [
                    'last_sync' => $lastSync ? $lastSync->format('Y-m-d H:i:s') : null,
                    'device_id' => $deviceId
                ]);

            if ($response->status() === 401) {
                Log::warning("⚠️ Server authentication failed, refreshing server token");
                Cache::forget('server_api_token');
                $serverToken = $this->getServerToken();
                if (!$serverToken) {
                    throw new \Exception("Failed to refresh server token after 401");
                }
            }

            if (!$response->successful()) {
                $errorMsg = 'Server error: ' . $response->status() . ' - ' . $response->body();
                Log::error($errorMsg);
                return ['success' => false, 'error' => $errorMsg];
            }

            $data = $response->json();
            $serverRecords = $data['data'] ?? [];

            // Process and save the records locally
            $processed = $this->processServerParkingSpaces($serverRecords);

            Cache::put('last_parking_space_sync', now(), 86400);
            Log::info("✅ Parking spaces sync completed", [
                'total_processed' => $processed,
                'final_last_sync' => now()->toDateTimeString()
            ]);

            return [
                'success' => true,
                'received' => count($serverRecords),
                'processed' => $processed,
                'message' => 'Parking spaces sync from server completed'
            ];

        } catch (\Exception $e) {
            Log::error('❌ Parking spaces sync from server failed: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // ========== PUSH SINGLE RECORD METHODS ========== //

    /**
     * Push single booking record to server
     */
    public function pushBookingRecord(ParkingBooking $record)
    {
        $payload = $this->prepareBookingPayload($record);
        return $this->pushRecordToServer($record, $payload, '/api/sync/bookings');
    }

    /**
     * Push single membership record to server
     */
    public function pushMembershipRecord(Subscription $record)
    {
        $payload = $this->prepareMembershipPayload($record);
        return $this->pushRecordToServer($record, $payload, '/api/sync/memberships');
    }

    /**
     * Push single transaction record to server
     */
    public function pushTransactionRecord(Transaction $record)
    {
        $payload = $this->prepareTransactionPayload($record);
        return $this->pushRecordToServer($record, $payload, '/api/sync/transactions');
    }

    /**
     * Push single user record to server
     */
    public function pushUserRecord(User $record)
    {
        $payload = $this->prepareUserPayload($record);
        return $this->pushRecordToServer($record, $payload, '/api/sync/users');
    }

    /**
     * Push single user vehicle record to server
     */
    public function pushUserVehicleRecord(UserVehicle $record)
    {
        $payload = $this->prepareUserVehiclePayload($record);
        return $this->pushRecordToServer($record, $payload, '/api/sync/user-vehicles');
    }

    /**
     * Push single parking space record to server
     */
    public function pushParkingSpaceRecord(ParkingSpace $record)
    {
        $payload = $this->prepareParkingSpacePayload($record);
        return $this->pushRecordToServer($record, $payload, '/api/sync/parking-spaces');
    }

    // ========== PROCESS SERVER RECORDS METHODS ========== //

    /**
     * Process booking records from server
     */
    public function processServerBookings(array $serverRecords)
    {
        $processedCount = 0;
        foreach ($serverRecords as $serverRecord) {
            try {
                $this->createOrUpdateLocalBooking($serverRecord);
                $processedCount++;
            } catch (\Exception $e) {
                Log::error("Failed to process server booking record: " . $e->getMessage());
            }
        }
        return $processedCount;
    }

    /**
     * Process membership records from server
     */
    public function processServerMemberships(array $serverRecords)
    {
        $processedCount = 0;
        foreach ($serverRecords as $serverRecord) {
            try {
                $this->createOrUpdateLocalMembership($serverRecord);
                $processedCount++;
            } catch (\Exception $e) {
                Log::error("Failed to process server membership record: " . $e->getMessage());
            }
        }
        return $processedCount;
    }

    /**
     * Process transaction records from server
     */
    public function processServerTransactions(array $serverRecords)
    {
        $processedCount = 0;
        foreach ($serverRecords as $serverRecord) {
            try {
                $this->createOrUpdateLocalTransaction($serverRecord);
                $processedCount++;
            } catch (\Exception $e) {
                Log::error("Failed to process server transaction record: " . $e->getMessage());
            }
        }
        return $processedCount;
    }

    /**
     * Process user records from server
     */
    public function processServerUsers(array $serverRecords)
    {
        $processedCount = 0;
        foreach ($serverRecords as $serverRecord) {
            try {
                $this->createOrUpdateLocalUser($serverRecord);
                $processedCount++;
            } catch (\Exception $e) {
                Log::error("Failed to process server user record: " . $e->getMessage());
            }
        }
        return $processedCount;
    }

    /**
     * Process user vehicle records from server
     */
    public function processServerUserVehicles(array $serverRecords)
    {
        $processedCount = 0;
        foreach ($serverRecords as $serverRecord) {
            try {
                $this->createOrUpdateLocalUserVehicle($serverRecord);
                $processedCount++;
            } catch (\Exception $e) {
                Log::error("Failed to process server user vehicle record: " . $e->getMessage());
            }
        }
        return $processedCount;
    }

    /**
     * Process parking space records from server
     */
    public function processServerParkingSpaces(array $serverRecords)
    {
        $processedCount = 0;
        foreach ($serverRecords as $serverRecord) {
            try {
                $this->createOrUpdateLocalParkingSpace($serverRecord);
                $processedCount++;
            } catch (\Exception $e) {
                Log::error("Failed to process server parking space record: " . $e->getMessage());
            }
        }
        return $processedCount;
    }

    // ========== CREATE OR UPDATE LOCAL RECORDS ========== //

    /**
     * Create or update local booking record
     */
    private function createOrUpdateLocalBooking(array $serverRecord)
    {
        $localRecord = ParkingBooking::where('server_id', $serverRecord['id'])->first();

        if (!$localRecord) {
            $localRecord = ParkingBooking::where('order_no', $serverRecord['order_no'])
                ->where('user_id', $serverRecord['user_id'])
                ->where('space_id', $serverRecord['space_id'])
                ->first();
        }

        $localData = $this->mapServerToLocalBooking($serverRecord);

        if ($localRecord) {
            if ($this->hasConflict($localRecord, $serverRecord)) {
                $this->resolveConflict($localRecord, $serverRecord);
            } else {
                $localRecord->update($localData);
            }
        } else {
            ParkingBooking::create($localData);
        }
    }

    /**
     * Create or update local membership record
     */
    private function createOrUpdateLocalMembership(array $serverRecord)
    {
        $localRecord = Subscription::where('server_id', $serverRecord['id'])
            ->orWhere('id', $serverRecord['local_id'] ?? null)
            ->first();

        $localData = $this->mapServerToLocalMembership($serverRecord);

        if ($localRecord) {
            $localRecord->update($localData);
        } else {
            Subscription::create($localData);
        }
    }

    /**
     * Create or update local transaction record
     */
    private function createOrUpdateLocalTransaction(array $serverRecord)
    {
        $localRecord = Transaction::where('server_id', $serverRecord['id'])
            ->orWhere('id', $serverRecord['local_id'] ?? null)
            ->first();

        $localData = $this->mapServerToLocalTransaction($serverRecord);

        if ($localRecord) {
            $localRecord->update($localData);
        } else {
            Transaction::create($localData);
        }
    }

    /**
     * Create or update local user record
     */
    private function createOrUpdateLocalUser(array $serverRecord)
    {
        $localRecord = User::where('server_id', $serverRecord['id'])->first();

        if (!$localRecord) {
            $localRecord = User::where('email', $serverRecord['email'])
                ->orWhere('phone_no', $serverRecord['phone_no'])
                ->first();
        }

        $localData = $this->mapServerToLocalUser($serverRecord);

        if ($localRecord) {
            $localRecord->update($localData);
        } else {
            User::create($localData);
        }
    }

    /**
     * Create or update local user vehicle record
     */
    private function createOrUpdateLocalUserVehicle(array $serverRecord)
    {
        $localRecord = UserVehicle::where('server_id', $serverRecord['id'])->first();

        if (!$localRecord) {
            $localRecord = UserVehicle::where('vehicle_no', $serverRecord['vehicle_no'])
                ->where('user_id', $serverRecord['user_id'])
                ->first();
        }

        $localData = $this->mapServerToLocalUserVehicle($serverRecord);

        if ($localRecord) {
            $localRecord->update($localData);
        } else {
            UserVehicle::create($localData);
        }
    }

    /**
     * Create or update local parking space record
     */
    private function createOrUpdateLocalParkingSpace(array $serverRecord)
    {
        $localRecord = ParkingSpace::where('server_id', $serverRecord['id'])->first();

        if (!$localRecord) {
            $localRecord = ParkingSpace::where('title', $serverRecord['title'])
                ->where('owner_id', $serverRecord['owner_id'])
                ->first();
        }

        $localData = $this->mapServerToLocalParkingSpace($serverRecord);

        if ($localRecord) {
            $localRecord->update($localData);
        } else {
            ParkingSpace::create($localData);
        }
    }

    // ========== PAYLOAD PREPARATION METHODS ========== //

    /**
     * Prepare booking payload for sync
     */
    private function prepareBookingPayload(ParkingBooking $record)
    {
        $arrivingTime = $record->arriving_time instanceof Carbon
            ? $record->arriving_time->format('Y-m-d H:i:s')
            : $record->arriving_time;

        $leavingTime = $record->leaving_time instanceof Carbon
            ? $record->leaving_time->format('Y-m-d H:i:s')
            : $record->leaving_time;

        return [
            'local_id' => $record->id,
            'order_no' => $record->order_no,
            'user_id' => $record->user_id,
            'owner_id' => $record->owner_id,
            'space_id' => $record->space_id,
            'vehicle_id' => $record->vehicle_id,
            'payment_type' => $record->payment_type,
            'payment_status' => $record->payment_status,
            'status' => $record->status,
            'arriving_time' => $arrivingTime,
            'leaving_time' => $leavingTime,
            'total_amount' => $record->total_amount,
            'tax' => $record->tax,
            'base_price' => $record->base_price,
            'discount' => $record->discount,
            'payment_token' => $record->payment_token,
            'sync_timestamp' => now()->format('Y-m-d H:i:s'),
            'device_id' => config('app.device_id', gethostname()),
            'sync_action' => 'create_or_update'
        ];
    }

    /**
     * Prepare membership payload for sync
     */
    private function prepareMembershipPayload(Subscription $record)
    {
        return [
            'local_id' => $record->id,
            'user_id' => $record->user_id,
            'membership_plan_id' => $record->membership_plan_id,
            'paid_amount' => $record->paid_amount,
            'start_date' => $record->start_date,
            'end_date' => $record->end_date,
            'payment_status' => $record->payment_status,
            'status' => $record->status,
            'payment_token' => $record->payment_token,
            'payment_method' => $record->payment_method,
            'transaction_id' => $record->transaction_id,
            'notes' => $record->notes,
            'auto_renew' => $record->auto_renew,
            'sync_timestamp' => now()->format('Y-m-d H:i:s'),
            'device_id' => config('app.device_id', gethostname()),
            'sync_action' => 'create_or_update'
        ];
    }

    /**
     * Prepare transaction payload for sync
     */
    private function prepareTransactionPayload(Transaction $record)
    {
        return [
            'local_id' => $record->id,
            'user_id' => $record->user_id,
            'parking_space_id' => $record->parking_space_id,
            'vehicle_id' => $record->vehicle_id,
            'in_time' => $record->in_time,
            'out_time' => $record->out_time,
            'vehicle_number' => $record->vehicle_number,
            'actual_amount' => $record->actual_amount,
            'collected_amount' => $record->collected_amount,
            'transaction_date' => $record->transaction_date,
            'status' => $record->status,
            'msg_id' => $record->msg_id,
            'org_id' => $record->org_id,
            'txn_id' => $record->txn_id,
            'type' => $record->type,
            'request_timestamp' => $record->request_timestamp,
            'response_timestamp' => $record->response_timestamp,
            'request_payload' => $record->request_payload,
            'response_payload' => $record->response_payload,
            'tag_id' => $record->tag_id,
            'approval_num' => $record->approval_num,
            'fare_type' => $record->fare_type,
            'payment_mode' => $record->payment_mode,
            'plaza_id' => $record->plaza_id,
            'lane_id' => $record->lane_id,
            'resp_code' => $record->resp_code,
            'bank_reference' => $record->bank_reference,
            'sync_timestamp' => now()->format('Y-m-d H:i:s'),
            'device_id' => config('app.device_id', gethostname()),
            'sync_action' => 'create_or_update'
        ];
    }

    /**
     * Prepare user payload for sync
     */
    private function prepareUserPayload(User $record)
    {
        return [
            'local_id' => $record->id,
            'name' => $record->name,
            'email' => $record->email,
            'phone_no' => $record->phone_no,
            'role_type' => $record->role_type,
            'verified' => $record->verified,
            'email_verified' => $record->email_verified,
            'status' => $record->status,
            'image' => $record->image,
            'device_token' => $record->device_token,
            'sync_timestamp' => now()->format('Y-m-d H:i:s'),
            'device_id' => config('app.device_id', gethostname()),
            'sync_action' => 'create_or_update'
        ];
    }

    /**
     * Prepare user vehicle payload for sync
     */
    private function prepareUserVehiclePayload(UserVehicle $record)
    {
        return [
            'local_id' => $record->id,
            'user_id' => $record->user_id,
            'brand' => $record->brand,
            'model' => $record->model,
            'vehicle_no' => $record->vehicle_no,
            'default_vehicle' => $record->default_vehicle,
            'vehicle_type_id' => $record->vehicle_type_id,
            'rc' => $record->rc,
            'color' => $record->color,
            'sync_timestamp' => now()->format('Y-m-d H:i:s'),
            'device_id' => config('app.device_id', gethostname()),
            'sync_action' => 'create_or_update'
        ];
    }

    /**
     * Prepare parking space payload for sync
     */
    private function prepareParkingSpacePayload(ParkingSpace $record)
    {
        return [
            'local_id' => $record->id,
            'owner_id' => $record->owner_id,
            'title' => $record->title,
            'description' => $record->description,
            'address' => $record->address,
            'lat' => $record->lat,
            'lng' => $record->lng,
            'price_par_hour' => $record->price_par_hour,
            'phone_number' => $record->phone_number,
            'vehicle_types' => $record->vehicle_types,
            'facilities' => $record->facilities,
            'available_all_day' => $record->available_all_day,
            'offline_payment' => $record->offline_payment,
            'verified' => $record->verified,
            'status' => $record->status,
            'open_time' => $record->open_time,
            'close_time' => $record->close_time,
            'imageUri' => $record->imageUri,
            'sync_timestamp' => now()->format('Y-m-d H:i:s'),
            'device_id' => config('app.device_id', gethostname()),
            'sync_action' => 'create_or_update'
        ];
    }

    // ========== MAPPING METHODS ========== //

    /**
     * Map server data to local booking
     */
    private function mapServerToLocalBooking(array $serverRecord)
    {
        $arrivingTime = $serverRecord['arriving_time'];
        $leavingTime = $serverRecord['leaving_time'];

        if (is_string($arrivingTime) && str_contains($arrivingTime, 'T')) {
            $arrivingTime = Carbon::parse($arrivingTime)->format('Y-m-d H:i:s');
        }
        if (is_string($leavingTime) && str_contains($leavingTime, 'T')) {
            $leavingTime = Carbon::parse($leavingTime)->format('Y-m-d H:i:s');
        }

        return [
            'server_id' => $serverRecord['id'],
            'order_no' => $serverRecord['order_no'],
            'user_id' => $serverRecord['user_id'],
            'owner_id' => $serverRecord['owner_id'],
            'space_id' => $serverRecord['space_id'],
            'vehicle_id' => $serverRecord['vehicle_id'],
            'payment_type' => $serverRecord['payment_type'],
            'payment_status' => $serverRecord['payment_status'],
            'status' => $serverRecord['status'],
            'arriving_time' => $arrivingTime,
            'leaving_time' => $leavingTime,
            'total_amount' => $serverRecord['total_amount'],
            'tax' => $serverRecord['tax'],
            'base_price' => $serverRecord['base_price'],
            'discount' => $serverRecord['discount'],
            'payment_token' => $serverRecord['payment_token'],
            'sync_status' => ParkingBooking::SYNC_COMPLETED,
            'last_sync_at' => now(),
            'is_offline' => false,
            'created_at' => $serverRecord['created_at'] ?? now(),
            'updated_at' => $serverRecord['updated_at'] ?? now()
        ];
    }

    /**
     * Map server data to local membership
     */
    private function mapServerToLocalMembership(array $serverRecord)
    {
        return [
            'server_id' => $serverRecord['id'],
            'user_id' => $serverRecord['user_id'],
            'membership_plan_id' => $serverRecord['membership_plan_id'],
            'paid_amount' => $serverRecord['paid_amount'],
            'start_date' => $serverRecord['start_date'],
            'end_date' => $serverRecord['end_date'],
            'payment_status' => $serverRecord['payment_status'],
            'status' => $serverRecord['status'],
            'payment_token' => $serverRecord['payment_token'],
            'payment_method' => $serverRecord['payment_method'],
            'transaction_id' => $serverRecord['transaction_id'],
            'notes' => $serverRecord['notes'],
            'auto_renew' => $serverRecord['auto_renew'],
            'sync_status' => Subscription::SYNC_COMPLETED,
            'last_sync_at' => now(),
            'is_offline' => false,
            'created_at' => $serverRecord['created_at'] ?? now(),
            'updated_at' => $serverRecord['updated_at'] ?? now()
        ];
    }

    /**
     * Map server data to local transaction
     */
    private function mapServerToLocalTransaction(array $serverRecord)
    {
        return [
            'server_id' => $serverRecord['id'],
            'user_id' => $serverRecord['user_id'],
            'parking_space_id' => $serverRecord['parking_space_id'],
            'vehicle_id' => $serverRecord['vehicle_id'],
            'in_time' => $serverRecord['in_time'],
            'out_time' => $serverRecord['out_time'],
            'vehicle_number' => $serverRecord['vehicle_number'],
            'actual_amount' => $serverRecord['actual_amount'],
            'collected_amount' => $serverRecord['collected_amount'],
            'transaction_date' => $serverRecord['transaction_date'],
            'status' => $serverRecord['status'],
            'msg_id' => $serverRecord['msg_id'],
            'org_id' => $serverRecord['org_id'],
            'txn_id' => $serverRecord['txn_id'],
            'type' => $serverRecord['type'],
            'request_timestamp' => $serverRecord['request_timestamp'],
            'response_timestamp' => $serverRecord['response_timestamp'],
            'request_payload' => $serverRecord['request_payload'],
            'response_payload' => $serverRecord['response_payload'],
            'tag_id' => $serverRecord['tag_id'],
            'approval_num' => $serverRecord['approval_num'],
            'fare_type' => $serverRecord['fare_type'],
            'payment_mode' => $serverRecord['payment_mode'],
            'plaza_id' => $serverRecord['plaza_id'],
            'lane_id' => $serverRecord['lane_id'],
            'resp_code' => $serverRecord['resp_code'],
            'bank_reference' => $serverRecord['bank_reference'],
            'sync_status' => Transaction::SYNC_COMPLETED,
            'last_sync_at' => now(),
            'is_offline' => false,
            'created_at' => $serverRecord['created_at'] ?? now(),
            'updated_at' => $serverRecord['updated_at'] ?? now()
        ];
    }

    /**
     * Map server data to local user
     */
    private function mapServerToLocalUser(array $serverRecord)
    {
        return [
            'server_id' => $serverRecord['id'],
            'name' => $serverRecord['name'],
            'email' => $serverRecord['email'],
            'phone_no' => $serverRecord['phone_no'],
            'role_type' => $serverRecord['role_type'],
            'verified' => $serverRecord['verified'] ?? false,
            'email_verified' => $serverRecord['email_verified'] ?? false,
            'status' => $serverRecord['status'] ?? 'active',
            'image' => $serverRecord['image'] ?? null,
            'device_token' => $serverRecord['device_token'] ?? null,
            'sync_status' => User::SYNC_COMPLETED,
            'last_sync_at' => now(),
            'is_offline' => false,
            'created_at' => $serverRecord['created_at'] ?? now(),
            'updated_at' => $serverRecord['updated_at'] ?? now()
        ];
    }

    /**
     * Map server data to local user vehicle
     */
    private function mapServerToLocalUserVehicle(array $serverRecord)
    {
        return [
            'server_id' => $serverRecord['id'],
            'user_id' => $serverRecord['user_id'],
            'brand' => $serverRecord['brand'],
            'model' => $serverRecord['model'],
            'vehicle_no' => $serverRecord['vehicle_no'],
            'default_vehicle' => $serverRecord['default_vehicle'] ?? false,
            'vehicle_type_id' => $serverRecord['vehicle_type_id'],
            'rc' => $serverRecord['rc'] ?? null,
            'color' => $serverRecord['color'] ?? null,
            'sync_status' => UserVehicle::SYNC_COMPLETED,
            'last_sync_at' => now(),
            'is_offline' => false,
            'created_at' => $serverRecord['created_at'] ?? now(),
            'updated_at' => $serverRecord['updated_at'] ?? now()
        ];
    }

    /**
     * Map server data to local parking space
     */
    private function mapServerToLocalParkingSpace(array $serverRecord)
    {
        return [
            'server_id' => $serverRecord['id'],
            'owner_id' => $serverRecord['owner_id'],
            'title' => $serverRecord['title'],
            'description' => $serverRecord['description'],
            'address' => $serverRecord['address'],
            'lat' => $serverRecord['lat'],
            'lng' => $serverRecord['lng'],
            'price_par_hour' => $serverRecord['price_par_hour'],
            'phone_number' => $serverRecord['phone_number'],
            'vehicle_types' => $serverRecord['vehicle_types'],
            'facilities' => $serverRecord['facilities'],
            'available_all_day' => $serverRecord['available_all_day'] ?? false,
            'offline_payment' => $serverRecord['offline_payment'] ?? false,
            'verified' => $serverRecord['verified'] ?? false,
            'status' => $serverRecord['status'] ?? 'active',
            'open_time' => $serverRecord['open_time'],
            'close_time' => $serverRecord['close_time'],
            'imageUri' => $serverRecord['imageUri'] ?? null,
            'sync_status' => ParkingSpace::SYNC_COMPLETED,
            'last_sync_at' => now(),
            'is_offline' => false,
            'created_at' => $serverRecord['created_at'] ?? now(),
            'updated_at' => $serverRecord['updated_at'] ?? now()
        ];
    }

    // ========== HELPER METHODS ========== //

    /**
     * Generic method to push any record to server
     */
    private function pushRecordToServer($record, array $payload, string $endpoint)
    {
        $serverToken = $this->getServerToken();
        
        if (!$serverToken) {
            throw new \Exception("Failed to obtain server token for push");
        }

        Log::info("🔄 Pushing record to server", [
            'record_id' => $record->id,
            'api_url' => $this->apiBaseUrl . $endpoint,
            'record_type' => get_class($record),
            'endpoint' => $endpoint,
            'payload_keys' => array_keys($payload)
        ]);

        try {
            $response = Http::withToken($serverToken)
                ->withOptions([
                    'verify' => false,
                    'timeout' => 30,
                ])
                ->retry(2, 100)
                ->post($this->apiBaseUrl . $endpoint, $payload);

            $responseBody = $response->body();
            $responseStatus = $response->status();
            
            Log::info("📡 Server response for record {$record->id}", [
                'status' => $responseStatus,
                'body' => $responseBody
            ]);

            if ($response->successful()) {
                $serverData = $response->json();
                $record->update([
                    'sync_status' => $record::SYNC_COMPLETED,
                    'server_id' => $serverData['id'] ?? $record->id,
                    'last_sync_at' => now(),
                    'is_offline' => false,
                    'sync_attempts' => 0
                ]);
                
                Log::info("✅ Successfully synced record {$record->id} to server");
                return true;
            } else {
                $fullError = $responseBody;
                if (strlen($fullError) > 1000) {
                    $fullError = substr($fullError, 0, 1000) . '... [truncated]';
                }

                $attempts = $record->sync_attempts + 1;
                $record->update([
                    'sync_status' => $record::SYNC_FAILED,
                    'sync_attempts' => $attempts,
                    'last_sync_attempt' => now()
                ]);

                if ($responseStatus === 401) {
                    Cache::forget('server_api_token');
                    throw new \Exception('Server authentication failed');
                }

                if ($responseStatus === 500) {
                    Log::error("❌ Server SQL Error for record {$record->id}", [
                        'full_error' => $fullError,
                        'payload' => $payload
                    ]);
                    
                    throw new \Exception("Server database error: " . $fullError);
                }

                throw new \Exception('Server rejected record: ' . $responseStatus . ' - ' . $fullError);
            }
        } catch (\Exception $e) {
            Log::error("💥 Exception during sync for record {$record->id}: " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Validate record before syncing to prevent foreign key issues
     */
    private function validateBookingForSync(ParkingBooking $record)
    {
        $issues = [];
        
        if (!$record->user) {
            $issues[] = "User (ID: {$record->user_id}) not found locally";
        }
        
        if (!$record->space) {
            $issues[] = "Parking space (ID: {$record->space_id}) not found locally";
        }
        
        if (!$record->vehicle) {
            $issues[] = "Vehicle (ID: {$record->vehicle_id}) not found locally";
        }
        
        if (!empty($issues)) {
            Log::warning("⚠️ Validation issues for booking {$record->id}", ['issues' => $issues]);
        }
        
        return $issues;
    }

    private function hasConflict($localRecord, $serverRecord)
    {
        $serverUpdated = Carbon::parse($serverRecord['updated_at']);
        return $localRecord->sync_status === ParkingBooking::SYNC_PENDING &&
               $localRecord->updated_at->lt($serverUpdated);
    }

    private function resolveConflict($localRecord, $serverRecord)
    {
        $localRecord->update(array_merge(
            $this->mapServerToLocalBooking($serverRecord),
            [
                'conflict_resolved' => true,
                'last_sync_at' => now(),
                'sync_status' => ParkingBooking::SYNC_COMPLETED
            ]
        ));
    }

    public function isServerAvailable()
    {
        try {
            $serverToken = $this->getServerToken();
            
            $response = Http::withToken($serverToken)
                ->withOptions(['verify' => false])
                ->timeout(10)
                ->get($this->apiBaseUrl . '/api/health');

            return $response->successful();
        } catch (\Exception $e) {
            Log::error('Server availability check failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getSyncStatus()
    {
        return [
            'bookings' => [
                'pending' => ParkingBooking::where('sync_status', ParkingBooking::SYNC_PENDING)->count(),
                'failed' => ParkingBooking::where('sync_status', ParkingBooking::SYNC_FAILED)->count(),
                'completed' => ParkingBooking::where('sync_status', ParkingBooking::SYNC_COMPLETED)->count(),
                'last_sync' => Cache::get('last_booking_sync'),
            ],
            'memberships' => [
                'pending' => Subscription::where('sync_status', Subscription::SYNC_PENDING)->count(),
                'failed' => Subscription::where('sync_status', Subscription::SYNC_FAILED)->count(),
                'completed' => Subscription::where('sync_status', Subscription::SYNC_COMPLETED)->count(),
                'last_sync' => Cache::get('last_membership_sync'),
            ],
            'transactions' => [
                'pending' => Transaction::where('sync_status', Transaction::SYNC_PENDING)->count(),
                'failed' => Transaction::where('sync_status', Transaction::SYNC_FAILED)->count(),
                'completed' => Transaction::where('sync_status', Transaction::SYNC_COMPLETED)->count(),
                'last_sync' => Cache::get('last_transaction_sync'),
            ],
            'users' => [
                'pending' => User::where('sync_status', User::SYNC_PENDING)->count(),
                'failed' => User::where('sync_status', User::SYNC_FAILED)->count(),
                'completed' => User::where('sync_status', User::SYNC_COMPLETED)->count(),
                'last_sync' => Cache::get('last_user_sync'),
            ],
            'user_vehicles' => [
                'pending' => UserVehicle::where('sync_status', UserVehicle::SYNC_PENDING)->count(),
                'failed' => UserVehicle::where('sync_status', UserVehicle::SYNC_FAILED)->count(),
                'completed' => UserVehicle::where('sync_status', UserVehicle::SYNC_COMPLETED)->count(),
                'last_sync' => Cache::get('last_user_vehicle_sync'),
            ],
            'parking_spaces' => [
                'pending' => ParkingSpace::where('sync_status', ParkingSpace::SYNC_PENDING)->count(),
                'failed' => ParkingSpace::where('sync_status', ParkingSpace::SYNC_FAILED)->count(),
                'completed' => ParkingSpace::where('sync_status', ParkingSpace::SYNC_COMPLETED)->count(),
                'last_sync' => Cache::get('last_parking_space_sync'),
            ],
            'server_available' => $this->isServerAvailable()
        ];
    }

    public function clearAuthCache()
    {
        Cache::forget('api_sync_token');
        Cache::forget('server_api_token');
        Cache::forget('last_booking_sync');
        Cache::forget('last_membership_sync');
        Cache::forget('last_transaction_sync');
        Cache::forget('last_user_sync');
        Cache::forget('last_user_vehicle_sync');
        Cache::forget('last_parking_space_sync');
        $this->authToken = $this->getAuthToken();
        $this->serverToken = $this->getServerToken();
        return [
            'app_token' => $this->authToken,
            'server_token' => $this->serverToken
        ];
    }
}