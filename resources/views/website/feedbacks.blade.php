@extends('website.layout.app', ['activePage' => 'feedback'])

@section('content')

<div class="feedback-page">
    <!-- Enhanced Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center min-vh-0">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4 animate-fade-in">Share Your Parking Experience</h1>
                    <p class="lead mb-4 fs-5 animate-fade-in-delay">Your feedback helps us create better parking solutions for everyone. We're listening.</p>
                    <a href="#feedback-form" class="btn btn-primary btn-lg px-5 py-3 animate-bounce">
                        <i class="fas fa-comment-dots me-2"></i>Share Your Feedback
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Message -->
    @if(session('success'))
        <div class="container mt-4">
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-3 fs-4"></i>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading mb-1">Thank You!</h5>
                        <p class="mb-0">{{ session('success') }}</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        </div>
    @endif

    <!-- Enhanced Stats Section -->
    <section class="py-5 bg-gradient-stats">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="stats-card h-100">
                        <div class="stats-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h2 class="stats-number">{{ $stats['averageRating'] }}</h2>
                        <p class="stats-label">Average Rating</p>
                        <div class="rating-small">
                            @for($i = 1; $i <= 5; $i++)
                                @if($i <= floor($stats['averageRating']))
                                    <i class="fas fa-star"></i>
                                @elseif($i == ceil($stats['averageRating']) && $stats['averageRating'] != floor($stats['averageRating']))
                                    <i class="fas fa-star-half-alt"></i>
                                @else
                                    <i class="far fa-star"></i>
                                @endif
                            @endfor
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card h-100">
                        <div class="stats-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h2 class="stats-number">{{ $stats['totalFeedbacks'] }}</h2>
                        <p class="stats-label">Happy Customers</p>
                        <div class="stats-subtext">and counting</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card h-100">
                        <div class="stats-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h2 class="stats-number">{{ $stats['satisfactionRate'] }}%</h2>
                        <p class="stats-label">Satisfaction Rate</p>
                        <div class="progress mt-2" style="height: 4px;">
                            <div class="progress-bar" style="width: {{ $stats['satisfactionRate'] }}%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card h-100">
                        <div class="stats-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h2 class="stats-number">24/7</h2>
                        <p class="stats-label">Support Available</p>
                        <div class="stats-subtext">Always here to help</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Testimonials Slider Section -->
    <section class="py-5 bg-light1">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title mb-3">What Our Customers Say</h2>
                <p class="text-muted">Real experiences from real customers</p>
            </div>
            
            <!-- Testimonials Slider - 3 Items at Once -->
            <div class="testimonials-slider">
                <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
                    <!-- Carousel Indicators -->
                    <div class="carousel-indicators">
                        @php
                            $testimonialCount = isset($feedbacks) && $feedbacks->count() > 0 ? ceil($feedbacks->count() / 3) : 1;
                        @endphp
                        @for($i = 0; $i < $testimonialCount; $i++)
                            <button type="button" data-bs-target="#testimonialsCarousel" data-bs-slide-to="{{ $i }}" 
                                    class="{{ $i === 0 ? 'active' : '' }}" aria-current="{{ $i === 0 ? 'true' : 'false' }}" 
                                    aria-label="Slide {{ $i + 1 }}"></button>
                        @endfor
                    </div>

                    <!-- Carousel Items -->
                    <div class="carousel-inner">
                        @if(isset($feedbacks) && $feedbacks->count() > 0)
                            @php
                                $chunkedFeedbacks = $feedbacks->chunk(3);
                            @endphp
                            @foreach($chunkedFeedbacks as $chunkIndex => $chunk)
                            <div class="carousel-item {{ $chunkIndex === 0 ? 'active' : '' }}">
                                <div class="row justify-content-center g-4">
                                    @foreach($chunk as $feedback)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="testimonial-slide-card">
                                            <div class="testimonial-slide-content">
                                                <div class="testimonial-avatar">
                                                    <img src="https://ui-avatars.com/api/?name={{ urlencode($feedback->first_name . '+' . $feedback->last_name) }}&background=4e73df&color=ffffff&size=80" alt="{{ $feedback->first_name }}">
                                                </div>
                                                <div class="testimonial-text">
                                                    <div class="rating mb-3">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            @if($i <= $feedback->rating)
                                                                <i class="fas fa-star"></i>
                                                            @else
                                                                <i class="far fa-star"></i>
                                                            @endif
                                                        @endfor
                                                    </div>
                                                    <h6 class="testimonial-title mb-3">{{ $feedback->title }}</h6>
                                                    <p class="testimonial-content">"{{ Str::limit($feedback->feedback, 120) }}"</p>
                                                    <div class="testimonial-author mt-3">
                                                        <h6 class="mb-1">{{ $feedback->first_name }} {{ $feedback->last_name }}</h6>
                                                        @if($feedback->parking_location)
                                                            <p class="text-muted mb-1 small">
                                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                                {{ $feedback->parking_location }}
                                                            </p>
                                                        @endif
                                                        <small class="text-muted">
                                                            {{ $feedback->created_at->format('M j, Y') }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                            @endforeach
                        @else
                            <!-- Sample Testimonials for Slider - 3 items per slide -->
                            <div class="carousel-item active">
                                <div class="row justify-content-center g-4">
                                    <!-- Testimonial 1 -->
                                    <div class="col-lg-4 col-md-6">
                                        <div class="testimonial-slide-card">
                                            <div class="testimonial-slide-content">
                                                <div class="testimonial-avatar">
                                                    <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&w=80&h=80&fit=crop&crop=face" alt="Sarah Johnson">
                                                </div>
                                                <div class="testimonial-text">
                                                    <div class="rating mb-3">
                                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                                    </div>
                                                    <h6 class="testimonial-title mb-3">Excellent Service!</h6>
                                                    <p class="testimonial-content">"I've been using ParkingSpace for over a year now. The app is incredibly user-friendly, and I always find available spots near my workplace."</p>
                                                    <div class="testimonial-author mt-3">
                                                        <h6 class="mb-1">Sarah Johnson</h6>
                                                        <p class="text-muted mb-1 small">
                                                            <i class="fas fa-map-marker-alt me-1"></i>
                                                            Downtown Central
                                                        </p>
                                                        <small class="text-muted">March 15, 2023</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonial 2 -->
                                    <div class="col-lg-4 col-md-6">
                                        <div class="testimonial-slide-card">
                                            <div class="testimonial-slide-content">
                                                <div class="testimonial-avatar">
                                                    <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&w=80&h=80&fit=crop&crop=face" alt="Michael Chen">
                                                </div>
                                                <div class="testimonial-text">
                                                    <div class="rating mb-3">
                                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                                    </div>
                                                    <h6 class="testimonial-title mb-3">Great Monthly Pass</h6>
                                                    <p class="testimonial-content">"The monthly parking pass has saved me so much time and money. The customer service team is responsive and helpful."</p>
                                                    <div class="testimonial-author mt-3">
                                                        <h6 class="mb-1">Michael Chen</h6>
                                                        <p class="text-muted mb-1 small">
                                                            <i class="fas fa-map-marker-alt me-1"></i>
                                                            City Center
                                                        </p>
                                                        <small class="text-muted">February 28, 2023</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonial 3 -->
                                    <div class="col-lg-4 col-md-6">
                                        <div class="testimonial-slide-card">
                                            <div class="testimonial-slide-content">
                                                <div class="testimonial-avatar">
                                                    <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&w=80&h=80&fit=crop&crop=face" alt="Emily Rodriguez">
                                                </div>
                                                <div class="testimonial-text">
                                                    <div class="rating mb-3">
                                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                                    </div>
                                                    <h6 class="testimonial-title mb-3">Game Changer!</h6>
                                                    <p class="testimonial-content">"ParkingSpace made finding parking in the city center so much easier. The real-time availability feature is a game-changer!"</p>
                                                    <div class="testimonial-author mt-3">
                                                        <h6 class="mb-1">Emily Rodriguez</h6>
                                                        <p class="text-muted mb-1 small">
                                                            <i class="fas fa-map-marker-alt me-1"></i>
                                                            Shopping District
                                                        </p>
                                                        <small class="text-muted">March 5, 2023</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Second Slide with 3 more testimonials -->
                            <div class="carousel-item">
                                <div class="row justify-content-center g-4">
                                    <!-- Testimonial 4 -->
                                    <div class="col-lg-4 col-md-6">
                                        <div class="testimonial-slide-card">
                                            <div class="testimonial-slide-content">
                                                <div class="testimonial-avatar">
                                                    <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&w=80&h=80&fit=crop&crop=face" alt="David Wilson">
                                                </div>
                                                <div class="testimonial-text">
                                                    <div class="rating mb-3">
                                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                                                    </div>
                                                    <h6 class="testimonial-title mb-3">Best Parking App</h6>
                                                    <p class="testimonial-content">"This app has completely transformed my daily commute. Finding parking is now stress-free and efficient."</p>
                                                    <div class="testimonial-author mt-3">
                                                        <h6 class="mb-1">David Wilson</h6>
                                                        <p class="text-muted mb-1 small">
                                                            <i class="fas fa-map-marker-alt me-1"></i>
                                                            Business District
                                                        </p>
                                                        <small class="text-muted">April 12, 2023</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonial 5 -->
                                    <div class="col-lg-4 col-md-6">
                                        <div class="testimonial-slide-card">
                                            <div class="testimonial-slide-content">
                                                <div class="testimonial-avatar">
                                                    <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&w=80&h=80&fit=crop&crop=face" alt="Lisa Brown">
                                                </div>
                                                <div class="testimonial-text">
                                                    <div class="rating mb-3">
                                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i>
                                                    </div>
                                                    <h6 class="testimonial-title mb-3">Very Convenient</h6>
                                                    <p class="testimonial-content">"The ability to reserve parking in advance has made my life so much easier. Highly recommend this service!"</p>
                                                    <div class="testimonial-author mt-3">
                                                        <h6 class="mb-1">Lisa Brown</h6>
                                                        <p class="text-muted mb-1 small">
                                                            <i class="fas fa-map-marker-alt me-1"></i>
                                                            University Area
                                                        </p>
                                                        <small class="text-muted">May 8, 2023</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Testimonial 6 -->
                                    <div class="col-lg-4 col-md-6">
                                        <div class="testimonial-slide-card">
                                            <div class="testimonial-slide-content">
                                                <div class="testimonial-avatar">
                                                    <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-4.0.3&w=80&h=80&fit=crop&crop=face" alt="James Miller">
                                                </div>
                                                <div class="testimonial-text">
                                                    <div class="rating mb-3">
                                                        <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i>
                                                    </div>
                                                    <h6 class="testimonial-title mb-3">Time Saver</h6>
                                                    <p class="testimonial-content">"No more circling blocks looking for parking. This app saves me at least 15 minutes every day!"</p>
                                                    <div class="testimonial-author mt-3">
                                                        <h6 class="mb-1">James Miller</h6>
                                                        <p class="text-muted mb-1 small">
                                                            <i class="fas fa-map-marker-alt me-1"></i>
                                                            Hospital District
                                                        </p>
                                                        <small class="text-muted">June 20, 2023</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Carousel Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced Feedback Form -->
    <section class="py-5" id="feedback-form">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="form-container">
                        <div class="form-header text-center mb-5">
                            <h2 class="section-title mb-3">Share Your Experience</h2>
                            <p class="text-muted">Help us improve by sharing your parking experience</p>
                        </div>
                        
                        <div class="form-card">
                            <form action="{{ route('feedback.store') }}" method="POST">
                                @csrf
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="first_name" name="first_name" value="{{ old('first_name') }}" placeholder="First Name" required>
                                            <label for="first_name">First Name *</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="last_name" name="last_name" value="{{ old('last_name') }}" placeholder="Last Name" required>
                                            <label for="last_name">Last Name *</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="Email Address" required>
                                            <label for="email">Email Address *</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="parking_location" name="parking_location" value="{{ old('parking_location') }}" placeholder="Parking Location">
                                            <label for="parking_location">Parking Location (Optional)</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label class="form-label mb-3">Overall Rating *</label>
                                        <div class="star-rating">
                                            @for($i = 5; $i >= 1; $i--)
                                                <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" {{ old('rating', 5) == $i ? 'checked' : '' }}>
                                                <label for="star{{ $i }}" title="{{ $i }} stars">
                                                    <i class="fas fa-star"></i>
                                                </label>
                                            @endfor
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" placeholder="Feedback Title" required>
                                            <label for="title">Feedback Title *</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="form-floating">
                                            <textarea class="form-control" id="feedback" name="feedback" placeholder="Your Feedback" style="height: 120px" required>{{ old('feedback') }}</textarea>
                                            <label for="feedback">Your Feedback *</label>
                                        </div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary btn-lg px-5 py-3">
                                                <i class="fas fa-paper-plane me-2"></i>Submit Feedback
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Star rating interaction
    const stars = document.querySelectorAll('.star-rating input');
    stars.forEach(star => {
        star.addEventListener('change', function() {
            const rating = this.value;
            console.log('Selected rating:', rating);
        });
    });

    // Auto-advance carousel with pause on hover
    const carousel = document.getElementById('testimonialsCarousel');
    if (carousel) {
        const carouselInstance = new bootstrap.Carousel(carousel, {
            interval: 5000,
            wrap: true,
            pause: 'hover'
        });

        // Add animation to carousel items
        carousel.addEventListener('slide.bs.carousel', function (e) {
            const nextSlide = e.relatedTarget;
            const items = nextSlide.querySelectorAll('.testimonial-slide-card');
            items.forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
            });
        });

        carousel.addEventListener('slid.bs.carousel', function (e) {
            const activeSlide = e.relatedTarget;
            const items = activeSlide.querySelectorAll('.testimonial-slide-card');
            items.forEach((item, index) => {
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                    item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                }, index * 100);
            });
        });
    }

    // Add animation on scroll for other elements
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe elements for animation
    document.querySelectorAll('.stats-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(el);
    });
});
</script>
@endsection