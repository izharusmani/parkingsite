@extends('layouts.app', ['title' => __('POS Transactions')], ['activePage' => 'pos-ransactions'])

@section('content')
@include('layouts.headers.header', [
  'class' => 'info',
  'title' => "POS Transactions",
  'description' => '',
  'icon' => 'fas fa-receipt',
  'breadcrumb' => [['text' => 'POS Transactions']]
])

    <div class="container-fluid mt--4">
        <div class="card shadow">
            <div class="card-header border-0 d-flex justify-content-between align-items-center">
                <h3 class="mb-0">All Transactions</h3>
                <a href="{{ route('pos-transactions.create') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus"></i> Add Transaction
                </a>
            </div>

            <div class="table-responsive p-3">
                <table class="table align-items-center table-flush table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Amount</th>
                            <th>Payment Mode</th>
                            <th>Status</th>
                            <th>Payment Time</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr>
                                <td>{{ $trx->order_id }}</td>
                                <td>{{ number_format($trx->amount, 2) }} {{ $trx->currency }}</td>
                                <td>{{ ucfirst($trx->payment_mode) ?? '-' }}</td>
                                <td>
                                    <span class="badge badge-{{ $trx->settlement_status === 'settled' ? 'success' : 'warning' }}">
                                        {{ ucfirst($trx->settlement_status) ?? 'Pending' }}
                                    </span>
                                </td>
                                <td>{{ $trx->payment_time ? $trx->payment_time->format('d M Y h:i A') : '-' }}</td>
                                <td>
                                    <a href="{{ route('pos-transactions.show', $trx->id) }}" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('pos-transactions.edit', $trx->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('pos-transactions.destroy', $trx->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this transaction?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted">No transactions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3">
                    {{ $transactions->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
