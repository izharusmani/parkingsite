<?php

namespace App\Http\Controllers;

use App\Models\PosRefund;
use App\Models\PosTransaction;
use Illuminate\Http\Request;

class PosRefundController extends Controller
{
    public function index()
    {
        $refunds = PosRefund::with('transaction')->latest()->paginate(15);
        return view('pos_refunds.index', compact('refunds'));
    }

    public function create()
    {
        $transactions = PosTransaction::all(); // For select dropdown if needed
        return view('pos_refunds.create', compact('transactions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pos_transaction_id' => 'required|exists:pos_transactions,id',
            'refund_amount' => 'required|numeric',
            'refund_reason' => 'nullable|string|max:255',
            'refund_status' => 'nullable|string|max:50',
            'refund_reference' => 'nullable|string|max:255',
            'refunded_at' => 'nullable|date',
            'chargeback_status' => 'nullable|string|max:50',
            'chargeback_notes' => 'nullable|string',
        ]);

        //dd($request);

        PosRefund::create($validated);

        return redirect()->route('pos-refunds.index')->with('success', 'Refund created successfully.');
    }

    public function edit(PosRefund $posRefund)
    {
        $transactions = PosTransaction::all();
        return view('pos_refunds.edit', compact('posRefund', 'transactions'));
    }

    public function update(Request $request, PosRefund $posRefund)
    {
        $validated = $request->validate([
            'pos_transaction_id' => 'required|exists:pos_transactions,id',
            'refund_amount' => 'required|numeric',
            'refund_reason' => 'nullable|string|max:255',
            'refund_status' => 'nullable|string|max:50',
            'refund_reference' => 'nullable|string|max:255',
            'refunded_at' => 'nullable|date',
            'chargeback_status' => 'nullable|string|max:50',
            'chargeback_notes' => 'nullable|string',
        ]);

        $posRefund->update($validated);

        return redirect()->route('pos-refunds.index')->with('success', 'Refund updated successfully.');
    }

    public function destroy(PosRefund $posRefund)
    {
        $posRefund->delete();
        return redirect()->route('pos-refunds.index')->with('success', 'Refund deleted successfully.');
    }
}
