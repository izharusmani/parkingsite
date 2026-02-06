<?php
// app/Services/ExitGateService.php
namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use App\Models\Transaction;

class ExitGateService
{
    protected TollPlazaService $tollPlazaService;

    public function __construct(TollPlazaService $tollPlazaService)
    {
        $this->tollPlazaService = $tollPlazaService;
    }

    public function processVehicleExit(array $data): array
    {
        try {
            // Find the active parking transaction
            $parkingTransaction = Transaction::where('tag_id', $data['tag_id'])
                ->where('status', 'ACTIVE')
                ->where('type', 'PARKING_ENTRY')
                ->first();

            if (!$parkingTransaction) {
                return [
                    'success' => false,
                    'message' => 'No active parking session found',
                    'allow_exit' => false
                ];
            }

            // Calculate parking duration and fee
            $duration = $this->calculateParkingDuration($parkingTransaction->in_time);
            $amount = $this->calculateParkingFee($duration, $parkingTransaction->vehicleType->name ?? 'CAR');

            // Process payment via Toll Plaza API
            $paymentResult = $this->processTagPayment($parkingTransaction, $amount, $data);

            if ($paymentResult['success']) {
                // Update parking transaction
                $this->completeParkingTransaction($parkingTransaction, $amount, $paymentResult);

                return [
                    'success' => true,
                    'message' => 'Payment successful',
                    'allow_exit' => true,
                    'approval_num' => $paymentResult['approval_num'],
                    'amount' => $amount,
                    'duration' => $duration
                ];
            }

            return [
                'success' => false,
                'message' => 'Payment failed: ' . ($paymentResult['error'] ?? 'Unknown error'),
                'allow_exit' => false,
                'amount' => $amount
            ];

        } catch (\Exception $e) {
            Log::error("Exit processing failed", [
                'tag_id' => $data['tag_id'],
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'System error',
                'allow_exit' => false
            ];
        }
    }

    private function processTagPayment(Transaction $transaction, float $amount, array $data): array
    {
        $paymentData = [
            'txn_id' => uniqid('PAY_'),
            'plaza_id' => $data['plaza_id'],
            'lane_id' => $data['lane_id'],
            'tag_id' => $data['tag_id'],
            'vehicle_reg_no' => $transaction->vehicle_number,
            'amount' => $amount
        ];

        $result = $this->tollPlazaService->processPayment($paymentData);

        if ($result['success']) {
            return [
                'success' => true,
                'approval_num' => $result['data']['approvalNum'],
                'transaction_id' => $result['transaction_id']
            ];
        }

        return ['success' => false, 'error' => $result['error']];
    }

    private function completeParkingTransaction(Transaction $transaction, float $amount, array $paymentResult): void
    {
        $transaction->update([
            'out_time' => now(),
            'actual_amount' => $amount,
            'collected_amount' => $amount,
            'status' => 'COMPLETED',
            'approval_num' => $paymentResult['approval_num'],
            'payment_mode' => 'Tag'
        ]);

        // Free up the parking space
        if ($transaction->parkingSpace) {
            $transaction->parkingSpace->update(['is_occupied' => false]);
        }
    }

    private function calculateParkingDuration($entryTime): int
    {
        return now()->diffInMinutes($entryTime);
    }

    private function calculateParkingFee(int $duration, string $vehicleClass): float
    {
        $rates = [
            'CAR' => 50, // ₹50 per hour
            'BIKE' => 20,
            'TRUCK' => 100
        ];

        $hourlyRate = $rates[$vehicleClass] ?? $rates['CAR'];
        $hours = ceil($duration / 60); // Convert minutes to hours

        return $hours * $hourlyRate;
    }
}