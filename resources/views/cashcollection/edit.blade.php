@extends('layouts.app', ['title' => __('Edit Cash Collection')])

@section('content')
@include('layouts.headers.header',
array(
'class'=>'info',
'title'=>'Edit Cash Collection',
'icon'=>'fas fa-money-bill-wave',
'breadcrumb'=>array([
'text'=>'Cash Collection',
'link'=> route('cash-collection.index')
],[
'text'=>'Edit'
])
))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('cashcollections.update', $cashCollection->id) }}">
                        @csrf
                        @method('PUT')

                        <!-- Parking Owner (Dropdown) -->
                        <div class="form-group">
                            <label for="parking_owner_id">{{ __('Parking Owner') }}</label>
                            <select class="form-control" name="parking_owner_id" required>
                                <option value="">Select Owner</option>
                                @foreach($parkingOwners as $owner)
                                    <option value="{{ $owner->id }}" {{ $cashCollection->parking_owner_id == $owner->id ? 'selected' : '' }}>{{ $owner->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Daily Closure Date -->
                        <div class="form-group">
                            <label for="daily_closure_date">{{ __('Daily Closure Date') }}</label>
                            <input type="date" class="form-control" name="daily_closure_date" id="daily_closure_date" value="{{ $cashCollection->daily_closure_date }}" required>
                        </div>

                        <!-- Daily Collected Amount -->
                        <div class="form-group">
                            <label for="daily_closure_amount">{{ __('Daily Closure Amount') }}</label>
                            <input type="number" class="form-control" name="daily_closure_amount" id="daily_closure_amount" value="{{ $cashCollection->daily_closure_amount }}" min="0" required>
                        </div>

                        <!-- Actual Collected Amount -->
                        <div class="form-group">
                            <label for="actual_collected_amount">{{ __('Actual Collected Amount') }}</label>
                            <input type="number" class="form-control" name="actual_collected_amount" id="actual_collected_amount" value="{{ $cashCollection->actual_collected_amount }}" min="0" required>
                        </div>

                        <!-- Due Amount (Auto-filled) -->
                        <div class="form-group">
                            <label for="due_amount">{{ __('Due Amount') }}</label>
                            <input type="text" class="form-control" name="due_amount" id="due_amount" value="{{ $cashCollection->due_amount }}" readonly>
                        </div>

                        <!-- Remarks -->
                        <div class="form-group">
                            <label for="remarks">{{ __('Remarks') }}</label>
                            <textarea class="form-control" name="remarks" id="remarks" rows="3">{{ $cashCollection->remarks }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">{{ __('Update') }}</button>
                        <a href="{{ route('cashcollections.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        let dailyClosureAmountInput = document.getElementById('daily_closure_amount');
        let actualCollectedInput = document.getElementById('actual_collected_amount');
        let dueAmountInput = document.getElementById('due_amount');
        let dailyClosureDateInput = document.getElementById('daily_closure_date');

        function calculateDueAmount() {
            let dailyClosureAmount = parseFloat(dailyClosureAmountInput.value) || 0;
            let actualCollected = parseFloat(actualCollectedInput.value) || 0;
            let dueAmount = dailyClosureAmount - actualCollected;
            dueAmountInput.value = dueAmount.toFixed(2);
        }

        dailyClosureAmountInput.addEventListener('input', calculateDueAmount);
        actualCollectedInput.addEventListener('input', calculateDueAmount);

        // Fetch collected dates from the backend
        fetch("{{ route('get.collected.dates') }}")
            .then(response => response.json())
            .then(collectedDates => {
                let disabledDates = collectedDates.map(date => new Date(date).toISOString().split('T')[0]);

                // Disable collected dates in the datepicker
                dailyClosureDateInput.addEventListener('change', function () {
                    if (disabledDates.includes(this.value)) {
                        alert("This date has already been collected! Please choose another date.");
                        this.value = ''; // Reset the field
                    }
                });
            })
            .catch(error => console.error("Error fetching collected dates:", error));
    });
</script>

@endsection
