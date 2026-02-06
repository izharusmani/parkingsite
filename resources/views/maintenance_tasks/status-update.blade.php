@extends('layouts.app', ['title' => __('Update Task Status')], ['activePage' => 'maintenance-tasks'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'success',
    'title' => 'Update Task Status',
    'icon' => 'fas fa-tasks',
    'breadcrumb' => [
        ['text' => 'Maintenance Tasks', 'url' => route('maintenance-tasks.index')],
        ['text' => 'Update Status']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">
            <div class="card shadow">
                <div class="card-body">
                    <form action="{{ route('maintenance-tasks.status.update', $task->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                                <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="in_progress" {{ $task->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                <option value="overdue" {{ $task->status == 'overdue' ? 'selected' : '' }}>Overdue</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mt-3">
                            <label for="remarks">Remarks (Optional)</label>
                            <textarea name="remarks" id="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="3" placeholder="Any remarks for this update...">{{ old('remarks', $task->remarks) }}</textarea>
                            @error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-success mt-3">Update Status</button>
                        <a href="{{ route('maintenance-tasks.index') }}" class="btn btn-secondary mt-3">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
