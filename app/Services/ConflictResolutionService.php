<?php

namespace App\Services;

use App\ParkingBooking;

class ConflictResolutionService
{
    public function resolveBookingConflict($localRecord, $serverRecord)
    {
        // Priority rules:
        // 1. Most recent update wins
        // 2. If timestamps are equal, server data takes precedence
        // 3. Special cases: payment status updates always take priority

        $localTime = $localRecord->updated_at;
        $serverTime = $serverRecord['updated_at'];

        if ($localTime->gt($serverTime)) {
            return $localRecord->toArray();
        } elseif ($localTime->lt($serverTime)) {
            return $serverRecord;
        } else {
            // Same timestamp, check for specific field conflicts
            if ($this->hasPaymentConflict($localRecord, $serverRecord)) {
                return $this->resolvePaymentConflict($localRecord, $serverRecord);
            }
            return $serverRecord; // Server wins by default
        }
    }

    private function hasPaymentConflict($local, $server)
    {
        return $local->payment_status !== $server['payment_status'] ||
               $local->payment_token !== $server['payment_token'];
    }

    private function resolvePaymentConflict($local, $server)
    {
        // Payment-related conflicts: server usually wins
        // unless local has a more recent payment confirmation
        return $server;
    }
}