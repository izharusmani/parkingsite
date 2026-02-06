@extends('layouts.app', ['title' => __('Add POS Transactions')], ['activePage' => 'pos-transactions'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "Add POS Transactions",
  'description' => '',
  'icon' => 'fas fa-receipt',
  'breadcrumb' => [['text' => 'Add POS Transactions']]
])

    <div class="container-fluid mt--4">
        <div class="card shadow">
            <div class="card-body">
                <form method="POST" action="{{ route('pos-transactions.store') }}">
                    @csrf

                    <div class="row">
                        <!-- Transaction Details -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Order ID <span class="text-danger">*</span></label>
                                <input type="text" name="order_id" class="form-control" required value="{{ old('order_id') }}">
                            </div>

                            <div class="form-group">
                                <label>Amount <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="amount" class="form-control" required value="{{ old('amount') }}">
                            </div>

                            <div class="form-group">
                                <label>Currency</label>
                                <input type="text" name="currency" class="form-control" value="{{ old('currency', 'INR') }}">
                            </div>

                            <div class="form-group">
                                <label>Payment Mode</label>
                                <select name="payment_mode" class="form-control">
                                    <option value="">-- Select --</option>
                                    <option value="card" {{ old('payment_mode') == 'card' ? 'selected' : '' }}>Card</option>
                                    <option value="upi" {{ old('payment_mode') == 'upi' ? 'selected' : '' }}>UPI</option>
                                    <option value="wallet" {{ old('payment_mode') == 'wallet' ? 'selected' : '' }}>Wallet</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Customer Name</label>
                                <input type="text" name="customer_name" class="form-control" value="{{ old('customer_name') }}">
                            </div>

                            <div class="form-group">
                                <label>Customer Contact</label>
                                <input type="text" name="customer_contact" class="form-control" value="{{ old('customer_contact') }}">
                            </div>
                        </div>

                        <!-- Merchant & Business Info -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Merchant ID (MID)</label>
                                <input type="text" name="merchant_id" class="form-control" value="{{ old('merchant_id') }}">
                            </div>

                            <div class="form-group">
                                <label>Store ID</label>
                                <input type="text" name="store_id" class="form-control" value="{{ old('store_id') }}">
                            </div>

                            <div class="form-group">
                                <label>Location</label>
                                <input type="text" name="location" class="form-control" value="{{ old('location') }}">
                            </div>

                            <div class="form-group">
                                <label>Terminal ID (TID)</label>
                                <input type="text" name="terminal_id" class="form-control" value="{{ old('terminal_id') }}">
                            </div>

                            <div class="form-group">
                                <label>Operator Name</label>
                                <input type="text" name="operator_name" class="form-control" value="{{ old('operator_name') }}">
                            </div>

                            <div class="form-group">
                                <label>Operator Role</label>
                                <input type="text" name="operator_role" class="form-control" value="{{ old('operator_role') }}">
                            </div>
                        </div>
                    </div>

                    <!-- Payment Methods & Authorization -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Tokenized Card</label>
                                <input type="text" name="tokenized_card" class="form-control" value="{{ old('tokenized_card') }}">
                            </div>

                            <div class="form-group">
                                <label>UPI ID</label>
                                <input type="text" name="upi_id" class="form-control" value="{{ old('upi_id') }}">
                            </div>

                            <div class="form-group">
                                <label>Wallet Info</label>
                                <input type="text" name="wallet_info" class="form-control" value="{{ old('wallet_info') }}">
                            </div>

                            <div class="form-group">
                                <label>Authorization Type</label>
                                <input type="text" name="authorization_type" class="form-control" value="{{ old('authorization_type') }}">
                            </div>
                        </div>

                        <!-- Receipt & Settlement Info -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Transaction Reference</label>
                                <input type="text" name="transaction_reference" class="form-control" value="{{ old('transaction_reference') }}">
                            </div>

                            <div class="form-group">
                                <label>Authorization Code</label>
                                <input type="text" name="authorization_code" class="form-control" value="{{ old('authorization_code') }}">
                            </div>

                            <div class="form-group">
                                <label>Settlement Status</label>
                                <select name="settlement_status" class="form-control">
                                    <option value="">-- Select --</option>
                                    <option value="settled" {{ old('settlement_status') == 'settled' ? 'selected' : '' }}>Settled</option>
                                    <option value="pending" {{ old('settlement_status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Receipt Data</label>
                                <textarea name="receipt_data" class="form-control" rows="3">{{ old('receipt_data') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Transaction Notes -->
                    <div class="form-group">
                        <label>Transaction Notes</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                    </div>

                    <div class="text-right">
                        <a href="{{ route('pos-transactions.index') }}" class="btn btn-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save Transaction</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
