@extends('website.layout.app', ['activePage' => 'home'])
@section('content')


<div class="pb-0 w-full h-full bg-gradient-to-r from-gradient-bg1 to-gradient-bg2">
    
    @if(session('direction') == 'rtl')
    <div class="w-full mb-10 bg-cover bg-no-repeat" style="background-image: url({{asset('website/image/hero_rtl.png')}});height: 548px;">
        @else
        <div class="w-full mb-10 bg-cover bg-no-repeat" style="background-image: url({{asset('website/image/Hero.png')}});height: 548px;">
            @endif
            <div class="container">
                <div id="success_msg" class="w-full bg-[#4fd69c] text-white font-semibold font-normal text-center text-lg tracking-wide"></div>
            </div>
            <div class="parking_banner flex items-center h-full ">
                    <div class="container"> 
                    <div class="xxxxl:w-[658px] lg:w-[700px]">
                        <h1 class="smart_parking_head font-poppins font-bold text-dark-gray xxxxl:text-6xl leading-[72px] mb-7 s:text-4xl sm:text-6xl">{{__('Smarter Parking Starts with the Right Tools')}} </h1>
                        <p class="font-poppins font-medium text-[#8896AB] text-base leading-8 mb-10">{{__('SS Enterprises empowers seamless parking solutions with innovative technology and trusted expertise.')}}</p>
                        @if(Auth::guard('appuser')->check())
                        <a href="{{asset('/parking_map_list')}}"><button class="w-48 h-14 bg-primary text-white font-poppins font-semibold text-lg rounded-[6px]">{{__('Reserve Parking')}}</button></a>
                        @else
                        <button class="w-48 h-14 bg-primary text-white font-poppins font-semibold text-lg rounded-[6px]" data-modal-target="SignIn" data-modal-toggle="SignIn" type="button">{{__('Reserve Parking')}}</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="section_wrappers"> 
            {{-- How it works? --}}
            <!-- 
            xxxxl:pl-[300px] xxxxl:pr-[300px] s:pl-[10px] s:pr-[10px] xxl:pl-[100px] xxl:pr-[100px] xxxl:pr-[150px] xxxl:pl-[150px]
            <div class="bg-white rounded-[32px] md:p-10 mb-10 s:p-4">
                <h5 class="font-poppins font-bold text-dark-gray text-4xl mb-3">{{__('How it works?')}}</h5>
                <img src="{{asset('website/image/how_it_works.png')}}" alt="" class="object-cover">
            </div> -->
            <section class="how-it-works">
                <div class="container">
                    <div class="section-title">
                        <h2>How It Works?</h2>
                        <p>Simple steps to reserve your parking spot</p>
                    </div>
                    <div class="steps">
                        <div class="step">
                            <div class="step-number">1</div>
                            <h3>Search Parking</h3>
                            <p>Find available parking spots near your destination</p>
                        </div>
                        <div class="step">
                            <div class="step-number">2</div>
                            <h3>Select Slot</h3>
                            <p>Choose the perfect parking slot for your needs</p>
                        </div>
                        <div class="step">
                            <div class="step-number">3</div>
                            <h3>Pay Charge</h3>
                            <p>Securely pay online with multiple payment options</p>
                        </div>
                        <div class="step">
                            <div class="step-number">4</div>
                            <h3>Park Your Car</h3>
                            <p>Arrive and park with your digital confirmation</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Services --}}

            <!-- <div class="bg-light-blue md:rounded-[64px] xxxxl:pt-10 md:p-10 mb-10 s:p-4 s:pt-10 s:rounded-[30px]">
                <h5 class="font-poppins font-bold text-dark-gray text-4xl mb-5">{{__('Services')}}</h5>
                <div class="grid xl:grid-cols-4 gap-7 mb-7 s:grid-cols-1 l:grid-cols-2 md:grid-cols-3">
                    @forelse($services as $service)
                    <div class="bg-white p-4 rounded-[32px] border border-light-gray">
                        <div class="mb-3">
                            <img src="{{asset('upload/'.$service->image)}}" alt="" class="mx-auto">
                        </div>
                        <ul class="border border-light-gray lg:w-32 mx-auto mb-3"></ul>
                        <h3 class="font-poppins font-semibold text-dark-gray text-base text-center">{{$service->title}}</h3>
                    </div>
                    @empty
                    <p class="font-poppins font-medium text-lg text-[#556987] text-center mt-10">{{ __('No services are available') }}</p>
                    @endforelse
                </div>
            </div> -->
            <section class="services">
                <div class="container">
                    <div class="section-title">
                        <h2>Our Services</h2>
                        <p>Comprehensive parking solutions for all your needs</p>
                    </div>
                    <div class="services-grid">
                        <div class="service-card" style="opacity: 1; transform: translateY(0px); transition: opacity 0.5s, transform 0.5s;">
                            <div class="service-icon">
                                <i class="fas fa-car"></i>
                            </div>
                            <h3>Daily Parking</h3>
                            <p>Secure and convenient parking for daily commuters and visitors</p>
                        </div>
                        <div class="service-card" style="opacity: 1; transform: translateY(0px); transition: opacity 0.5s, transform 0.5s;">
                            <div class="service-icon">
                                <i class="fas fa-calendar-day"></i>
                            </div>
                            <h3>Monthly Plans</h3>
                            <p>Cost-effective monthly parking plans for regular parkers</p>
                        </div>
                        <div class="service-card" style="opacity: 1; transform: translateY(0px); transition: opacity 0.5s, transform 0.5s;">
                            <div class="service-icon">
                                <i class="fas fa-plane"></i>
                            </div>
                            <h3>Airport Parking</h3>
                            <p>Long-term parking solutions for travelers</p>
                        </div>
                        <div class="service-card" style="opacity: 1; transform: translateY(0px); transition: opacity 0.5s, transform 0.5s;">
                            <div class="service-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3>Secure Parking</h3>
                            <p>24/7 monitored parking facilities with maximum security</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Parking spaces --}}
            <!-- Parking Spaces -->
            <section class="parking-spaces">
                <div class="container">
                    <div class="section-title">
                        <h2>Popular Parking Spaces</h2>
                        <p>Explore our most booked parking facilities</p>
                    </div>
                    
                    <div class="spaces-grid">
                        @forelse($parkingSpaces as $item)
                        <div class="space-card">
                            <div class="space-img">
                                <img src="{{ asset($item->imageUri) }}" alt="{{ $item->title }}" class="space-image">
                            </div>
                            <div class="space-info">
                                <div class="space-header">
                                    <div class="space-name">{{ $item->title }}</div>
                                </div>
                                
                                <div class="space-location">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <span>{{ $item->address }}</span>
                                </div>
                                
                                <div class="space-features">
                                    <div class="space-feature">
                                        <i class="fas fa-car"></i>
                                        <span>{{ $item->total_slots ?? 'N/A' }} slots</span>
                                    </div>
                                    <div class="space-feature">
                                        <i class="fas fa-clock"></i>
                                        <span>{{ $item->operating_hours ?? '24/7' }}</span>
                                    </div>
                                </div>

                                <!-- @php
                                    $avgRating = $item->Reviews->avg('star');
                                @endphp
                                @if($avgRating)
                                <div class="space-rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= floor($avgRating))
                                            <i class="fas fa-star"></i>
                                        @elseif($i - 0.5 <= $avgRating)
                                            <i class="fas fa-star-half-alt"></i>
                                        @else
                                            <i class="far fa-star"></i>
                                        @endif
                                    @endfor
                                    <span>({{ number_format($avgRating, 1) }})</span>
                                </div>
                                @endif -->
                                
                                <p class="space-description">
                                    {{ $item->description ?? 'Secure parking facility with easy access and maximum security.' }}
                                </p>
                                
                                <div class="space-actions">
                                    @if(Auth::guard('appuser')->check())
                                        <a href="{{ url('/parking_space/' . $item->id) }}" class="btn btn-primary btn-small">Reserve Now</a>
                                    @else
                                        <button class="btn btn-primary btn-small" data-modal-target="SignIn" data-modal-toggle="SignIn" type="button">
                                            {{ __('Reserve Parking') }}
                                        </button>
                                    @endif
                                    <a href="{{ url('/parking_space/' . $item->id) }}" class="btn btn-outline btn-small">View Details</a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="empty-state">
                            <i class="fas fa-parking"></i>
                            <p>{{ __('No parking spaces available at the moment.') }}</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </section>

            <!-- <div class="content-area w-full overflow-hidden md:p-10">
                <h5 class="font-poppins font-bold text-dark-gray text-4xl mb-5">Parking Spaces</h5>
                <div class="grid xl:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-5 mb-7">
                    @forelse($parkingSpaces as $item)
                        <div class="bg-white p-2 rounded-[32px] border border-light-gray w-full">
                            <img src="{{ asset($item->imageUri) }}" alt="{{ $item->title }}"
                                class="w-full h-[330px] rounded-[8px] mb-5 object-cover object-center">

                            <div class="flex justify-between mb-5">
                                <h4 class="font-poppins font-semibold text-dark-gray text-md">
                                    {{ $item->title }}
                                </h4>
                                @php
                                    $avgRating = $item->Reviews->avg('star');
                                @endphp
                                <div class="flex gap-1 pl-2 pr-2 items-center w-[71px] h-[23px] bg-light-orange rounded-[8px]" style="display:none">
                                    <img src="{{ asset('website/icon/star.svg') }}" alt="Star Icon" class="w-4">
                                    <h6 class="font-poppins font-normal text-gray text-md">
                                        {{ $avgRating ? number_format($avgRating, 1) : 'N/A' }}
                                    </h6>
                                </div>
                            </div>

                            <div class="flex gap-2">
                                <img src="{{ asset('website/icon/location.svg') }}" alt="Location Icon" class="w-5 h-5 mt-1">
                                <p class="font-poppins font-normal text-gray text-md">
                                    {{ $item->address }}
                                </p>
                            </div>

                            <div class="mt-5">
                                @if(Auth::guard('appuser')->check())
                                    <a href="{{ url('/parking_space/' . $item->id) }}"
                                    class="block w-full text-center text-white font-poppins font-semibold text-base py-1 shadow-md hover:shadow-lg transition-all duration-300 ease-in-out"
                                    style="background-color: #3b71ca; hover:background-color: #2c5ebd;">Reserve Now</a>
                                @else
                                    <button class="block w-full text-center text-white font-poppins font-semibold text-base py-1 shadow-md hover:shadow-lg transition-all duration-300 ease-in-out" style="background-color: #3b71ca; hover:background-color: #2c5ebd;" data-modal-target="SignIn" data-modal-toggle="SignIn" type="button">{{__('Reserve Parking')}}</button>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="w-full text-center text-gray-500 py-10 col-span-full">
                            {{ __('No parking spaces available at the moment.') }}
                        </div>
                    @endforelse
                </div>
            </div> -->



            {{-- We're available --}}

            <!-- <div class="bg-[#EBF5FF] md:rounded-[64px] md:p-10 s:rounded-[30px] s:p-4">
                <h5 class="font-poppins font-bold text-dark-gray text-4xl mb-5">{{__('We are available')}}</h5>
                <img src="{{asset('website/image/map.png')}}" alt="">
            </div> -->


        </div>

    </div>




    @endsection