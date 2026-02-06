@extends('layouts.app', ['title' => __('Feedback Analytics')], ['activePage' => 'feedbacks'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Feedback Analytics',
    'icon' => 'fas fa-chart-bar',
    'breadcrumb' => [
        ['text' => 'Feedbacks', 'link' => route('feedbacks.index')],
        ['text' => 'Analytics']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <!-- Statistics Cards -->
        <div class="col-xl-3 col-md-6">
            <div class="card card-stats">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-0">Total Feedbacks</h5>
                            <span class="h2 font-weight-bold mb-0">{{ $totalFeedbacks }}</span>
                        </div>
                        <div class="col-auto">
                            <div class="icon icon-shape bg-gradient-red text-white rounded-circle shadow">
                                <i class="fas fa-comments"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-stats">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-0">Active Feedbacks</h5>
                            <span class="h2 font-weight-bold mb-0">{{ $activeFeedbacks }}</span>
                        </div>
                        <div class="col-auto">
                            <div class="icon icon-shape bg-gradient-green text-white rounded-circle shadow">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-stats">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-0">Average Rating</h5>
                            <span class="h2 font-weight-bold mb-0">{{ number_format($averageRating, 1) }}/5</span>
                        </div>
                        <div class="col-auto">
                            <div class="icon icon-shape bg-gradient-orange text-white rounded-circle shadow">
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card card-stats">
                <div class="card-body">
                    <div class="row">
                        <div class="col">
                            <h5 class="card-title text-uppercase text-muted mb-0">Satisfaction Rate</h5>
                            <span class="h2 font-weight-bold mb-0">
                                {{ $totalFeedbacks > 0 ? number_format(($ratingDistribution->where('rating', '>=', 4)->sum('count') / $totalFeedbacks) * 100, 1) : 0 }}%
                            </span>
                        </div>
                        <div class="col-auto">
                            <div class="icon icon-shape bg-gradient-info text-white rounded-circle shadow">
                                <i class="fas fa-percentage"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Rating Distribution -->
        <div class="col-xl-6">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0">Rating Distribution</h3>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @foreach($ratingDistribution as $distribution)
                    <div class="progress-wrapper">
                        <div class="progress-info">
                            <div class="progress-label">
                                <span>
                                    @for($i = 1; $i <= 5; $i++)
                                        <span class="star {{ $i <= $distribution->rating ? 'text-warning' : 'text-muted' }}">★</span>
                                    @endfor
                                    ({{ $distribution->rating }} stars)
                                </span>
                            </div>
                            <div class="progress-percentage">
                                <span>{{ $distribution->count }} ({{ $totalFeedbacks > 0 ? number_format(($distribution->count / $totalFeedbacks) * 100, 1) : 0 }}%)</span>
                            </div>
                        </div>
                        <div class="progress">
                            <div class="progress-bar bg-gradient-warning" role="progressbar" 
                                 style="width: {{ ($distribution->count / $totalFeedbacks) * 100 }}%;" 
                                 aria-valuenow="{{ ($distribution->count / $totalFeedbacks) * 100 }}" 
                                 aria-valuemin="0" 
                                 aria-valuemax="100"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Feedbacks -->
        <div class="col-xl-6">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col">
                            <h3 class="mb-0">Recent Feedbacks</h3>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @foreach($recentFeedbacks as $feedback)
                    <div class="mb-4">
                        <div class="d-flex align-items-center justify-content-between">
                            <h6 class="mb-0">{{ $feedback->first_name }} {{ $feedback->last_name }}</h6>
                            <div class="rating">
                                @for($i = 1; $i <= 5; $i++)
                                    <span class="star {{ $i <= $feedback->rating ? 'text-warning' : 'text-muted' }}">★</span>
                                @endfor
                            </div>
                        </div>
                        <p class="text-sm text-muted mb-1">{{ $feedback->created_at->diffForHumans() }}</p>
                        <p class="mb-2">{{ Str::limit($feedback->feedback, 100) }}</p>
                        <div class="d-flex align-items-center">
                            <span class="badge badge-{{ $feedback->status == 'active' ? 'success' : 'secondary' }} badge-sm">
                                {{ ucfirst($feedback->status) }}
                            </span>
                            <a href="{{ route('feedbacks.show', $feedback->id) }}" class="btn btn-sm btn-link ml-auto">View Details</a>
                        </div>
                        @if(!$loop->last)
                        <hr class="my-3">
                        @endif
                    </div>
                    @endforeach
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
.progress-wrapper {
    margin-bottom: 1.5rem;
}
.progress-info {
    display: flex;
    justify-content: space-between;
    margin-bottom: 0.5rem;
}
</style>
@endsection