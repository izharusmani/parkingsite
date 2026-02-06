<?php
// app/Http/Controllers/FastTagController.php
namespace App\Http\Controllers;

use App\Services\TollPlazaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class FastTagController extends Controller
{
    protected TollPlazaService $tollPlazaService;

    public function __construct(TollPlazaService $tollPlazaService)
    {
        $this->tollPlazaService = $tollPlazaService;
    }

    /**
     * Complete FASTag Payment Workflow using existing TollPlazaService
     */
    public function processPayment(Request $request): JsonResponse
    {
        $request->validate([
            'tag_id' => 'required|string|min:10',
            'amount' => 'required|numeric|min:0',
            'plaza_id' => 'sometimes|string',
            'force_sync' => 'sometimes|boolean'
        ]);

        Log::info("Starting FASTag Payment Workflow", [
            'tag_id' => $request->tag_id,
            'amount' => $request->amount,
            'plaza_id' => $request->plaza_id ?? '375025'
        ]);

        try {
            // Step 1: Check System Health
            $healthCheck = $this->checkSystemHealth();
            if (!$healthCheck['success']) {
                return $this->errorResponse('SYSTEM_HEALTH_FAILED', 'System health check failed', $healthCheck);
            }

            // Step 2: Optional Time Synchronization
            if ($request->boolean('force_sync')) {
                $timeSync = $this->tollPlazaService->syncTime();
                if (!$timeSync['success']) {
                    Log::warning('Time synchronization failed, but proceeding with payment');
                }
            }

            // Step 3: Get Tag Details
            $tagDetails = $this->tollPlazaService->getTagDetails($request->tag_id);
            if (!$tagDetails['success']) {
                return $this->errorResponse('INVALID_TAG', 'Invalid or inactive FASTag', $tagDetails);
            }

            // Step 4: Validate Tag Status (if needed)
            $tagValidation = $this->validateTagDetails($tagDetails['data']);
            if (!$tagValidation['success']) {
                return $this->errorResponse('TAG_VALIDATION_FAILED', $tagValidation['error'], $tagValidation);
            }

            // Step 5: Process Payment
            $paymentData = [
                'plaza_id' => $request->plaza_id ?? '375025',
                'tag_id' => $request->tag_id,
                'amount' => $request->amount,
                'currency' => 'INR'
            ];

            $paymentResult = $this->tollPlazaService->processPayment($paymentData);

            // Step 6: Return Result
            if ($paymentResult['success']) {
                return $this->successResponse('Payment processed successfully', [
                    'approval_number' => $paymentResult['data']['approvalNum'] ?? $paymentResult['data']['data']['resp']['approvalNum'] ?? null,
                    'transaction_id' => $paymentResult['transaction_id'] ?? null,
                    'amount' => $request->amount,
                    'tag_id' => $request->tag_id,
                    'timestamp' => Carbon::now()->toISOString()
                ]);
            } else {
                return $this->errorResponse(
                    $paymentResult['error_code'] ?? 'PAYMENT_FAILED',
                    $paymentResult['error'] ?? 'Payment failed',
                    $paymentResult
                );
            }

        } catch (\Exception $e) {
            Log::error("FASTag payment workflow exception", [
                'tag_id' => $request->tag_id,
                'error' => $e->getMessage()
            ]);

            return $this->errorResponse('EXCEPTION', $e->getMessage());
        }
    }

    /**
     * Use the existing processParkingPaymentWithChecks method
     */
    public function processPaymentWithChecks(Request $request): JsonResponse
    {
        $request->validate([
            'tag_id' => 'required|string|min:10',
            'amount' => 'required|numeric|min:0',
            'plaza_id' => 'sometimes|string'
        ]);

        $paymentData = [
            'plaza_id' => $request->plaza_id ?? '375025',
            'tag_id' => $request->tag_id,
            'amount' => $request->amount,
            'currency' => 'INR'
        ];

        // Use the existing enhanced method that includes all checks
        $result = $this->tollPlazaService->processParkingPaymentWithChecks($paymentData);

        if ($result['success']) {
            return $this->successResponse('Payment processed successfully', [
                'approval_number' => $result['data']['approvalNum'] ?? $result['data']['data']['resp']['approvalNum'] ?? null,
                'transaction_id' => $result['transaction_id'] ?? null,
                'amount' => $request->amount,
                'tag_id' => $request->tag_id
            ]);
        } else {
            return $this->errorResponse(
                $result['error_code'] ?? 'PAYMENT_FAILED',
                $result['error'] ?? 'Payment failed',
                $result
            );
        }
    }

    /**
     * Check tag details only
     */
    public function checkTag(Request $request): JsonResponse
    {
        $request->validate([
            'tag_id' => 'required|string|min:10'
        ]);

        $result = $this->tollPlazaService->getTagDetails($request->tag_id);

        if ($result['success']) {
            return $this->successResponse('Tag details retrieved successfully', [
                'tag_details' => $result['data']['tagDetails'] ?? $result['data']['data']['resp']['tagDetails'] ?? [],
                'transaction_id' => $result['transaction_id'] ?? null
            ]);
        } else {
            return $this->errorResponse(
                $result['error_code'] ?? 'TAG_DETAILS_FAILED',
                $result['error'] ?? 'Failed to get tag details',
                $result
            );
        }
    }

    /**
     * System health check
     */
    public function systemStatus(): JsonResponse
    {
        $health = $this->tollPlazaService->checkHealth();
        $version = $this->tollPlazaService->getVersion();
        $timeStatus = [
            'is_synchronized' => $this->tollPlazaService->isTimeSynchronized(),
            'time_difference' => $this->tollPlazaService->getTimeDifference()
        ];

        $systemHealthy = $health['success'] && $version['success'];

        return response()->json([
            'success' => $systemHealthy,
            'message' => $systemHealthy ? 'System is healthy' : 'System has issues',
            'timestamp' => Carbon::now()->toISOString(),
            'components' => [
                'api_health' => $health,
                'api_version' => $version,
                'time_sync' => $timeStatus
            ]
        ]);
    }

    /**
     * Manual time synchronization
     */
    public function syncTime(): JsonResponse
    {
        $result = $this->tollPlazaService->syncTime();

        if ($result['success']) {
            return $this->successResponse('Time synchronized successfully', [
                'server_time' => $result['data']['serverTime'] ?? $result['data']['data']['resp']['ts'] ?? null,
                'transaction_id' => $result['transaction_id'] ?? null
            ]);
        } else {
            return $this->errorResponse(
                'SYNC_FAILED',
                $result['error'] ?? 'Time synchronization failed',
                $result
            );
        }
    }

    /**
     * Helper Methods
     */
    private function checkSystemHealth(): array
    {
        $health = $this->tollPlazaService->checkHealth();
        $version = $this->tollPlazaService->getVersion();

        return [
            'success' => $health['success'] && $version['success'],
            'health' => $health,
            'version' => $version
        ];
    }

    private function validateTagDetails(array $tagData): array
    {
        // Extract tag details from response
        $tagDetails = $tagData['tagDetails'] ?? $tagData['data']['resp']['tagDetails'] ?? [];

        if (empty($tagDetails)) {
            return ['success' => false, 'error' => 'No tag details found'];
        }

        // Check if tag is active
        $tagStatus = $tagDetails['tagStatus'] ?? $tagDetails['status'] ?? null;
        if ($tagStatus !== 'ACTIVE') {
            return ['success' => false, 'error' => "FASTag is not active. Status: {$tagStatus}"];
        }

        return ['success' => true, 'tag_details' => $tagDetails];
    }

    private function successResponse(string $message, array $data = []): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'timestamp' => Carbon::now()->toISOString(),
            'data' => $data
        ]);
    }

    private function errorResponse(string $errorCode, string $message, array $details = []): JsonResponse
    {
        return response()->json([
            'success' => false,
            'error_code' => $errorCode,
            'message' => $message,
            'timestamp' => Carbon::now()->toISOString(),
            'details' => $details
        ], 400);
    }
}