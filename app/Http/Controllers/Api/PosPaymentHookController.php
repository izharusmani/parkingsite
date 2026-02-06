<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PosTransaction;

class PosPaymentHookController extends Controller
{
    public function storeMosambee(Request $request)
    {
        return $this->storePayment($request, 'mosambee');
    }

    public function storeAndroid(Request $request)
    {
        return $this->storePayment($request, 'android');
    }

    /*private function storePayment(Request $request, $source)
    {
        $validated = $request->validate([
            'order_id'             => 'required|string|max:255',
            'amount'               => 'required|numeric',
            'currency'             => 'nullable|string|max:10',
            'payment_mode'         => 'nullable|string|max:50',
            'customer_name'        => 'nullable|string|max:255',
            'customer_contact'     => 'nullable|string|max:20',
            'notes'                => 'nullable|string',
            'merchant_id'          => 'nullable|string|max:255',
            'store_id'             => 'nullable|string|max:255',
            'location'             => 'nullable|string|max:255',
            'terminal_id'          => 'nullable|string|max:255',
            'operator_name'        => 'nullable|string|max:255',
            'operator_role'        => 'nullable|string|max:255',
            'tokenized_card'       => 'nullable|string|max:255',
            'upi_id'               => 'nullable|string|max:255',
            'wallet_info'          => 'nullable|string|max:255',
            'authorization_type'   => 'nullable|string|max:50',
            'transaction_reference'=> 'nullable|string|max:255',
            'authorization_code'   => 'nullable|string|max:255',
            'settlement_status'    => 'nullable|string|max:50',
            'receipt_data'         => 'nullable|array', // Accept JSON as array
            'payment_time'         => 'nullable|date',
            'device_ip'            => 'nullable|ip'
        ]);

        $validated['receipt_data'] = $validated['receipt_data'] ?? [];
        $validated['status'] = 'received';
        $validated['notes'] = ($validated['notes'] ?? '') . " (source: $source)";

        $transaction = PosTransaction::create($validated);

        return response()->json([
            'message' => 'Payment recorded successfully.',
            'transaction_id' => $transaction->id
        ], 201);
    }*/

    private function storePayment(Request $request, $source)
    {
        $payload = $request->all();

        // Standardized date/time format
        $paymentTime = null;
        if (!empty($payload['transactionDate']) && !empty($payload['transactionTime'])) {
            $paymentTime = date('Y-m-d H:i:s', strtotime(
                $payload['transactionDate'] . ' ' . $payload['transactionTime']
            ));
        } elseif (!empty($payload['transactionDate'])) {
            $paymentTime = date('Y-m-d H:i:s', strtotime($payload['transactionDate']));
        }

        // Prepare mapped data
        $mappedData = [
            'order_id'              => $payload['transactionID'] ?? null,
            'amount'                => isset($payload['transactionAmount']) ? (float) $payload['transactionAmount'] : null,
            'currency'              => $payload['currencyId'] ?? 'INR',
            'payment_mode'          => $payload['transactionMode'] ?? null,
            'customer_name'         => $payload['name'] ?? ($payload['cardHolderName'] ?? null),
            'customer_contact'      => null, // Not provided
            'notes'                 => ($payload['narration'] ?? '') . " (source: $source)",
            'merchant_id'           => $payload['merchantId'] ?? null,
            'store_id'              => null, // Optional / not in payload
            'location'              => trim(($payload['addressLine1'] ?? '') . ' ' . ($payload['addressLine2'] ?? '')),
            'terminal_id'           => $payload['transactionTerminalId'] ?? null,
            'operator_name'         => $payload['businessName'] ?? null,
            'operator_role'         => null, // Not provided
            'tokenized_card'        => $payload['transactionCardNumber'] ?? null,
            'upi_id'                => (str_contains($payload['transactionCardNumber'] ?? '', '@')) ? $payload['transactionCardNumber'] : null,
            'wallet_info'           => null, // Not provided
            'authorization_type'    => null, // Not provided
            'transaction_reference' => $payload['transactionRRN'] ?? null,
            'authorization_code'    => $payload['transactionAuthCode'] ?? null,
            'settlement_status'     => $payload['transactionStatus'] ?? null,
            'receipt_data'          => $payload,
            'payment_time'          => $paymentTime ?? now(),
            'device_ip'             => $request->ip(),
            'status'                => 'received',
        ];

        // Validate before inserting
        $validated = validator($mappedData, [
            'order_id'              => 'required|string|max:255|unique:pos_transactions,order_id',
            'amount'                => 'required|numeric',
            'currency'              => 'nullable|string|max:10',
            'payment_mode'          => 'nullable|string|max:50',
            'customer_name'         => 'nullable|string|max:255',
            'customer_contact'      => 'nullable|string|max:20',
            'notes'                 => 'nullable|string',
            'merchant_id'           => 'nullable|string|max:255',
            'store_id'              => 'nullable|string|max:255',
            'location'              => 'nullable|string|max:255',
            'terminal_id'           => 'nullable|string|max:255',
            'operator_name'         => 'nullable|string|max:255',
            'operator_role'         => 'nullable|string|max:255',
            'tokenized_card'        => 'nullable|string|max:255',
            'upi_id'                => 'nullable|string|max:255',
            'wallet_info'           => 'nullable|string|max:255',
            'authorization_type'    => 'nullable|string|max:50',
            'transaction_reference' => 'nullable|string|max:255',
            'authorization_code'    => 'nullable|string|max:255',
            'settlement_status'     => 'nullable|string|max:50',
            'receipt_data'          => 'nullable|array',
            'payment_time'          => 'nullable|date',
            'device_ip'             => 'nullable|ip',
            'status'                => 'required|string|max:50',
        ])->validate();

        $transaction = \App\Models\PosTransaction::create($validated);

        return response()->json([
            'status' => 200,
            'message' => 'success',
            'Merchant_refTxnId' => $transaction->order_id
        ], 200);
    }


    public function checkPaymentStatus(Request $request)
    {
        $request->validate([
            'order_id' => 'required|string'
        ]);

        $transaction = PosTransaction::where('order_id', $request->order_id)->first();

        if (!$transaction) {
            return response()->json([
                'status' => 'not_found',
                'paid' => false,
                'message' => 'Payment not found for this order ID.'
            ], 404);
        }

        $isPaid = in_array($transaction->status, ['received', 'success', 'completed']);

        return response()->json([
            'status' => $isPaid ? 'paid' : 'pending',
            'paid' => $isPaid,
            'message' => $isPaid ? 'Payment received successfully.' : 'Waiting for payment.',
            'transaction' => $isPaid ? $transaction : null,
        ]);
    }
}
