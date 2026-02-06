<?php
// app/Http/Controllers/TollPlazaController.php
namespace App\Http\Controllers;

use App\Services\TollPlazaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TollPlazaController extends Controller
{
    protected TollPlazaService $tollPlazaService;

    public function __construct(TollPlazaService $tollPlazaService)
    {
        $this->tollPlazaService = $tollPlazaService;
    }

    /**
     * Check Application Health
     */
    public function checkHealth(): JsonResponse
    {
        $result = $this->tollPlazaService->checkHealth();

        if ($result['success']) {
            $healthData = $result['data'];
            
            return response()->json([
                'success' => true,
                'status' => $healthData['status'] ?? 'UP', // Default to UP since we got a running message
                'message' => $healthData['message'] ?? 'Service is running',
                'service' => $healthData['service'] ?? 'Parking API',
                'data' => $healthData
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Health check failed',
            'data' => $result['data'] ?? null
        ], 500);
    }

    /**
     * Get Application Version
     */
    public function getVersion(): JsonResponse
    {
        $result = $this->tollPlazaService->getVersion();

        if ($result['success']) {
            // Handle the actual response structure
            $versionData = $result['data'];
            
            return response()->json([
                'success' => true,
                'version' => $versionData['version'] ?? 'UNKNOWN',
                'description' => $versionData['description'] ?? '',
                'build_date' => $versionData['buildDate'] ?? '',
                'data' => $versionData
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Version check failed',
            'data' => $result['data'] ?? null
        ], 500);
    }

    /**
     * Sync Time with Server
     */
    public function syncTime(Request $request): JsonResponse
    {
        $result = $this->tollPlazaService->syncTime();

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Time synchronized successfully',
                'server_time' => $result['data']['serverTime'] ?? $result['data']['timestamp'] ?? null,
                'time_difference' => $this->tollPlazaService->getTimeDifference(),
                'data' => $result['data']
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Time synchronization failed',
            'error_code' => $result['error_code'] ?? 'SYNC_FAILED',
            'data' => $result['data'] ?? null
        ], 500);
    }

    /**
     * Get Tag Details
     */
    public function getTagDetails(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tag_id' => 'required|string|min:10'
        ]);

        $result = $this->tollPlazaService->getTagDetails($validated['tag_id']);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Tag details retrieved successfully',
                'tag_details' => $result['data']['tagDetails'] ?? $result['data']['vehicleDetails'] ?? [],
                'transaction_id' => $result['transaction_id'] ?? null,
                'data' => $result['data']
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Failed to get tag details',
            'error_code' => $result['error_code'] ?? 'TAG_DETAILS_FAILED',
            'resp_code' => $result['resp_code'] ?? null,
            'transaction_id' => $result['transaction_id'] ?? null,
            'data' => $result['data'] ?? null
        ], 400);
    }

    /**
     * Process Parking Payment
     */
    public function processPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plaza_id' => 'required|string',
            'tag_id' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'currency' => 'sometimes|string|in:INR',
            'force_time_sync' => 'sometimes|boolean'
        ]);

        $paymentData = [
            'plaza_id' => $validated['plaza_id'],
            'tag_id' => $validated['tag_id'],
            'amount' => $validated['amount'],
            'currency' => $validated['currency'] ?? 'INR'
        ];

        // Use enhanced payment processing with pre-checks if force_time_sync is true
        if ($request->boolean('force_time_sync')) {
            $result = $this->tollPlazaService->processParkingPaymentWithChecks($paymentData);
        } else {
            $result = $this->tollPlazaService->processPayment($paymentData);
        }

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Payment processed successfully',
                'transaction_id' => $result['transaction_id'] ?? null,
                'approval_num' => $result['data']['approvalNum'] ?? $result['data']['approval_num'] ?? null,
                'plaza_id' => $result['data']['plazaId'] ?? $validated['plaza_id'],
                'resp_code' => $result['resp_code'] ?? null,
                'result' => $result['result'] ?? null,
                'settlement_currency' => $result['data']['settCurrency'] ?? $result['data']['currency'] ?? 'INR',
                'data' => $result['data']
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Payment processing failed',
            'error_code' => $result['error_code'] ?? 'PAYMENT_FAILED',
            'resp_code' => $result['resp_code'] ?? null,
            'result' => $result['result'] ?? null,
            'transaction_id' => $result['transaction_id'] ?? null,
            'data' => $result['data'] ?? null
        ], 400);
    }

    /**
     * Enhanced Parking Payment with all pre-checks
     */
    public function processParkingPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plaza_id' => 'required|string',
            'tag_id' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'currency' => 'sometimes|string|in:INR'
        ]);

        $paymentData = [
            'plaza_id' => $validated['plaza_id'],
            'tag_id' => $validated['tag_id'],
            'amount' => $validated['amount'],
            'currency' => $validated['currency'] ?? 'INR'
        ];

        $result = $this->tollPlazaService->processParkingPaymentWithChecks($paymentData);

        if ($result['success']) {
            return response()->json([
                'success' => true,
                'message' => 'Parking payment processed successfully',
                'transaction_id' => $result['transaction_id'] ?? null,
                'approval_num' => $result['data']['approvalNum'] ?? $result['data']['approval_num'] ?? null,
                'plaza_id' => $result['data']['plazaId'] ?? $validated['plaza_id'],
                'resp_code' => $result['resp_code'] ?? null,
                'result' => $result['result'] ?? null,
                'time_synchronized' => $this->tollPlazaService->isTimeSynchronized(),
                'data' => $result['data']
            ]);
        }

        return response()->json([
            'success' => false,
            'error' => $result['error'] ?? 'Parking payment failed',
            'error_code' => $result['error_code'] ?? 'PARKING_PAYMENT_FAILED',
            'resp_code' => $result['resp_code'] ?? null,
            'result' => $result['result'] ?? null,
            'transaction_id' => $result['transaction_id'] ?? null,
            'data' => $result['data'] ?? null
        ], 400);
    }

    /**
     * Check Time Synchronization Status
     */
    public function timeStatus(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'time_difference_seconds' => $this->tollPlazaService->getTimeDifference(),
            'is_synchronized' => $this->tollPlazaService->isTimeSynchronized(),
            'acceptable_limit_seconds' => 30,
            'current_server_time' => $this->tollPlazaService->generateTimestamp(),
            'last_sync_time' => now()->subSeconds(abs($this->tollPlazaService->getTimeDifference()))->toISOString()
        ]);
    }

    /**
     * Get Transaction Status
     */
    public function getTransactionStatus(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'transaction_id' => 'required|integer|exists:transactions,id',
            'msg_id' => 'sometimes|string'
        ]);

        $transaction = \App\Models\Transaction::find($validated['transaction_id']);

        if (!$transaction) {
            return response()->json([
                'success' => false,
                'error' => 'Transaction not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'transaction' => [
                'id' => $transaction->id,
                'msg_id' => $transaction->msg_id,
                'txn_id' => $transaction->txn_id,
                'type' => $transaction->type,
                'status' => $transaction->status,
                'resp_code' => $transaction->resp_code,
                'result' => $transaction->result,
                'err_code' => $transaction->err_code,
                'plaza_id' => $transaction->plaza_id,
                'tag_id' => $transaction->tag_id,
                'amount' => $transaction->actual_amount,
                'request_timestamp' => $transaction->request_timestamp,
                'response_timestamp' => $transaction->response_timestamp,
                'sync_status' => $transaction->sync_status,
                'is_offline' => $transaction->is_offline
            ]
        ]);
    }

    /**
     * Get System Status (Comprehensive health check)
     */
    public function systemStatus(): JsonResponse
    {
        $health = $this->tollPlazaService->checkHealth();
        $version = $this->tollPlazaService->getVersion();
        
        $healthData = $health['success'] ? $health['data'] : [];
        $versionData = $version['success'] ? $version['data'] : [];
        
        $systemStatus = [
            'api_health' => $health['success'] && ($healthData['status'] ?? '') === 'UP',
            'api_version' => $versionData['version'] ?? 'UNKNOWN',
            'api_description' => $versionData['description'] ?? '',
            'time_synchronized' => $this->tollPlazaService->isTimeSynchronized(),
            'time_difference_seconds' => $this->tollPlazaService->getTimeDifference(),
            'server_time' => $this->tollPlazaService->generateTimestamp(),
            'system_time' => now()->toISOString()
        ];

        return response()->json([
            'success' => true,
            'system_status' => $systemStatus,
            'health_check' => $health,
            'version_check' => $version
        ]);
    }
}