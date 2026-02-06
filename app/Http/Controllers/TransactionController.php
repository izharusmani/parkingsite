<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\RateChart;
use App\AppUsers; // Ensure correct namespace
use App\VehicleType;
use App\ParkingSpace;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index()
    {
        $transactions = Transaction::with(['rateChart.vehicleType', 'rateChart.parkingHours', 'user', 'parkingSpace'])->get();
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        $rateCharts = RateChart::with(['vehicleType', 'parkingHours'])->get();
        $users = AppUsers::all();
        $vehicleTypes = VehicleType::all(); // Fetch vehicle types
        $parkingSpaces = ParkingSpace::all();

        return view('transactions.create', compact('rateCharts', 'users', 'vehicleTypes', 'parkingSpaces'));
    }

    /**
     * Store a newly created transaction in storage.
     */
    public function store(Request $request)
    {
        
        $request->validate([
            'vehicle_id'     => 'required|exists:vehicle_type,id',
            'parking_space_id' => 'required|exists:parking_space,id',
            'user_id'          => 'required|exists:app_users,id',
            'vehicle_number'   => 'required|string|max:20',
            'in_time'          => 'required|date_format:H:i', 
            'out_time'         => 'required|date_format:H:i|after:in_time', 
            'actual_amount'    => 'required|numeric|min:0', // Pre-filled from RateChart
            'collected_amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
        ]);

        

        // Convert in_time and out_time to Carbon instances
        $inTime = \Carbon\Carbon::parse($request->in_time);
        $outTime = \Carbon\Carbon::parse($request->out_time);

        // Fetch applicable rates based on in_time & out_time
        $rateCharts = RateChart::where('vehicle_id', $request->vehicle_id)
            ->whereTime('from_time', '<=', $inTime->format('H:i:s'))
            ->whereTime('to_time', '>=', $outTime->format('H:i:s'))
            ->orderBy('from_time', 'asc')
            ->get();

        $actualAmount = 0;

        // Loop through rate chart entries and sum up applicable rates
        foreach ($rateCharts as $rate) {
            $actualAmount += $rate->rate;
        }

        // If no matching rate is found, apply the closest available rate
        if ($actualAmount == 0) {
            $actualAmount = optional($rateCharts->first())->rate ?? 0;
        }

        Transaction::create([
            'vehicle_id'     => $request->vehicle_id,
            'parking_space_id' => $request->parking_space_id,
            'user_id'          => $request->user_id,
            'vehicle_number'   => $request->vehicle_number,
            'in_time'          => $request->in_time,
            'out_time'         => $request->out_time,
            'actual_amount'    => $request->actual_amount, //$actualAmount, // Prefilled value
            'collected_amount' => $request->collected_amount,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction added successfully.');
    }

    /**
     * Show the form for editing the specified transaction.
     */
    public function edit(Transaction $transaction)
    {
        $rateCharts = RateChart::with(['vehicleType', 'parkingHours'])->get();
        $users = AppUsers::all();
        $vehicleTypes = VehicleType::all();
        $parkingSpaces = ParkingSpace::all();

        return view('transactions.edit', compact('transaction', 'rateCharts', 'users', 'vehicleTypes', 'parkingSpaces'));
    }

    /**
     * Update the specified transaction in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //dd($request->all());

        $request->merge([
            'in_time' => \Carbon\Carbon::parse($request->in_time)->format('H:i'),
            'out_time' => \Carbon\Carbon::parse($request->out_time)->format('H:i'),
        ]);

        $request->validate([
            'vehicle_id'       => 'required|exists:vehicle_type,id',
            'parking_space_id' => 'required|exists:parking_space,id',
            'user_id'          => 'required|exists:app_users,id',
            'vehicle_number'   => 'required|string|max:20',
            'in_time'          => 'required|date_format:H:i', 
            'out_time'         => 'required|date_format:H:i|after:in_time', 
            'actual_amount'    => 'required|numeric|min:0',
            'collected_amount' => 'required|numeric|min:0',
            'transaction_date' => 'required|date',
        ]);

        // Convert in_time and out_time to Carbon instances
        $inTime = \Carbon\Carbon::parse($request->in_time);
        $outTime = \Carbon\Carbon::parse($request->out_time);

        // Fetch applicable rates based on in_time & out_time
        $rateCharts = RateChart::where('vehicle_id', $request->vehicle_id)
            ->whereTime('from_time', '<=', $inTime->format('H:i:s'))
            ->whereTime('to_time', '>=', $outTime->format('H:i:s'))
            ->orderBy('from_time', 'asc')
            ->get();

        $actualAmount = 0;

        // Loop through rate chart entries and sum up applicable rates
        foreach ($rateCharts as $rate) {
            $actualAmount += $rate->rate;
        }

        // If no matching rate is found, apply the closest available rate
        if ($actualAmount == 0) {
            $actualAmount = optional($rateCharts->first())->rate ?? 0;
        }

        // Update transaction
        $transaction->update([
            'vehicle_id'       => $request->vehicle_id,
            'parking_space_id' => $request->parking_space_id,
            'user_id'          => $request->user_id,
            'vehicle_number'   => $request->vehicle_number,
            'in_time'          => $request->in_time,
            'out_time'         => $request->out_time,
            'actual_amount'    => $request->actual_amount, //$actualAmount,
            'collected_amount' => $request->collected_amount,
            'transaction_date' => $request->transaction_date,
        ]);

        return redirect()->route('transactions.index')->with('success', 'Transaction updated successfully.');
    }

    /**
     * Remove the specified transaction from storage.
     */
    public function destroy(Transaction $transaction)
    {
        if (!$transaction) {
            return redirect()->route('transactions.index')->with('error', 'Transaction not found.');
        }

        $transaction->delete();
        return redirect()->route('transactions.index')->with('success', 'Transaction deleted successfully.');
    }
}
