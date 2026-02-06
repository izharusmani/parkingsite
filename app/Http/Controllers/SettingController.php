<?php

namespace App\Http\Controllers;

use App\Services\ParkingSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SettingController extends Controller
{
    protected $parkingSyncService;

    public function __construct(ParkingSyncService $parkingSyncService)
    {
        $this->parkingSyncService = $parkingSyncService;
    }

    public function updateSyncSettings(Request $request)
    {
        // Your existing sync settings update logic
        return redirect()->back()->with('status', 'Sync settings updated successfully.');
    }

    public function forceSync(Request $request)
    {
        try {
            Log::info("🚀 Manual force sync initiated via web interface");
            
            // Use the API controller's method
            $apiController = new \App\Http\Controllers\Api\ParkingSyncApiController($this->parkingSyncService);
            $response = $apiController->manualSync($request);
            
            return response()->json(json_decode($response->getContent(), true));
            
        } catch (\Exception $e) {
            Log::error('Force sync failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSyncStatus(Request $request)
    {
        try {
            $status = $this->parkingSyncService->getSyncStatus();
            return response()->json([
                'success' => true,
                'status' => $status
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function clearSyncCache(Request $request)
    {
        try {
            $result = $this->parkingSyncService->clearAuthCache();
            return response()->json([
                'success' => true,
                'message' => 'Sync cache cleared successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function testServerConnection(Request $request)
    {
        try {
            $isAvailable = $this->parkingSyncService->isServerAvailable();
            return response()->json([
                'success' => true,
                'server_available' => $isAvailable
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }
}