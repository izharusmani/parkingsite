@extends('layouts.app', ['title' => __('Feedback Details')], ['activePage' => 'feedbacks'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Feedback Details',
    'icon' => 'fas fa-comments',
    'breadcrumb' => [
        ['text' => 'Feedbacks', 'link' => route('feedbacks.index')],
        ['text' => 'Details']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-8 offset-xl-2">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Feedback Information</h3>
                        </div>
                        <div class="col-4 text-right">
                            <a href="{{ route('feedbacks.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-control-label">User Name</label>
                            <p class="form-control form-control-alternative">{{ $feedback->first_name }} {{ $feedback->last_name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-control-label">Email</label>
                            <p class="form-control form-control-alternative">{{ $feedback->email }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-control-label">Parking Location</label>
                            <p class="form-control form-control-alternative">{{ $feedback->parking_location ?? 'N/A' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-control-label">Rating</label>
                            <div class="form-control form-control-alternative">
                                <div class="rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star {{ $i <= $feedback->rating ? 'text-warning' : 'text-muted' }}">★</span>
                                    @endfor
                                    <span class="ml-2">({{ $feedback->rating }}/5)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-control-label">Title</label>
                            <p class="form-control form-control-alternative">{{ $feedback->title }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <label class="form-control-label">Feedback Message</label>
                            <div class="form-control form-control-alternative" style="min-height: 120px;">
                                {{ $feedback->feedback }}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-control-label">Status</label>
                            <p>
                                <span class="badge badge-{{ $feedback->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ ucfirst($feedback->status) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-control-label">Submitted On</label>
                            <p class="form-control form-control-alternative">{{ $feedback->created_at->format('F d, Y \a\t h:i A') }}</p>
                        </div>
                    </div>
                </div>

                <div class="card-footer py-4">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <form action="{{ route('feedback.update-status', $feedback->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="{{ $feedback->status == 'active' ? 'inactive' : 'active' }}">
                                <button type="submit" class="btn btn-{{ $feedback->status == 'active' ? 'secondary' : 'success' }}">
                                    Mark as {{ $feedback->status == 'active' ? 'Inactive' : 'Active' }}
                                </button>
                            </form>
                        </div>
                        <div class="col-4 text-right">
                            <form action="{{ route('feedbacks.destroy', $feedback->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this feedback?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection