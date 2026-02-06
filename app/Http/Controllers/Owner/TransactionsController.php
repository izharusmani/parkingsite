<?php

namespace App\Http\Controllers\Owner;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\RateChart;
use App\ParkingSpace;
use App\VehicleType;
use Illuminate\Support\Facades\Auth;

class TransactionsController extends Controller
{
    /**
     * Display a listing of the transactions for the authenticated owner.
     */
    public function index()
    {
        $ownerId = Auth::guard('owner')->user()->id;

        $transactions = Transaction::whereHas('parkingSpace', function ($query) use ($ownerId) {
            $query->where('owner_id', $ownerId);
        })->with(['rateChart.vehicleType', 'rateChart.parkingHours', 'parkingSpace'])->get();

        return view('owner.transaction.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        $ownerId = Auth::guard('owner')->user()->id;

        $rateCharts = RateChart::whereHas('parkingSpace', function ($query) use ($ownerId) {
            $query->where('owner_id', $ownerId);
        })->with(['vehicleType', 'parkingHours'])->get();

        $vehicleTypes = VehicleType::all(); 
        $parkingSpaces = ParkingSpace::where('owner_id', $ownerId)->get();

        return view('owner.transaction.create', compact('rateCharts', 'vehicleTypes', 'parkingSpaces'));
    }

    /**
     * Store a newly created transaction for the authenticated owner.
     */
    public function store(Request $request)
    {
        $ownerId = Auth::guard('owner')->user()->id;

        $request->validate([
            'vehicle_id'       => 'required|exists:vehicle_type,id',
            'parking_space_id' => 'required|exists:parking_space,id',
            'vehicle_number'   => 'required|string|max:20',
            'in_time'          => 'required|date_format:H:i',
            'out_time'         => 'nullable|date_format:H:i|after:in_time',
            'actual_amount'    => 'required|numeric|min:0',
            'collected_amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
        ]);

        // Ensure parking space belongs to the owner
        $parkingSpace = ParkingSpace::where('id', $request->parking_space_id)
            ->where('owner_id', $ownerId)
            ->firstOrFail();

        $inTime = \Carbon\Carbon::parse($request->in_time);
        $outTime = $request->out_time ? \Carbon\Carbon::parse($request->out_time) : null;

        $rateCharts = RateChart::where('vehicle_id', $request->vehicle_id)
            ->whereHas('parkingSpace', function ($query) use ($ownerId) {
                $query->where('owner_id', $ownerId);
            })
            ->whereTime('from_time', '<=', $inTime->format('H:i:s'))
            ->whereTime('to_time', '>=', $outTime ? $outTime->format('H:i:s') : $inTime->format('H:i:s'))
            ->orderBy('from_time', 'asc')
            ->get();

        $actualAmount = $rateCharts->sum('rate');

        Transaction::create([
            'vehicle_id'       => $request->vehicle_id,
            'parking_space_id' => $parkingSpace->id,
            'user_id'          => $ownerId, // Assigning owner as the user
            'vehicle_number'   => $request->vehicle_number,
            'in_time'          => $request->in_time,
            'out_time'         => $request->out_time,
            'actual_amount'    => $actualAmount,
            'collected_amount' => $request->collected_amount,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->route('transaction.index')->with('success', 'Transaction added successfully.');
    }

    /**
     * Show the form for editing the specified transaction.
     */
    public function edit(Transaction $transaction)
    {
        $ownerId = Auth::guard('owner')->user()->id;

        // Ensure the transaction belongs to the owner
        if ($transaction->parkingSpace->owner_id !== $ownerId) {
            return redirect()->route('transaction.index')->with('error', 'Unauthorized action.');
        }

        $rateCharts = RateChart::whereHas('parkingSpace', function ($query) use ($ownerId) {
            $query->where('owner_id', $ownerId);
        })->with(['vehicleType', 'parkingHours'])->get();

        $vehicleTypes = VehicleType::all();
        $parkingSpaces = ParkingSpace::where('owner_id', $ownerId)->get();

        return view('owner.transaction.edit', compact('transaction', 'rateCharts', 'vehicleTypes', 'parkingSpaces'));
    }

    /**
     * Update the specified transaction for the authenticated owner.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $ownerId = Auth::guard('owner')->user()->id;

        if ($transaction->parkingSpace->owner_id !== $ownerId) {
            return redirect()->route('transaction.index')->with('error', 'Unauthorized action.');
        }

        $request->merge([
            'in_time' => \Carbon\Carbon::parse($request->in_time)->format('H:i'),
            'out_time' => $request->out_time ? \Carbon\Carbon::parse($request->out_time)->format('H:i') : null,
        ]);

        $request->validate([
            'vehicle_id'       => 'required|exists:vehicle_type,id',
            'parking_space_id' => 'required|exists:parking_space,id',
            'vehicle_number'   => 'required|string|max:20',
            'in_time'          => 'required|date_format:H:i',
            'out_time'         => 'nullable|date_format:H:i|after:in_time',
            'actual_amount'    => 'required|numeric|min:0',
            'collected_amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
        ]);

        $transaction->update([
            'vehicle_id'       => $request->vehicle_id,
            'parking_space_id' => $request->parking_space_id,
            'user_id'          => $ownerId, // Assigning owner as the user
            'vehicle_number'   => $request->vehicle_number,
            'in_time'          => $request->in_time,
            'out_time'         => $request->out_time,
            'actual_amount'    => $request->actual_amount,
            'collected_amount' => $request->collected_amount,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->route('transaction.index')->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified transaction for the authenticated owner.
     */
    public function destroy(Transaction $transaction)
    {
        $ownerId = Auth::guard('owner')->user()->id;

        if ($transaction->parkingSpace->owner_id !== $ownerId) {
            return redirect()->route('transaction.index')->with('error', 'Unauthorized action.');
        }

        $transaction->delete();
        return redirect()->route('transaction.index')->with('success', 'Transaction deleted successfully.');
    }
}
