<?php

namespace App\Http\Controllers\Owner;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CashCollection;
use App\Models\ParkingOwner;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CashCollectionsController extends Controller
{
    /**
     * Display a listing of the cash collections for the authenticated owner.
     */
    public function index()
    {
        $ownerId = Auth::guard('owner')->user()->id;
        
        $collections = CashCollection::where('parking_owner_id', $ownerId)->with('parkingOwner')->get();
        
        return view('owner.cashcollection.index', compact('collections'));
    }

    /**
     * Show the form for creating a new cash collection entry.
     */
    public function create()
    {
        $ownerId = Auth::guard('owner')->user()->id;
        $parkingOwners = ParkingOwner::where('id', $ownerId)->get();
        $collectedDays = CashCollection::where('parking_owner_id', $ownerId)->pluck('daily_closure_date')->toArray();

        return view('owner.cashcollection.create', compact('parkingOwners', 'collectedDays'));
    }

    /**
     * Store a newly created cash collection entry.
     */
    public function store(Request $request)
    {
        $ownerId = Auth::guard('owner')->user()->id;
        
        $request->validate([
            'daily_closure_amount' => 'required|numeric|min:0',
            'actual_collected_amount' => 'required|numeric|min:0',
            'daily_closure_date' => 'required|date|unique:cash_collections,daily_closure_date,NULL,id,parking_owner_id,' . $ownerId,
            'remarks' => 'nullable|string|max:255',
        ]);

        // Auto-calculate due amount
        $dueAmount = $request->daily_closure_amount - $request->actual_collected_amount;

        CashCollection::create([
            'parking_owner_id' => $ownerId,
            'daily_closure_amount' => $request->daily_closure_amount,
            'actual_collected_amount' => $request->actual_collected_amount,
            'due_amount' => $dueAmount,
            'daily_closure_date' => $request->daily_closure_date,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('cash-collection.index')->with('success', 'Cash collection recorded successfully.');
    }

    /**
     * Show the form for editing the specified cash collection entry.
     */
    public function edit($id)
    {
        $ownerId = Auth::guard('owner')->user()->id;
        $cashCollection = CashCollection::where('id', $id)->where('parking_owner_id', $ownerId)->firstOrFail();
        $collectedDays = CashCollection::where('parking_owner_id', $ownerId)->where('id', '!=', $id)->pluck('daily_closure_date')->toArray();

        return view('owner.cashcollection.edit', compact('cashCollection', 'collectedDays'));
    }

    /**
     * Update the specified cash collection entry.
     */
    public function update(Request $request, $id)
    {
        $ownerId = Auth::guard('owner')->user()->id;
        $cashCollection = CashCollection::where('id', $id)->where('parking_owner_id', $ownerId)->firstOrFail();
        
        $request->validate([
            'daily_closure_amount' => 'required|numeric|min:0',
            'actual_collected_amount' => 'required|numeric|min:0',
            'daily_closure_date' => 'required|date|unique:cash_collections,daily_closure_date,' . $id . ',id,parking_owner_id,' . $ownerId,
            'remarks' => 'nullable|string|max:255',
        ]);

        $dueAmount = $request->daily_closure_amount - $request->actual_collected_amount;
        
        $cashCollection->update([
            'daily_closure_amount' => $request->daily_closure_amount,
            'actual_collected_amount' => $request->actual_collected_amount,
            'due_amount' => $dueAmount,
            'daily_closure_date' => $request->daily_closure_date,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('cash-collection.index')->with('success', 'Cash collection updated successfully.');
    }

    /**
     * Remove the specified cash collection entry.
     */
    public function destroy($id)
    {
        $ownerId = Auth::guard('owner')->user()->id;
        $cashCollection = CashCollection::where('id', $id)->where('parking_owner_id', $ownerId)->firstOrFail();
        $cashCollection->delete();

        return redirect()->route('cash-collection.index')->with('success', 'Cash collection deleted successfully.');
    }

    /**
     * Get the total collected amount for a given date for the authenticated owner.
     */
    public function getDailyTransactionAmount(Request $request)
    {
        try {
            $ownerId = Auth::guard('owner')->user()->id;
            $date = $request->date;

            if (!$date) {
                return response()->json(['error' => 'Date is required'], 400);
            }

            // Get all parking space IDs owned by this owner
            $parkingSpaceIds = DB::table('parking_space')
                ->where('owner_id', $ownerId)
                ->pluck('id'); // Get all IDs as an array

            if ($parkingSpaceIds->isEmpty()) {
                return response()->json(['collected_amount' => 0]); // No spaces found
            }

            // Calculate total collected amount for transactions linked to those spaces
            $totalCollectedAmount = DB::table('transactions')
                ->whereIn('parking_space_id', $parkingSpaceIds)
                ->whereDate('transaction_date', $date)
                ->sum('collected_amount');

            return response()->json(['collected_amount' => $totalCollectedAmount]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Something went wrong',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the collected dates for the authenticated owner.
     */
    public function getCollectedDates()
    {
        $owner = Auth::guard('owner')->user();

        if (!$owner) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $collectedDates = CashCollection::where('parking_owner_id', $owner->id)->pluck('daily_closure_date')->toArray();

        if (empty($collectedDates)) {
            return response()->json(['message' => 'No collected dates found', 'collected_dates' => []], 200);
        }

        return response()->json(['collected_dates' => $collectedDates], 200);
    }
}
