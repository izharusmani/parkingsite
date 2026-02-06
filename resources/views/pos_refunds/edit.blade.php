@extends('layouts.app', ['title' => __('Edit POS Refund')], ['activePage' => 'pos-refunds'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit POS Refund',
    'description' => '',
    'icon' => 'fas fa-undo',
    'breadcrumb' => [['text' => 'Edit POS Refund']]
])

<div class="container-fluid mt--4">
    <div class="card shadow">
        <div class="card-body">
            <form action="{{ route('pos-refunds.update', $posRefund->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Transaction ID <span class="text-danger">*</span></label>
                    <input type="number" name="pos_transaction_id" class="form-control" required value="{{ old('pos_transaction_id', $posRefund->pos_transaction_id) }}">
                </div>

                <div class="form-group">
                    <label>Refund Amount <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" name="refund_amount" class="form-control" required value="{{ old('refund_amount', $posRefund->refund_amount) }}">
                </div>

                <div class="form-group">
                    <label>Refund Reason</label>
                    <textarea name="refund_reason" class="form-control">{{ old('refund_reason', $posRefund->refund_reason) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Refund Status</label>
                    <select name="refund_status" class="form-control">
                        <option value="pending" {{ old('refund_status', $posRefund->refund_status) == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processed" {{ old('refund_status', $posRefund->refund_status) == 'processed' ? 'selected' : '' }}>Processed</option>
                        <option value="rejected" {{ old('refund_status', $posRefund->refund_status) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Refund Reference</label>
                    <input type="text" name="refund_reference" class="form-control" value="{{ old('refund_reference', $posRefund->refund_reference) }}">
                </div>

                <div class="form-group">
                    <label>Refund Date</label>
                    <input type="date" name="refunded_at" class="form-control" value="{{ old('refunded_at', optional($posRefund->refunded_at)->format('Y-m-d')) }}">
                </div>

                <div class="form-group">
                    <label>Chargeback Status</label>
                    <input type="text" name="chargeback_status" class="form-control" value="{{ old('chargeback_status', $posRefund->chargeback_status) }}">
                </div>

                <div class="form-group">
                    <label>Chargeback Notes</label>
                    <textarea name="chargeback_notes" class="form-control">{{ old('chargeback_notes', $posRefund->chargeback_notes) }}</textarea>
                </div>

                <div class="text-right">
                    <a href="{{ route('pos-refunds.index') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
