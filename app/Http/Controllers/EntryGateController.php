<?php
// app/Http/Controllers/EntryGateController.php
namespace App\Http\Controllers;

use App\Services\EntryGateService;
use Illuminate\Http\Request;

class EntryGateController extends Controller
{
    protected EntryGateService $entryGateService;

    public function __construct(EntryGateService $entryGateService)
    {
        $this->entryGateService = $entryGateService;
    }

    /**
     * Process Vehicle Entry
     */
    public function processEntry(Request $request)
    {
        $validated = $request->validate([
            'tag_id' => 'required|string',
            'lane_id' => 'required|string',
            'plaza_id' => 'required|string'
        ]);

        $result = $this->entryGateService->processVehicleEntry(
            $validated['tag_id'],
            $validated['lane_id'],
            $validated['plaza_id']
        );

        return response()->json($result);
    }
}