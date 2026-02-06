<?php

namespace App\Http\Controllers;

use App\Services\CosecService;
use Illuminate\Http\Request;

class BarrierController extends Controller
{
    protected $cosec;

    public function __construct(CosecService $cosec)
    {
        $this->cosec = $cosec;
    }

    public function openBarrier()
    {
        $result = $this->cosec->unlockDoor();
        return $this->formatResponse($result, 'Barrier opened successfully');
    }

    public function closeBarrier()
    {
        $result = $this->cosec->lockDoor();
        return $this->formatResponse($result, 'Barrier closed successfully');
    }

    public function barrierStatus()
    {
        $result = $this->cosec->normalizeDoor();
        return $this->formatResponse($result, 'Barrier status retrieved');
    }

    public function testConnection()
    {
        $result = $this->cosec->testConnection();
        return $this->formatResponse($result, 'Connection test completed');
    }

    /**
     * Format consistent API response
     */
    private function formatResponse($result, $successMessage)
    {
        $response = [
            'success' => $result['success'] ?? false,
            'message' => $result['success'] ? $successMessage : 'Operation failed',
            'timestamp' => now()->toISOString(),
        ];

        if (isset($result['status'])) {
            $response['http_status'] = $result['status'];
        }

        if (isset($result['body'])) {
            $response['device_response'] = $result['body'];
        }

        if (isset($result['error'])) {
            $response['error'] = $result['error'];
        }

        return response()->json($response, $result['success'] ? 200 : 500);
    }
}