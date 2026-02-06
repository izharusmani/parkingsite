@extends('layouts.app', ['title' => __('POS Transaction Details')], ['activePage' => 'pos-ransactions'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "POS Transaction Details",
  'description' => '',
  'icon' => 'fas fa-receipt',
  'breadcrumb' => [['text' => 'POS Transaction Details']]
])

    <div class="container-fluid mt--4">
        <div class="card shadow">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h4>Transaction Details</h4>
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Order ID:</strong> {{ $posTransaction->order_id }}</li>
                            <li class="list-group-item"><strong>Amount:</strong> {{ number_format($posTransaction->amount, 2) }} {{ $posTransaction->currency }}</li>
                            <li class="list-group-item"><strong>Payment Mode:</strong> {{ ucfirst($posTransaction->payment_mode ?? '-') }}</li>
                            <li class="list-group-item"><strong>Customer Name:</strong> {{ $posTransaction->customer_name ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Customer Contact:</strong> {{ $posTransaction->customer_contact ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Transaction Notes:</strong> {{ $posTransaction->notes ?? 'N/A' }}</li>
                        </ul>

                        <hr>

                        <h4>Merchant & Business Info</h4>
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Merchant ID:</strong> {{ $posTransaction->merchant_id ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Store ID:</strong> {{ $posTransaction->store_id ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Location:</strong> {{ $posTransaction->location ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Terminal ID:</strong> {{ $posTransaction->terminal_id ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Operator Name:</strong> {{ $posTransaction->operator_name ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Operator Role:</strong> {{ $posTransaction->operator_role ?? 'N/A' }}</li>
                        </ul>
                    </div>

                    <div class="col-md-6">
                        <h4>Payment Authorization</h4>
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Tokenized Card:</strong> {{ $posTransaction->tokenized_card ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>UPI ID:</strong> {{ $posTransaction->upi_id ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Wallet Info:</strong> {{ $posTransaction->wallet_info ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Authorization Type:</strong> {{ $posTransaction->authorization_type ?? 'N/A' }}</li>
                        </ul>

                        <hr>

                        <h4>Receipt & Settlement Info</h4>
                        <ul class="list-group">
                            <li class="list-group-item"><strong>Transaction Reference:</strong> {{ $posTransaction->transaction_reference ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Authorization Code:</strong> {{ $posTransaction->authorization_code ?? 'N/A' }}</li>
                            <li class="list-group-item"><strong>Settlement Status:</strong> {{ ucfirst($posTransaction->settlement_status) ?? 'N/A' }}</li>
                        </ul>

                        <hr>

                        <h4>Payment Receipt</h4>
                        <pre>{{ json_encode($posTransaction->receipt_data, JSON_PRETTY_PRINT) }}</pre>
                    </div>
                </div>

                <div class="text-right mt-4">
                    <a href="{{ route('pos-transactions.index') }}" class="btn btn-secondary">Back to Transactions</a>
                </div>
            </div>
        </div>
    </div>
@endsection
