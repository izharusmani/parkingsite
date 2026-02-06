<?php
// app/Http/Controllers/EntryGateController.php
namespace App\Http\Controllers;

use App\Services\TollPlazaService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EntryGateController extends Controller
{
    protected TollPlazaService $tollPlazaService;

    public function __construct(TollPlazaService $tollPlazaService)
    {
        $this->tollPlazaService = $tollPlazaService;
    }

    /**
     * Process Entry with Payment
     */
    public function processEntry(Request $request): JsonResponse
    {
        $request->validate([
            'tag_id' => 'required|string|min:10',
            'vehicle_number' => 'sometimes|string',
            'plaza_id' => 'required|string',
            'lane_id' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_mode' => 'sometimes|string|in:FASTAG,CASH' // FASTAG or CASH fallback
        ]);

        Log::info("Processing entry with payment", [
            'tag_id' => $request->tag_id,
            'plaza_id' => $request->plaza_id,
            'lane_id' => $request->lane_id,
            'amount' => $request->amount
        ]);

        try {
            // Step 1: Check if FASTag payment should be attempted
            if ($request->input('payment_mode', 'FASTAG') === 'FASTAG') {
                $paymentResult = $this->processFastagPayment($request);
                
                if ($paymentResult['success']) {
                    return $this->handleSuccessfulEntry($request, $paymentResult);
                }
                
                // If FASTag failed, check if we should fallback to cash
                if ($this->shouldFallbackToCash($paymentResult)) {
                    return $this->handleCashFallback($request, $paymentResult);
                }
                
                return $this->handleFailedEntry($request, $paymentResult);
            } else {
                // Direct cash payment
                return $this->handleCashPayment($request);
            }

        } catch (\Exception $e) {
            Log::error("Entry processing exception", [
                'tag_id' => $request->tag_id,
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Entry processing failed: ' . $e->getMessage(),
                'gate_action' => 'KEEP_CLOSED',
                'suggested_action' => 'Use cash payment or try again'
            ], 500);
        }
    }

    /**
     * Process FASTag Payment
     */
    private function processFastagPayment(Request $request): array
    {
        Log::info("Processing FASTag payment for entry", ['tag_id' => $request->tag_id]);

        $paymentData = [
            'plaza_id' => $request->plaza_id,
            'tag_id' => $request->tag_id,
            'amount' => $request->amount,
            'currency' => 'INR'
        ];

        // Use the enhanced payment method that includes all checks
        return $this->tollPlazaService->processParkingPaymentWithChecks($paymentData);
    }

    /**
     * Handle Successful Entry with FASTag Payment
     */
    private function handleSuccessfulEntry(Request $request, array $paymentResult): JsonResponse
    {
        $approvalNum = $paymentResult['data']['approvalNum'] ?? $paymentResult['data']['data']['resp']['approvalNum'] ?? null;
        $transactionId = $paymentResult['transaction_id'] ?? null;

        // Store entry record in database
        $entryRecord = $this->storeEntryRecord($request, $approvalNum, $transactionId, 'FASTAG', 'SUCCESS');

        Log::info("Entry processed successfully with FASTag payment", [
            'tag_id' => $request->tag_id,
            'approval_num' => $approvalNum,
            'entry_id' => $entryRecord->id
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Entry granted - FASTag payment successful',
            'gate_action' => 'OPEN',
            'payment_method' => 'FASTAG',
            'data' => [
                'entry_id' => $entryRecord->id,
                'approval_number' => $approvalNum,
                'transaction_id' => $transactionId,
                'amount' => $request->amount,
                'entry_time' => Carbon::now()->toISOString(),
                'tag_id' => $request->tag_id
            ]
        ]);
    }

    /**
     * Handle Cash Fallback
     */
    private function handleCashFallback(Request $request, array $paymentResult): JsonResponse
    {
        Log::info("Falling back to cash payment", [
            'tag_id' => $request->tag_id,
            'fastag_error' => $paymentResult['error'] ?? 'Unknown error'
        ]);

        // Store entry record with cash payment
        $entryRecord = $this->storeEntryRecord($request, null, null, 'CASH', 'PENDING');

        return response()->json([
            'success' => true,
            'message' => 'Please use cash payment - FASTag payment failed',
            'gate_action' => 'OPEN', // Or keep closed based on your business rules
            'payment_method' => 'CASH',
            'fastag_error' => $paymentResult['error'] ?? null,
            'data' => [
                'entry_id' => $entryRecord->id,
                'amount' => $request->amount,
                'entry_time' => Carbon::now()->toISOString()
            ]
        ]);
    }

    /**
     * Handle Failed Entry (No fallback)
     */
    private function handleFailedEntry(Request $request, array $paymentResult): JsonResponse
    {
        Log::error("Entry denied due to payment failure", [
            'tag_id' => $request->tag_id,
            'error' => $paymentResult['error'] ?? 'Unknown error'
        ]);

        // Store failed attempt
        $this->storeEntryRecord($request, null, null, 'FASTAG', 'FAILED', $paymentResult['error'] ?? null);

        return response()->json([
            'success' => false,
            'error' => 'Entry denied: ' . ($paymentResult['error'] ?? 'Payment failed'),
            'gate_action' => 'KEEP_CLOSED',
            'error_code' => $paymentResult['error_code'] ?? 'PAYMENT_FAILED',
            'suggested_action' => $this->getSuggestedAction($paymentResult['error_code'] ?? null)
        ], 400);
    }

    /**
     * Handle Direct Cash Payment
     */
    private function handleCashPayment(Request $request): JsonResponse
    {
        Log::info("Processing cash payment for entry", ['tag_id' => $request->tag_id]);

        $entryRecord = $this->storeEntryRecord($request, null, null, 'CASH', 'SUCCESS');

        return response()->json([
            'success' => true,
            'message' => 'Entry granted - Cash payment',
            'gate_action' => 'OPEN',
            'payment_method' => 'CASH',
            'data' => [
                'entry_id' => $entryRecord->id,
                'amount' => $request->amount,
                'entry_time' => Carbon::now()->toISOString()
            ]
        ]);
    }

    /**
     * Store Entry Record in Database
     */
    private function storeEntryRecord(Request $request, ?string $approvalNum, ?int $transactionId, string $paymentMethod, string $status, ?string $error = null)
    {
        return DB::table('parking_entries')->insertGetId([
            'tag_id' => $request->tag_id,
            'vehicle_number' => $request->vehicle_number,
            'plaza_id' => $request->plaza_id,
            'lane_id' => $request->lane_id,
            'amount' => $request->amount,
            'payment_method' => $paymentMethod,
            'approval_number' => $approvalNum,
            'transaction_id' => $transactionId,
            'status' => $status,
            'error_message' => $error,
            'entry_time' => Carbon::now(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

    /**
     * Determine if should fallback to cash
     */
    private function shouldFallbackToCash(array $paymentResult): bool
    {
        $nonRetryableErrors = [
            'INSUFFICIENT_FUNDS',
            'INVALID_TAG', 
            'BLACKLISTED_TAG',
            'EXPIRED_TAG'
        ];

        $errorCode = $paymentResult['error_code'] ?? null;
        
        // Fallback to cash for these errors, keep closed for others
        return in_array($errorCode, $nonRetryableErrors);
    }

    /**
     * Get suggested action based on error
     */
    private function getSuggestedAction(?string $errorCode): string
    {
        $actions = [
            'INSUFFICIENT_FUNDS' => 'Use cash payment',
            'INVALID_TAG' => 'Use cash payment',
            'BLACKLISTED_TAG' => 'Use cash payment',
            'EXPIRED_TAG' => 'Use cash payment',
            'NETWORK_ERROR' => 'Retry FASTag payment',
            'TIMEOUT' => 'Retry FASTag payment'
        ];

        return $actions[$errorCode] ?? 'Use cash payment';
    }
}