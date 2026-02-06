<?php

namespace App\Http\Controllers;

use App\Models\Challan;
use App\Models\Pavti;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PavtiController extends Controller
{
    // public function index()
    // {
    //     $pavtis = Pavti::with('challan')->latest()->get();
    //     return view('pavtis.index', compact('pavtis'));
    // }

    public function index(Request $request)
    {
        $pavtis = Pavti::with(['challan.offenseLog'])
            ->when($request->receipt_number, fn($q) =>
                $q->where('receipt_number', 'like', '%' . $request->receipt_number . '%')
            )
            ->when($request->challan_number, fn($q) =>
                $q->whereHas('challan', fn($q) =>
                    $q->where('challan_number', 'like', '%' . $request->challan_number . '%')
                )
            )
            ->when($request->vehicle_number, fn($q) =>
                $q->whereHas('challan.offenseLog', fn($q) =>
                    $q->where('vehicle_number', 'like', '%' . $request->vehicle_number . '%')
                )
            )
            ->when($request->payment_date, fn($q) =>
                $q->whereDate('payment_date', $request->payment_date)
            )
            ->latest()
            ->get();

        return view('pavtis.index', compact('pavtis'));
    }

    public function create($challan_id)
    {
        $challan = Challan::findOrFail($challan_id);
        
        // Pass towing charge to the view if it's required
        $towingCharge = $challan->offenseLog->towing_charge ?? 0.00;
        
        return view('pavtis.create', compact('challan', 'towingCharge'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'challan_id' => 'required|unique:pavtis,challan_id',
            'amount_paid' => 'required|numeric',
            'payment_date' => 'required|date',
        ]);

        // Add the receipt number
        $data['receipt_number'] = 'RCT' . strtoupper(Str::random(8));

        // Create the Pavti record
        $pavti = Pavti::create($data);

        // Update challan status to paid
        Challan::where('id', $data['challan_id'])->update(['status' => 'paid']);

        // Optionally, update the amount paid in the Challan record (or other fields if needed)
        Challan::where('id', $data['challan_id'])->update([
            'amount_paid' => $data['amount_paid'],
        ]);

        return redirect()->route('challans.index')->with('success', 'Payment recorded successfully.');
    }

    public function edit(Pavti $pavti)
    {
        return view('pavtis.edit', compact('pavti'));
    }

    public function update(Request $request, Pavti $pavti)
    {
        $data = $request->validate([
            'amount_paid' => 'required|numeric',
            'payment_date' => 'required|date',
        ]);

        // Update the Pavti record
        $pavti->update($data);

        // Optionally update the Challan's payment status or other fields
        Challan::where('id', $pavti->challan_id)->update([
            'amount_paid' => $data['amount_paid'],
            'status' => 'paid',
        ]);

        return redirect()->route('pavtis.index')->with('success', 'Payment updated successfully.');
    }

    public function destroy(Pavti $pavti)
    {
        // Delete the Pavti record
        $pavti->delete();

        // Optionally revert challan status to pending
        Challan::where('id', $pavti->challan_id)->update(['status' => 'pending']);

        return back()->with('success', 'Payment record deleted.');
    }
}
