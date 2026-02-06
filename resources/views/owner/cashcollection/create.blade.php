@extends('owner.app', ['title' => __('Add Cash Collection')],['activePage' => 'cash-collection'])

@section('content')
@include('owner.layouts.headers.header',
array(
'class'=>'info',
'title'=>"Add Cash Collection",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([
'text'=>'Add Cash Collection'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-body">
                    <form method="POST" action="{{ route('cash-collection.store') }}">
                        @csrf

                        <!-- Daily Closure Date (Only Non-Collection Dates) -->
                        <div class="form-group">
                            <label for="daily_closure_date">{{ __('Daily Closure Date') }}</label>
                            <input type="date" class="form-control" name="daily_closure_date" id="daily_closure_date" required>
                        </div>

                        <!-- Daily Collected Amount -->
                        <div class="form-group">
                            <label for="daily_closure_amount">{{ __('Daily Closure Amount') }}</label>
                            <input type="number" class="form-control" name="daily_closure_amount" id="daily_closure_amount" min="0" required>
                        </div>

                        <!-- Actual Collected Amount -->
                        <div class="form-group">
                            <label for="actual_collected_amount">{{ __('Actual Collected Amount') }}</label>
                            <input type="number" class="form-control" name="actual_collected_amount" id="actual_collected_amount" min="0" required>
                        </div>

                        <!-- Due Amount (Auto-filled) -->
                        <div class="form-group">
                            <label for="due_amount">{{ __('Due Amount') }}</label>
                            <input type="text" class="form-control" name="due_amount" id="due_amount" readonly>
                        </div>

                        <!-- Remarks -->
                        <div class="form-group">
                            <label for="remarks">{{ __('Remarks') }}</label>
                            <textarea class="form-control" name="remarks" id="remarks" rows="3"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
                        <a href="{{ route('cash-collection.index') }}" class="btn btn-secondary">{{ __('Cancel') }}</a>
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

    if (!dailyClosureAmountInput || !actualCollectedInput || !dueAmountInput || !dailyClosureDateInput) {
        console.error("One or more required input elements are missing!");
        return;
    }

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
        .then(response => {
            if (!response.ok) {
                throw new Error(`HTTP error! Status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            if (!data || !Array.isArray(data.collected_dates)) {
                console.warn("Invalid response format for collected dates:", data);
                return;
            }

            let disabledDates = data.collected_dates.map(date => new Date(date).toISOString().split('T')[0]);

            dailyClosureDateInput.addEventListener('change', function () {
                let selectedDate = this.value;

                if (disabledDates.includes(selectedDate)) {
                    alert("This date has already been collected! Please choose another date.");
                    this.value = ''; // Reset the field
                } else {
                    fetchTransactionAmount(selectedDate);
                }
            });
        })
        .catch(error => console.error("Error fetching collected dates:", error));

    function fetchTransactionAmount(selectedDate) {
        fetch(`{{ route('get.transaction.amount') }}?date=${selectedDate}`)
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                let collectedAmount = data.collected_amount || 0;
                dailyClosureAmountInput.value = collectedAmount;
                calculateDueAmount();
            })
            .catch(error => console.error('Error fetching transaction data:', error));
    }
});

</script>

@endsection
