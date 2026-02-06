<?php

namespace App\Http\Controllers;

use App\Models\PosTransaction;
use Illuminate\Http\Request;

class PosTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = PosTransaction::latest()->paginate(15);
        return view('pos_transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pos_transactions.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        //dd($request);
        // Validation for all fields
        $validated = $request->validate([
            'order_id' => 'required|string|max:255|unique:pos_transactions',
            'amount' => 'required|numeric',
            'currency' => 'required|string|max:10',
            'payment_mode' => 'nullable|string|max:50',
            'customer_name' => 'nullable|string|max:255',
            'customer_contact' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'merchant_id' => 'nullable|string|max:255',
            'store_id' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'terminal_id' => 'nullable|string|max:255',
            'operator_name' => 'nullable|string|max:255',
            'operator_role' => 'nullable|string|max:255',
            'tokenized_card' => 'nullable|string|max:255',
            'upi_id' => 'nullable|string|max:255',
            'wallet_info' => 'nullable|string|max:255',
            'authorization_type' => 'nullable|string|max:50',
            'transaction_reference' => 'nullable|string|max:255',
            'authorization_code' => 'nullable|string|max:255',
            'settlement_status' => 'nullable|string|max:50',
            'receipt_data' => 'nullable|string',
            //'receipt_data' => 'nullable|json',
        ]);

        // Create the POS Transaction
        PosTransaction::create($request->all());

        return redirect()->route('pos-transactions.index')
            ->with('success', 'POS Transaction created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PosTransaction $posTransaction)
    {
        return view('pos_transactions.show', compact('posTransaction'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PosTransaction $posTransaction)
    {
        return view('pos_transactions.edit', compact('posTransaction'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PosTransaction $posTransaction)
    {
        // Validation for all fields
        $validated = $request->validate([
            'order_id' => 'required|string|max:255|unique:pos_transactions,order_id,' . $posTransaction->id,
            'amount' => 'required|numeric',
            'currency' => 'required|string|max:10',
            'payment_mode' => 'nullable|string|max:50',
            'customer_name' => 'nullable|string|max:255',
            'customer_contact' => 'nullable|string|max:20',
            'notes' => 'nullable|string',
            'merchant_id' => 'nullable|string|max:255',
            'store_id' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'terminal_id' => 'nullable|string|max:255',
            'operator_name' => 'nullable|string|max:255',
            'operator_role' => 'nullable|string|max:255',
            'tokenized_card' => 'nullable|string|max:255',
            'upi_id' => 'nullable|string|max:255',
            'wallet_info' => 'nullable|string|max:255',
            'authorization_type' => 'nullable|string|max:50',
            'transaction_reference' => 'nullable|string|max:255',
            'authorization_code' => 'nullable|string|max:255',
            'settlement_status' => 'nullable|string|max:50',
            'receipt_data' => 'nullable|string',
            //'receipt_data' => 'nullable|json',
        ]);

        // Update the POS Transaction
        $posTransaction->update($request->all());

        return redirect()->route('pos-transactions.index')
            ->with('success', 'POS Transaction updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PosTransaction $posTransaction)
    {
        $posTransaction->delete();

        return redirect()->route('pos-transactions.index')
            ->with('success', 'POS Transaction deleted successfully.');
    }
}
