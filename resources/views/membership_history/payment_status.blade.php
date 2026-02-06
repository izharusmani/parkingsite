@extends('layouts.app', ['title' => __('Payment Status')], ['activePage' => 'membership-history'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Payment Status',
    'icon' => 'fas fa-money-check-alt',
    'breadcrumb' => [
        ['text' => 'Membership History', 'url' => route('membership-history.index')],
        ['text' => 'Payment Status']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Subscription #{{ $subscription->id }}</h4>
                    <a href="{{ route('membership-history.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
                <div class="card-body">
                    <p><strong>User:</strong> {{ $subscription->user->name ?? 'N/A' }}</p>
                    <p><strong>Plan:</strong> {{ $subscription->membershipPlan->planType->name ?? 'N/A' }}</p>
                    <p><strong>Start Date:</strong> {{ $subscription->start_date }}</p>
                    <p><strong>End Date:</strong> {{ $subscription->end_date }}</p>
                    <p><strong>Payment Method:</strong> {{ $subscription->payment_method ?? 'N/A' }}</p>
                    <p><strong>Transaction ID:</strong> {{ $subscription->transaction_id ?? 'N/A' }}</p>
                    <p><strong>Paid Amount:</strong> ₹{{ number_format($subscription->paid_amount, 2) ?? '0.00' }}</p>
                    <hr>
                    <h5>Payment Status:</h5>
                    <span class="badge badge-{{ $statusInfo['class'] }}">
                        {{ $statusInfo['label'] }}
                    </span>
                    <hr>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
