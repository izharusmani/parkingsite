@extends('layouts.app', ['title' => __('Attendance Records')], ['activePage' => 'attendance-records'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'primary',
    'title' => 'Attendance Records',
    'icon' => 'fas fa-user-check',
    'breadcrumb' => [
        ['text' => 'Attendance Records']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-12 text-left">
                            <form method="GET" action="{{ route('attendance.index') }}" class="mb-3">
                                <div class="row">
                                    <div class="col-md-3">
                                        <label>User</label>
                                        <select name="user_id" class="form-control">
                                            <option value="">-- All Users --</option>
                                            @foreach ($users as $user)
                                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                                    {{ $user->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-3">
                                        <label>From Date</label>
                                        <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-control">
                                    </div>

                                    <div class="col-md-3">
                                        <label>To Date</label>
                                        <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-control">
                                    </div>

                                    <div class="col-md-3">
                                        <label>IP Address</label>
                                        <input type="text" name="ip_address" value="{{ request('ip_address') }}" class="form-control" placeholder="e.g. 192.168.x.x">
                                    </div>

                                    <div class="col-md-3 mt-2">
                                        <button class="btn btn-primary mt-4">Filter</button>
                                        <a href="{{ route('attendance.index') }}" class="btn btn-secondary mt-4">Reset</a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th>User</th>
                                <th>Date</th>
                                <th>Login Time</th>
                                <th>Logout Time</th>
                                <th>IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $attendance)
                                <tr>
                                    <td>{{ $attendance->user->name ?? 'N/A' }}</td>
                                    <td>{{ $attendance->date }}</td>
                                    <td>{{ $attendance->login_time }}</td>
                                    <td>{{ $attendance->logout_time ?? '-' }}</td>
                                    <td>{{ $attendance->ip_address }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">No records found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    <nav class="d-flex justify-content-end">
                        {{ $attendances->links() }}
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
