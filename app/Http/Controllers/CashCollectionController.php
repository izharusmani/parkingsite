<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CashCollection;
use App\Models\ParkingOwner;
use Carbon\Carbon;

class CashCollectionController extends Controller
{
    /**
     * Display a listing of the cash collections.
     */
    public function index()
    {
        $collections  = CashCollection::with('parkingOwner')->get();
        return view('cashcollection.index', compact('collections'));
    }

    /**
     * Show the form for creating a new cash collection entry.
     */
    public function create()
    {
        $parkingOwners = ParkingOwner::all();
        $collectedDays = CashCollection::pluck('daily_closure_date')->toArray(); // Fix: Match the store function

        return view('cashcollection.create', compact('parkingOwners', 'collectedDays'));
    }

    /**
     * Store a newly created cash collection entry.
     */
    public function store(Request $request)
    {
        $request->validate([
            'parking_owner_id' => 'required|exists:parking_owner,id',
            'daily_closure_amount' => 'required|numeric|min:0',
            'actual_collected_amount' => 'required|numeric|min:0',
            'daily_closure_date' => 'required|date|unique:cash_collections,daily_closure_date,NULL,id,parking_owner_id,' . $request->parking_owner_id,
            'remarks' => 'nullable|string|max:255',
        ]);

        // Auto-calculate due amount
        $dueAmount = $request->daily_closure_amount - $request->actual_collected_amount;

        CashCollection::create([
            'parking_owner_id' => $request->parking_owner_id,
            'daily_closure_amount' => $request->daily_closure_amount,
            'actual_collected_amount' => $request->actual_collected_amount,
            'due_amount' => $dueAmount,
            'daily_closure_date' => $request->daily_closure_date,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('cashcollections.index')->with('success', 'Cash collection recorded successfully.');
    }

    /**
     * Show the form for editing the specified cash collection entry.
     */
    public function edit($id)
    {
        $cashCollection = CashCollection::findOrFail($id);
        $parkingOwners = ParkingOwner::all();

        // Fetch all collected days to disable them in the datepicker (except the current one being edited)
        $collectedDays = CashCollection::where('id', '!=', $id)->pluck('daily_closure_date')->toArray();

        return view('cashcollection.edit', compact('cashCollection', 'parkingOwners', 'collectedDays'));
    }

    /**
     * Update the specified cash collection entry.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'parking_owner_id' => 'required|exists:parking_owner,id',
            'daily_closure_amount' => 'required|numeric|min:0',
            'actual_collected_amount' => 'required|numeric|min:0',
            'daily_closure_date' => 'required|date|unique:cash_collections,daily_closure_date,' . $id . ',id,parking_owner_id,' . $request->parking_owner_id,
            'remarks' => 'nullable|string|max:255',
        ]);

        $cashCollection = CashCollection::findOrFail($id);
        
        // Auto-calculate due amount
        $dueAmount = $request->daily_closure_amount - $request->actual_collected_amount;

        $cashCollection->update([
            'parking_owner_id' => $request->parking_owner_id,
            'daily_closure_amount' => $request->daily_closure_amount,
            'actual_collected_amount' => $request->actual_collected_amount,
            'due_amount' => $dueAmount,
            'daily_closure_date' => $request->daily_closure_date,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('cashcollections.index')->with('success', 'Cash collection updated successfully.');
    }

    /**
     * Remove the specified cash collection entry.
     */
    public function destroy($id)
    {
        $cashCollection = CashCollection::findOrFail($id);
        $cashCollection->delete();

        return redirect()->route('cashcollections.index')->with('success', 'Cash collection deleted successfully.');
    }

    function getDailyTransactionAmount(Request $request){
        $date = $request->date;

        // Sum the collected amount for the selected date
        $totalCollectedAmount = \DB::table('transactions')
            ->whereDate('transaction_date', $date)
            ->sum('collected_amount');

        return response()->json(['collected_amount' => $totalCollectedAmount]);
    }

    public function getCollectedDates()
    {
        $collectedDates = CashCollection::pluck('daily_closure_date')->toArray();
        return response()->json($collectedDates);
    }
}
