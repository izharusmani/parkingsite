<?php
// app/Http/Controllers/ExitGateController.php
namespace App\Http\Controllers;

use App\Services\ExitGateService;
use Illuminate\Http\Request;

class ExitGateController extends Controller
{
    protected ExitGateService $exitGateService;

    public function __construct(ExitGateService $exitGateService)
    {
        $this->exitGateService = $exitGateService;
    }

    /**
     * Process Vehicle Exit and Payment
     */
    public function processExit(Request $request)
    {
        $validated = $request->validate([
            'tag_id' => 'required|string',
            'lane_id' => 'required|string',
            'plaza_id' => 'required|string',
            'vehicle_reg_no' => 'required|string',
            'parking_duration' => 'required|integer|min:1' // in minutes
        ]);

        $result = $this->exitGateService->processVehicleExit($validated);

        return response()->json($result);
    }
}