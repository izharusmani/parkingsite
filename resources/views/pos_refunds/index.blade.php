@extends('layouts.app', ['title' => __('POS Refunds')], ['activePage' => 'pos-refunds'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'POS Refunds',
    'description' => '',
    'icon' => 'fas fa-undo',
    'breadcrumb' => [['text' => 'POS Refunds']]
])

<div class="container-fluid mt--4">
    <div class="card shadow">
        <div class="card-body">
            <div class="card-header border-0 d-flex justify-content-between align-items-center">
                <h3 class="mb-0">All Refunds</h3>
                <a href="{{ route('pos-refunds.create') }}" class="btn btn-primary mb-3">
                    <i class="fas fa-plus"></i> Add Refunds
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Transaction ID</th>
                            <th>Refund Amount</th>
                            <th>Refund Reason</th>
                            <th>Refund Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($refunds as $refund)
                            <tr>
                                <td>{{ $refund->pos_transaction_id }}</td>
                                <td>{{ $refund->refund_amount }}</td>
                                <td>{{ $refund->refund_reason }}</td>
                                <td>
                                    {{ $refund->refunded_at ? \Carbon\Carbon::parse($refund->refunded_at)->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    <a href="{{ route('pos-refunds.edit', $refund->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('pos-refunds.destroy', $refund->id) }}" method="POST" style="display:inline-block">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this refund?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                {{ $refunds->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
