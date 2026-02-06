@extends('layouts.app', ['title' => __('Feedback Management')], ['activePage' => 'feedbacks'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Feedback Management',
    'icon' => 'fas fa-comments',
    'breadcrumb' => [
        ['text' => 'Feedbacks']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Customer Feedbacks</h3>
                        </div>
                        <div class="col-4 text-right">
                            <a href="{{ route('feedback.analytics') }}" class="btn btn-sm btn-info">
                                <i class="fas fa-chart-bar"></i> Analytics
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif
                </div>

                <div class="table-responsive p-4">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">User</th>
                                <th scope="col">Email</th>
                                <th scope="col">Parking Location</th>
                                <th scope="col">Rating</th>
                                <th scope="col">Title</th>
                                <th scope="col">Status</th>
                                <th scope="col">Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($feedbacks as $feedback)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>{{ $feedback->first_name }} {{ $feedback->last_name }}</td>
                                    <td>{{ $feedback->email }}</td>
                                    <td>{{ $feedback->parking_location ?? 'N/A' }}</td>
                                    <td>
                                        <div class="rating">
                                            @for($i = 1; $i <= 5; $i++)
                                                <span class="star {{ $i <= $feedback->rating ? 'text-warning' : 'text-muted' }}">★</span>
                                            @endfor
                                            <small class="text-muted">({{ $feedback->rating }}/5)</small>
                                        </div>
                                    </td>
                                    <td>{{ Str::limit($feedback->title, 30) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $feedback->status == 'active' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($feedback->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $feedback->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('feedbacks.show', $feedback->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i> View
                                        </a>
                                        <div class="btn-group">
                                            <button type="button" class="btn btn-sm btn-secondary dropdown-toggle" data-toggle="dropdown">
                                                Status
                                            </button>
                                            <div class="dropdown-menu">
                                                <form action="{{ route('feedback.update-status', $feedback->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="active">
                                                    <button type="submit" class="dropdown-item">Mark Active</button>
                                                </form>
                                                <form action="{{ route('feedback.update-status', $feedback->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="hidden" name="status" value="inactive">
                                                    <button type="submit" class="dropdown-item">Mark Inactive</button>
                                                </form>
                                            </div>
                                        </div>
                                        <form action="{{ route('feedbacks.destroy', $feedback->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this feedback?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($feedbacks->isEmpty())
                                <tr>
                                    <td colspan="9" class="text-center">No feedbacks found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <div class="card-footer py-4">
                    {{ $feedbacks->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.rating {
    font-size: 14px;
}
.star {
    font-size: 14px;
}
</style>
@endsection