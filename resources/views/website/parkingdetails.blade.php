@extends('website.layout.app', ['activePage' => 'parkingspace'])
@section('content')
<div class="container">
    <div class="content_section" style="padding: 60px 0;">
        <a href="{{url('/parking_map_list')}}"><img src="{{asset('website/icon/left-arrow.svg')}}" alt="" class="mb-10"></a>
        @foreach($parkingdetails as $key => $item)
        <div class="flex gap-7 lg:flex-row s:flex-col">
            <div class="s:w-full lg:w-[60%] xxxl:w-[70%] xxxxl:w-[70%]">
                <div class="xxxxl:w-[870px] s:w-full h-fit bg-white rounded-2xl p-5 shadow-sm mb-5">
                    <div id="indicators-carousel" class="relative mb-5" data-carousel="static">
                        <!-- Carousel wrapper -->
                        <div class="relative h-56 overflow-hidden rounded-lg md:h-96 z-0">
                            <!-- Item 1 -->
                            {{-- @if (isset($parkingimage) && count($parkingimage) > 0) --}}
                            @if (isset($item))    
                                <div>
                                    <img src="{{asset($item->imageUri)}}" class="z-0 rounded-lg object-cover w-full" alt="{($item->title}}">
                                </div>
                                {{-- @foreach($parkingimage as $image)
                                <div class="hidden duration-700 ease-in-out" data-carousel-item="active">
                                    <img src="{{asset('upload/'.$image->image)}}" class="absolute block -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2 rounded-lg object-cover w-full" alt="...">
                                </div>
                                @endforeach --}}
                            @else
                            <div>
                                <img src="{{asset('/images/no-image-space.png')}}" class="z-0 rounded-lg object-cover w-full" alt="...">
                            </div>
                            @endif
                        </div>

                        <!-- Slider controls -->
                        <button type="button" class="absolute xxxxl:top-[310px] s:top-[168px] m:top-[184px] md:top-[344px] s:right-10 xxxxl:right-14  z-30 flex items-center justify-center h-10 cursor-pointer" data-carousel-prev>
                            <span class="inline-flex items-center justify-center xxxxl:w-14 xxxxl:h-14 s:w-10 s:h-10 sm:w-10 sm:h-10 bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                                <svg aria-hidden="true" class="w-5 h-5 text-white sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                                <span class="sr-only">Previous</span>
                            </span>
                        </button>
                        <button type="button" class="absolute xxxxl:top-[310px] s:top-[168px] m:top-[184px] md:top-[344px] right-[1px] z-30 flex items-center justify-center h-10 cursor-pointer" data-carousel-next>
                            <span class="inline-flex items-center justify-center xxxxl:w-14 xxxxl:h-14 s:w-10 s:h-10 sm:w-10 sm:h-10 bg-white/30 dark:bg-gray-800/30 group-hover:bg-white/50 dark:group-hover:bg-gray-800/60 group-focus:ring-4 group-focus:ring-white dark:group-focus:ring-gray-800/70 group-focus:outline-none">
                                <svg aria-hidden="true" class="w-5 h-5 text-white sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                <span class="sr-only">Next</span>
                            </span>
                        </button>
                    </div>
                    <div class="flex justify-between xxxxl:items-center mb-5 l:flex-row s:flex-col">
                        <h5 class="font-poppins font-semibold text-black text-2xl tracking-wide xxxxl:mb-0 s:mb-3">{{$item->title}}</h5>
                        @if(isset($reviews) && count($reviews) > 0)
                        <div class="flex justify-center bg-light-orange w-[71px] h-[43px] rounded-lg items-center gap-1" style="display:none">
                            <img src="{{asset('website/icon/star.svg')}}" alt="" class="w-5">
                            <h6 class="font-poppins font-normal text-[#8896AB] text-lg">{{$rating}}</h6>
                        </div>
                        @else
                        <div class="flex justify-center bg-light-orange w-auto h-[43px] p-2 rounded-lg items-center gap-1">
                            <h1 class="font-poppins font-normal text-[#556987] text-base">{{__('No Reviews')}}</h1>
                        </div>
                        @endif
                    </div>
                    <div class="flex gap-3">
                        <img src="{{asset('website/icon/location.svg')}}" alt="" class="w-6 h-6 mt-1">
                        <p class="font-poppins font-normal text-[#556987] text-lg">{{$item->address}}</p>
                    </div>
                </div>
                <div class="xxxxl:w-[870px] s:w-full h-fit bg-white rounded-2xl p-5 shadow-sm mb-5">
                    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                        <ul class="flex l:flex-row s:flex-col flex-wrap -mb-px font-poppins font-medium text-lg text-[#556987]" id="myTab" data-tabs-toggle="#myTabContent" role="tablist">
                            <li class="mr-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="about-tab" data-tabs-target="#about" type="button" role="tab" aria-controls="about" aria-selected="false">{{__('About')}}</button>
                            </li>
                            <li class="mr-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="services-tab" data-tabs-target="#services" type="button" role="tab" aria-controls="services" aria-selected="false">{{__('Services')}}</button>
                            </li>
                            <li class="mr-2" role="presentation">
                                <button class="inline-block p-4 border-b-2 rounded-t-lg" id="reviews-tab" data-tabs-target="#reviews" type="button" role="tab" aria-controls="reviews" aria-selected="false">{{__('Reviews')}}</button>
                            </li>
                        </ul>
                    </div>
                    <div id="myTabContent">
                        <div class="hidden p-4" id="about" role="tabpanel" aria-labelledby="about-tab">
                            <p class="font-poppins font-normal text-base text-[#404F65]">{{$item->description}}</p>
                        </div>


                        <div class="hidden p-4" id="services" role="tabpanel" aria-labelledby="services-tab">
                            <div class="grid xl:grid-cols-4 gap-7 mb-7 s:grid-cols-1 l:grid-cols-2 md:grid-cols-3">
                                @foreach($facilities as $facilitie)
                                <div class="bg-white p-5 rounded-lg border border-light-gray">
                                    <div class="mb-5">
                                        <img src="{{asset('upload/'.$facilitie->image)}}" alt="" class="mx-auto w-[54px] h-[54px] object-contain">
                                    </div>

                                    <h3 class="font-poppins font-normal text-dark-gray text-base text-center">{{$facilitie->title}}</h3>
                                </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="hidden p-4" id="reviews" role="tabpanel" aria-labelledby="reviews-tab">
                            @if(isset($reviews) && count($reviews) > 0)
                            @foreach($reviews as $review)
                            <div class="mb-5">
                                <div class="flex justify-between l:items-center mb-5 l:flex-row s:flex-col">
                                    <div class="flex gap-3 items-center">
                                        @if($review->user)
                                            <img src="{{ asset('upload/' . $review->user->image) }}" 
                                                alt="" 
                                                class="w-14 h-14 object-cover rounded-full">
                                        @else
                                            <img src="{{ asset('images/default-user.png') }}" 
                                                alt="Default User" 
                                                class="w-14 h-14 object-cover rounded-full">
                                        @endif
                                        <div>
                                            @if($review->user)
                                            <h6 class="font-poppins font-medium text-black text-lg mb-1">{{$review->user->name}}</h6>
                                            <div class="flex gap-2">
                                                @if(isset($review->star) && $review->star != 0)
                                                @for($i = 1; $i <= 5; $i++) <span class="{{ $i <= $review->star ? 'fa fa-star checked text-[#F59E0B]' : 'fa fa-star text-[#D5DAE1]' }}"></span>
                                                    @endfor
                                                    @else
                                                    <span class="fa fa-star checked text-[#D5DAE1]"></span>
                                                    <span class="fa fa-star checked text-[#D5DAE1]"></span>
                                                    <span class="fa fa-star checked text-[#D5DAE1]"></span>
                                                    <span class="fa fa-star checked text-[#D5DAE1]"></span>
                                                    <span class="fa fa-star checked text-[#D5DAE1]"></span>

                                                    @endif
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="l:mt-0 l:mr-0 s:mt-5 s:mr-28 font-poppins font-medium text-[#8896AB] text-sm">
                                        @if ($review->created_at->isToday())
                                        Today
                                        @elseif($review->created_at->isYesterday())
                                        Yesterday
                                        @else
                                        {{ $review->created_at->diffForHumans() }}
                                        @endif

                                    </div>
                                </div>
                                <p class="font-poppins font-normal text-base text-[#404F65]">{{$review->description}}</p>
                            </div>
                            <ul class="border border-light-gray mb-5"></ul>
                            @endforeach
                            @else
                            <div class="text-center">
                                <h5 class="font-poppins font-medium text-lg text-[#556987] tracking-wide xxxxl:mb-0 s:mb-3">{{ __('No Reviews') }}</h5>
                            </div>
                            @endif

                        </div>

                    </div>

                </div>
            </div>
            <div class="s:w-full lg:w-[40%] xxxl:w-[30%] xxxxl:w-[30%]">
                <div class="bg-white h-fit rounded-2xl p-5 shadow-sm mb-3">
                    <h5 class="font-poppins font-semibold text-2xl text-[#404F65] mb-3">{{__('Parking')}}</h5>
                    <form action="{{url('/parkingspace_booking')}}" method="post">
                        @csrf
                        <?php
                        $parkingspace = session()->get('parkingspace');

                        ?>
                        <input type="hidden" name="owner_id" value="{{$item->owner_id}}">
                        <input type="hidden" name="space_id" value="{{$item->id}}">
                        <input type="hidden" name="user_id" value="{{Auth::guard('appuser')->user()->id}}">
                        <input type="hidden" name="price_par_hour" value="{{ $parkingspace['price_par_hour'] ?? 0 }}">
                        <input type="hidden" name="title" value="{{$item->title}}">
                        <input type="hidden" name="address" value="{{$item->address}}">
                        <input type="hidden" name="rating" value="{{$rating}}">
                        <input type="hidden" name="tax" id="tax" value="">
                        <input type="hidden" name="base_price" id="base_price" value="">
                        <div class="mb-3">
                            <label for="intime" class="font-poppins font-normal text-[#8896AB] text-base tracking-wide">{{__('In Time')}}</label>
                            <div class="mt-2">
                                <div>
                                    <input type="text" id="arrivingdatetime" name="arriving_time" placeholder="Select date & time" class="form-control w-full border border-light-gray rounded-lg font-poppins font-normal text-black text-base mt-2 " value="{{session()->has('parkingspace') == true ? $parkingspace['arriving_time'] : '' }}" />
                                    <!-- <input type="datetime-local" name="arriving_time" id="arrivingdatetime" class="form-control w-full border border-light-gray rounded-lg font-poppins font-normal text-black text-base mt-2 " value="{{session()->has('parkingspace') == true ? $parkingspace['arriving_time'] : '' }}"> -->
                                    <span class="text-danger">
                                        @error('arriving_time')
                                        {{$message}}
                                        @enderror
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="intime" class="font-poppins font-normal text-[#8896AB] text-base tracking-wide">{{__('Out Time')}}</label>
                            <div class="mt-2">
                                <div>
                                    <input type="text" id="leavingdatetime" name="leaving_time" placeholder="Select date & time" class="form-control w-full border border-light-gray rounded-lg font-poppins font-normal text-black text-base mt-2 " value="{{session()->has('parkingspace') == true ? $parkingspace['leaving_time'] : '' }}" />
                                    <!-- <input type="datetime-local" name="leaving_time" id="leavingdatetime" class="form-control w-full border border-light-gray rounded-lg font-poppins font-normal text-black text-base mt-2" value="{{session()->has('parkingspace') == true ? $parkingspace['leaving_time'] : ''}}"> -->
                                    <span class="text-danger">
                                        @error('leaving_time')
                                        {{$message}}
                                        @enderror
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="zone_id" class="font-poppins font-normal text-[#8896AB] text-base tracking-wide">
                                {{ __('Select Zone') }}
                            </label>
                            <select name="zone_id" id="zone_id"
                                class="border border-light-gray w-full mt-2 rounded-lg font-poppins font-medium text-black text-base tracking-wide">
                                <option value="">-- Select Zone --</option>
                                @foreach($zones as $zoneId => $zoneName)
                                    <option value="{{ $zoneId }}"
                                        @if(session()->has('parkingspace') && $parkingspace['zone_id'] == $zoneId) selected @endif>
                                        {{ $zoneName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="vehicle" class="font-poppins font-normal text-[#8896AB] text-base tracking-wide">{{__('Vehicle')}}</label>
                            @if(isset($vehicles) && count($vehicles) > 0)
                            <select id="vehicle_id" class="border border-light-gray w-full mt-2 rounded-lg font-poppins font-medium text-black text-base tracking-wide" name="vehicle_id">
                            <option value="">-- Select Vehicle --</option>
                                @foreach($vehicles as $vehicle)
                                <option value="{{$vehicle->id}}" @if(session()->has('parkingspace')){{$vehicle->id == $parkingspace['vehicle_id'] ? 'selected' :''}}@endif>{{$vehicle->brand}}</option>
                                @endforeach
                            </select>
                            @else
                            <div class="relative button_wrapper_vehicle">
                                
                                <select class="border border-light-gray w-full mt-2 rounded-lg font-poppins font-medium text-black text-base tracking-wide cursor-not-allowed">
                                    <option value="" selected disabled>{{__('Please add a vehicle first')}}</option>
                                </select>
                                <a href="javascript:void()" class="flex bg-primary rounded-[6px] px-6 py-2 gap-3 add_vrhicle_btn"
                                    data-modal-target="AddVehicle" data-modal-toggle="AddVehicle">
                                    <img src="{{asset('website/icon/plus.svg')}}" alt="" class="add_vrhicle_image" >
                                </a>
                            </div>
                            @endif
                        </div>
                        <div class="bg-[#F7F8F9] rounded-[4px] p-2 w-fit mb-3">
                            <p>Available Slots: <span class="available_slots">0</span></p>
                        </div>
                        <div class="bg-[#F7F8F9] rounded-[4px] p-2 w-fit mb-3">
                            <p class="font-poppins font-normal text-xs text-[#556987] tracking-wide">{{__('Our system working on hour basis')}}</p>
                        </div>
                        <div class="reserver_parking_price_summary">
                            <h5 class="mb-4">
                                <p class="baseprice price_ps">Base Price: {{$settings->currency_symbol}}<span class="base_price">0.00</span></p>
                                <p class="taxprice price_ps">Tax Price: {{$settings->currency_symbol}}<span class="tax">0.00</span></p>
                                <p class="total_price price_ps">Total Price: {{$settings->currency_symbol}}<span class="calculated_price">{{ number_format($parkingspace['price_par_hour'] ?? 0, 2) }}</span></p>
                            </h5>
                            <!-- <span class="text-base text-[#8896AB]">{{__('/ hr')}}</span> -->
                            
                            @php
                                $price = $parkingspace['price_par_hour'] ?? 0;
                                $availableSlots = $parkingspace['available_slots'] ?? 0; // update this if available_slots is passed in session
                                $isDisabled = ($price == 0 || $availableSlots == 0);
                                $tooltipMessage = $availableSlots == 0 ? 'Slots are not available' : ($price == 0 ? 'Price did not set for this period of time.' : '');
                            @endphp

                            <div class="relative group w-fit reserve_eefect">
                                <button type="submit"
                                    id="reserveBtn"
                                    class="l:w-[260px] s:w-full h-[56px] rounded-[6px] font-poppins font-medium text-white text-lg s:mt-4 xxxxl:mt-0
                                        {{ $isDisabled ? 'bggraydisabled cursor-not-allowed' : 'bg-primary' }}"
                                    {{ $isDisabled ? 'disabled' : '' }}>
                                    {{ __('Reserve') }}
                                </button>

                                @if($isDisabled==true)
                                <div class="tooltip_msg absolute top-full left-1/2 -translate-x-1/2 mt-2 w-max max-w-[250px] bg-[#fef2f2] text-red-700 text-sm rounded shadow p-2 hidden group-hover:block z-10 text-center">
                                    {{ $tooltipMessage }}
                                </div>
                                @endif
                            </div>


                            <!--{{-- @if(isset($_POST['save']))
                            <a href="{{url('/parking_slots')}}"><button type="submit" class="l:w-[260px] s:w-full h-[56px] bg-primary rounded-[6px] font-poppins font-medium text-white text-lg s:mt-4 xxxxl:mt-0">{{__('Reserve')}}</button></a>
                            @elseif
                            <a href="{{url('/parking_space/{id}')}}"><button type="submit" class="l:w-[260px] s:w-[200px] h-[56px] bg-primary rounded-[6px] font-poppins font-medium text-white text-lg s:mt-4 xxxxl:mt-0">{{__('Reserve')}}</button></a>
                            @endif --}}
                            @php
                                $price = $parkingspace['price_par_hour'] ?? 0;
                            @endphp
                            <button type="submit"
                                id="reserveBtn"
                                class="l:w-[260px] s:w-full h-[56px] rounded-[6px] font-poppins font-medium text-white text-lg s:mt-4 xxxxl:mt-0
                                    {{ $price == 0 ? 'bggraydisabled cursor-not-allowed' : 'bg-primary' }}"
                                {{ $price == 0 ? 'disabled' : '' }}>
                                {{ __('Reserve') }}
                            </button>-->
                        </div>
                    </form>
                </div>
                 <div class="bg-white h-fit rounded-2xl p-5 shadow-sm mb-3" style="display:none">
                    <h5 class="font-poppins font-semibold text-2xl text-[#404F65] mb-5">{{__('Customer Reviews')}}</h5>

                    <div class="flex l:items-center gap-3 mb-3 l:flex-row s:flex-col">
                        <div class="bg-[#DCFCE7] w-14 h-9 rounded-lg flex items-center justify-center gap-1">
                            <img src="{{asset('website/icon/green-star.svg')}}" alt="" class="w-5">
                            <h6 class="font-poppins font-medium text-base text-perot">{{__('5')}}</h6>
                        </div>
                        <div class="l:w-64 bg-gray-200 rounded-full h-3 bg-gray">
                            <div class="bg-blue-600 h-3 rounded-full bg-perot" style="width: {{ $all_reviews->per_5_star }}%"></div>
                        </div>
                        <h5 class="font-poppins font-semibold text-sm text-[#4D5F7A]">{{ $all_reviews->per_5_star }}%</h5>
                    </div>
                    <div class="flex l:items-center mb-3 l:flex-row s:flex-col gap-3">
                        <div class="bg-[#DCFCE7] w-14 h-9 rounded-lg flex items-center justify-center gap-1">
                            <img src="{{asset('website/icon/green-star.svg')}}" alt="" class="w-5">
                            <h6 class="font-poppins font-medium text-base text-perot">{{__('4')}}</h6>
                        </div>
                        <div class="l:w-64 bg-gray-200 rounded-full h-3 bg-gray">
                            <div class="bg-blue-600 h-3 rounded-full bg-perot" style="width: {{ $all_reviews->per_4_star }}%"></div>
                        </div>
                        <h5 class="font-poppins font-semibold text-sm text-[#4D5F7A]">{{$all_reviews->per_4_star}}%</h5>
                    </div>
                    <div class="flex l:items-center mb-3 l:flex-row s:flex-col gap-3">
                        <div class="bg-[#FEF5E7] w-14 h-9 rounded-lg flex items-center justify-center gap-1">
                            <img src="{{asset('website/icon/star.svg')}}" alt="" class="w-5">
                            <h6 class="font-poppins font-medium text-base text-[#F59E0B]">{{__('3')}}</h6>
                        </div>
                        <div class="l:w-64 bg-gray-200 rounded-full h-3 bg-gray">
                            <div class="h-3 rounded-full bg-[#F59E0B]" style="width: {{ $all_reviews->per_3_star }}%"></div>
                        </div>
                        <h5 class="font-poppins font-semibold text-sm text-[#4D5F7A]">{{$all_reviews->per_3_star}}%</h5>
                    </div>
                    <div class="flex l:items-center mb-3 l:flex-row s:flex-col gap-3">
                        <div class="bg-[#FEF5E7] w-14 h-9 rounded-lg flex items-center justify-center gap-1">
                            <img src="{{asset('website/icon/star.svg')}}" alt="" class="w-5">
                            <h6 class="font-poppins font-medium text-base text-[#F59E0B]">{{__('2')}}</h6>
                        </div>
                        <div class="l:w-64 bg-gray-200 rounded-full h-3 bg-gray">
                            <div class="h-3 rounded-full bg-[#F59E0B]" style="width: {{ $all_reviews->per_2_star }}%"></div>
                        </div>
                        <h5 class="font-poppins font-semibold text-sm text-[#4D5F7A]">{{$all_reviews->per_2_star}}%</h5>
                    </div>
                    <div class="flex l:items-center mb-3 l:flex-row s:flex-col gap-3">
                        <div class="bg-[#FDEEEC] w-14 h-9 rounded-lg flex items-center justify-center gap-1">
                            <img src="{{asset('website/icon/red-star.svg')}}" alt="" class="w-5">
                            <h6 class="font-poppins font-medium text-base text-dark-orange">{{__('1')}}</h6>
                        </div>
                        <div class="l:w-64 bg-gray-200 rounded-full h-3 bg-gray">
                            <div class="h-3 rounded-full bg-dark-orange" style="width: {{ $all_reviews->per_1_star }}%"></div>
                        </div>
                        <h5 class="font-poppins font-semibold text-sm text-[#4D5F7A]">{{$all_reviews->per_1_star}}%</h5>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
<script>
    var now = new Date();
    var year = now.getFullYear();
    var month = (now.getMonth() + 1).toString().padStart(2, '0');
    var day = now.getDate().toString().padStart(2, '0');
    var hour = now.getHours().toString().padStart(2, '0');
    var minute = now.getMinutes().toString().padStart(2, '0');
    var minDateTime = year + '-' + month + '-' + day + 'T' + hour + ':' + minute;
    document.getElementById('arrivingdatetime').setAttribute('min', minDateTime);
</script>

<script>
    var now = new Date();
    var year = now.getFullYear();
    var month = (now.getMonth() + 1).toString().padStart(2, '0');
    var day = now.getDate().toString().padStart(2, '0');
    var hour = now.getHours().toString().padStart(2, '0');
    var minute = now.getMinutes().toString().padStart(2, '0');
    var minDateTime = year + '-' + month + '-' + day + 'T' + hour + ':' + minute;
    document.getElementById('leavingdatetime').setAttribute('min', minDateTime);
</script>


<script>/*
document.addEventListener('DOMContentLoaded', function () {
    const zoneSelect = document.getElementById('zone_id');
    const arrivingInput = document.getElementById('arrivingdatetime');
    const leavingInput = document.getElementById('leavingdatetime');
    const vehicleSelect = document.getElementById('vehicle_id');
    const availableSlotsSpan = document.querySelector('span.available_slots');
    const reserveBtn = document.getElementById('reserveBtn');
    const tooltipMsg = document.querySelector('.tooltip_msg');

    // Create validation message elements for both inputs
    const arrivingValidationMessage = document.createElement('div');
    arrivingValidationMessage.className = 'validation-message text-red-600 text-sm mt-2 font-poppins';
    arrivingValidationMessage.style.display = 'none';
    arrivingInput.parentNode.appendChild(arrivingValidationMessage);

    const leavingValidationMessage = document.createElement('div');
    leavingValidationMessage.className = 'validation-message text-red-600 text-sm mt-2 font-poppins';
    leavingValidationMessage.style.display = 'none';
    leavingInput.parentNode.appendChild(leavingValidationMessage);

    // Set datetime constraints
    setDateTimeConstraints();

    // Function to show validation message with toast
    function showValidationMessage(message, inputType = 'leaving') {
        // Remove existing toast if any
        const existingToast = document.querySelector('.validation-toast');
        if (existingToast) {
            existingToast.remove();
        }
        
        // Create new toast
        const toast = document.createElement('div');
        toast.className = 'validation-toast';
        toast.textContent = message;
        document.body.appendChild(toast);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 5000);
        
        // Show inline message for the appropriate input
        if (inputType === 'arriving') {
            arrivingValidationMessage.textContent = message;
            arrivingValidationMessage.style.display = 'block';
            leavingValidationMessage.style.display = 'none';
        } else {
            leavingValidationMessage.textContent = message;
            leavingValidationMessage.style.display = 'block';
            arrivingValidationMessage.style.display = 'none';
        }
    }

    // Function to hide validation messages
    function hideValidationMessages() {
        arrivingValidationMessage.style.display = 'none';
        leavingValidationMessage.style.display = 'none';
    }

    // Function to set datetime constraints
    function setDateTimeConstraints() {
        const now = new Date();
        
        // Minimum time: 30 minutes from now
        const minTime = new Date(now.getTime() + 30 * 60000);
        
        // Maximum time: 3 hours from now
        const maxTime = new Date(now.getTime() + 3 * 60 * 60000);

        // Format for datetime-local input (YYYY-MM-DDTHH:MM)
        const formatDateTime = (date) => {
            return date.toISOString().slice(0, 16);
        };

        // Set min and max for arriving time
        arrivingInput.min = formatDateTime(minTime);
        arrivingInput.max = formatDateTime(maxTime);

        // Set initial min for leaving time (will be updated when arriving time is set)
        leavingInput.min = formatDateTime(minTime);

        // Validate arriving time when it changes
        arrivingInput.addEventListener('change', function() {
            hideValidationMessages();
            
            if (this.value) {
                const arrivingTime = new Date(this.value);
                const currentTime = new Date();
                const minAllowedTime = new Date(currentTime.getTime() + 30 * 60000);
                const maxAllowedTime = new Date(currentTime.getTime() + 3 * 60 * 60000);

                // Validate arriving time constraints
                if (arrivingTime < minAllowedTime) {
                    showValidationMessage('Reservation must be at least 30 minutes from now', 'arriving');
                    this.value = '';
                    return;
                }

                if (arrivingTime > maxAllowedTime) {
                    showValidationMessage('Reservation cannot be more than 3 hours from now', 'arriving');
                    this.value = '';
                    return;
                }

                // If arriving time is valid, update leaving time constraints
                const minLeaving = new Date(arrivingTime.getTime() + 30 * 60000);
                const maxLeaving = new Date(arrivingTime.getTime() + 3 * 60 * 60000);
                
                leavingInput.min = formatDateTime(minLeaving);
                leavingInput.max = formatDateTime(maxLeaving);
                
                // If leaving time is set but now invalid due to new arriving time, clear it
                if (leavingInput.value) {
                    const leavingTime = new Date(leavingInput.value);
                    if (leavingTime < minLeaving) {
                        showValidationMessage('Leaving time must be at least 30 minutes after arriving time', 'leaving');
                        leavingInput.value = '';
                        calculatePrice();
                    } else if (leavingTime > maxLeaving) {
                        showValidationMessage('Reservation cannot exceed 3 hours', 'leaving');
                        leavingInput.value = '';
                        calculatePrice();
                    } else {
                        // If leaving time is still valid, recalculate price
                        calculatePrice();
                    }
                }
            } else {
                // If arriving time is cleared, reset leaving time constraints
                leavingInput.min = formatDateTime(minTime);
                leavingInput.value = '';
                calculatePrice();
            }
        });

        // Validate leaving time when it changes
        leavingInput.addEventListener('change', function() {
            hideValidationMessages();
            
            if (arrivingInput.value && this.value) {
                const arrivingTime = new Date(arrivingInput.value);
                const leavingTime = new Date(this.value);
                const minLeaving = new Date(arrivingTime.getTime() + 30 * 60000);
                const maxLeaving = new Date(arrivingTime.getTime() + 3 * 60 * 60000);

                if (leavingTime < minLeaving) {
                    showValidationMessage('Leaving time must be at least 30 minutes after arriving time', 'leaving');
                    this.value = '';
                    calculatePrice();
                    return;
                }

                if (leavingTime > maxLeaving) {
                    showValidationMessage('Reservation cannot exceed 3 hours', 'leaving');
                    this.value = '';
                    calculatePrice();
                    return;
                }

                // If valid, proceed with calculation
                calculatePrice();
            } else if (this.value && !arrivingInput.value) {
                showValidationMessage('Please select arriving time first', 'leaving');
                this.value = '';
            }
        });

        // Real-time validation for arriving time (on input)
        arrivingInput.addEventListener('input', function() {
            if (this.value) {
                const arrivingTime = new Date(this.value);
                const currentTime = new Date();
                const minAllowedTime = new Date(currentTime.getTime() + 30 * 60000);
                const maxAllowedTime = new Date(currentTime.getTime() + 3 * 60 * 60000);

                if (arrivingTime < minAllowedTime) {
                    arrivingInput.setCustomValidity('Reservation must be at least 30 minutes from now');
                } else if (arrivingTime > maxAllowedTime) {
                    arrivingInput.setCustomValidity('Reservation cannot be more than 3 hours from now');
                } else {
                    arrivingInput.setCustomValidity('');
                }
            } else {
                arrivingInput.setCustomValidity('');
            }
        });

        // Hide validation messages when user starts typing
        arrivingInput.addEventListener('focus', hideValidationMessages);
        leavingInput.addEventListener('focus', hideValidationMessages);
    }

    // Function to handle reserve button state
    function handleReserveButton(availableSlots) {
        if (availableSlots > 0) {
            reserveBtn.classList.remove('bggraydisabled', 'cursor-not-allowed');
            reserveBtn.classList.add('bg-primary');
            reserveBtn.disabled = false;
            if (tooltipMsg) tooltipMsg.style.display = 'none';
        } else {
            reserveBtn.classList.add('bggraydisabled', 'cursor-not-allowed');
            reserveBtn.classList.remove('bg-primary');
            reserveBtn.disabled = true;
            if (tooltipMsg) {
                tooltipMsg.textContent = 'Slots are not available';
                tooltipMsg.style.display = 'block';
            }
        }
    }

    // Call price calculation on datetime or vehicle change
    function calculatePrice() {
        const arriving_time = arrivingInput.value;
        const leaving_time = leavingInput.value;
        const space_id = document.querySelector('input[name="space_id"]').value;
        const vehicle_id = vehicleSelect.value;

        if (arriving_time && leaving_time && vehicle_id) {
            fetch("{{ url('/calculate_price') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ arriving_time, leaving_time, space_id, vehicle_id })
            })
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    document.querySelector('.calculated_price').textContent = parseFloat(response.total_price).toFixed(2);
                    document.querySelector('.base_price').textContent = parseFloat(response.base_price).toFixed(2);
                    document.querySelector('.tax').textContent = parseFloat(response.tax).toFixed(2);
                    document.getElementById('base_price').value = response.base_price;
                    document.getElementById('tax').value = response.tax;
                    document.querySelector('input[name="price_par_hour"]').value = response.total_price;
                }
            });
        } else {
            // Reset prices if any field is missing
            document.querySelector('.calculated_price').textContent = '0.00';
            document.querySelector('.base_price').textContent = '0.00';
            document.querySelector('.tax').textContent = '0.00';
            document.getElementById('base_price').value = '';
            document.getElementById('tax').value = '';
            document.querySelector('input[name="price_par_hour"]').value = '0';
        }
    }

    // Fetch available slots on zone change
    zoneSelect.addEventListener('change', function () {
        const zoneId = this.value;

        if (zoneId !== '') {
            fetch(`/zone/${zoneId}/available-slots`)
                .then(res => res.json())
                .then(data => {
                    const availableSlots = data.available_slots ?? 0;
                    availableSlotsSpan.textContent = availableSlots;
                    handleReserveButton(availableSlots);
                })
                .catch(error => {
                    console.error('Error fetching slots:', error);
                    availableSlotsSpan.textContent = 0;
                    handleReserveButton(0);
                    if (tooltipMsg) {
                        tooltipMsg.textContent = 'Error fetching slots';
                        tooltipMsg.style.display = 'block';
                    }
                });
        } else {
            availableSlotsSpan.textContent = 0;
            handleReserveButton(0);
            if (tooltipMsg) {
                tooltipMsg.textContent = 'Please select a zone';
                tooltipMsg.style.display = 'block';
            }
        }
    });

    // Trigger calculatePrice on time or vehicle change
    [arrivingInput, leavingInput, vehicleSelect].forEach(el => {
        el.addEventListener('change', calculatePrice);
    });

    // Initial calculation if values exist (from session)
    calculatePrice();
});
*/
/*
document.addEventListener('DOMContentLoaded', function () {
    const zoneSelect = document.getElementById('zone_id');
    const arrivingInput = document.getElementById('arrivingdatetime');
    const leavingInput = document.getElementById('leavingdatetime');
    const vehicleSelect = document.getElementById('vehicle_id');
    const availableSlotsSpan = document.querySelector('span.available_slots');
    const reserveBtn = document.getElementById('reserveBtn');
    const tooltipMsg = document.querySelector('.tooltip_msg');

    // Create validation message elements for both inputs
    const arrivingValidationMessage = document.createElement('div');
    arrivingValidationMessage.className = 'validation-message text-red-600 text-sm mt-2 font-poppins';
    arrivingValidationMessage.style.display = 'none';
    arrivingInput.parentNode.appendChild(arrivingValidationMessage);

    const leavingValidationMessage = document.createElement('div');
    leavingValidationMessage.className = 'validation-message text-red-600 text-sm mt-2 font-poppins';
    leavingValidationMessage.style.display = 'none';
    leavingInput.parentNode.appendChild(leavingValidationMessage);

    // Set datetime constraints
    setDateTimeConstraints();

    // Function to show validation message with toast
    function showValidationMessage(message, inputType = 'leaving') {
        const existingToast = document.querySelector('.validation-toast');
        if (existingToast) {
            existingToast.remove();
        }

        const toast = document.createElement('div');
        toast.className = 'validation-toast';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 5000);

        if (inputType === 'arriving') {
            arrivingValidationMessage.textContent = message;
            arrivingValidationMessage.style.display = 'block';
            leavingValidationMessage.style.display = 'none';
        } else {
            leavingValidationMessage.textContent = message;
            leavingValidationMessage.style.display = 'block';
            arrivingValidationMessage.style.display = 'none';
        }
    }

    function hideValidationMessages() {
        arrivingValidationMessage.style.display = 'none';
        leavingValidationMessage.style.display = 'none';
    }

    // ✅ Updated function (no Math.abs)
    function getTimeDifferenceInMinutes(date1, date2) {
        return (date1 - date2) / (1000 * 60);
    }

    function clearInputValue(inputElement) {
        if (inputElement && inputElement.value) {
            inputElement.value = '';
            const event = new Event('change', { bubbles: true });
            inputElement.dispatchEvent(event);
        }
    }

    function setDateTimeConstraints() {
        const now = new Date();

        const formatDateTime = (date) => {
            return date.toISOString().slice(0, 16);
        };

        arrivingInput.min = formatDateTime(now);

        arrivingInput.addEventListener('change', function() {
            hideValidationMessages();

            if (this.value) {
                //console.log('Arriving Input Changed (raw):', this.value);
                const arrivingTime = parseDateTimeLocal(this.value);
                const currentTime = new Date();
                //console.log('Arriving Parsed:', arrivingTime);
                //console.log('Current Time:', currentTime);

                const timeDiffMinutes = getTimeDifferenceInMinutes(arrivingTime, currentTime);

                if (timeDiffMinutes < 0) {
                    showValidationMessage('Reservation cannot be in the past', 'arriving');
                    clearInputValue(this);
                    return;
                }

                if (timeDiffMinutes < 30) {
                    showValidationMessage('Reservation must be at least 30 minutes from now', 'arriving');
                    clearInputValue(this);
                    return;
                }

                if (timeDiffMinutes > 180) {
                    showValidationMessage('Reservation cannot be more than 3 hours from now', 'arriving');
                    clearInputValue(this);
                    return;
                }

                const minLeaving = new Date(arrivingTime.getTime() + 30 * 60000);
                const maxLeaving = new Date(arrivingTime.getTime() + 3 * 60 * 60000);

                leavingInput.min = formatDateTime(minLeaving);
                leavingInput.max = formatDateTime(maxLeaving);

                if (leavingInput.value) {
                    const leavingTime = new Date(leavingInput.value);
                    const leavingTimeDiffMinutes = getTimeDifferenceInMinutes(leavingTime, arrivingTime);

                    if (leavingTimeDiffMinutes < 30) {
                        showValidationMessage('Leaving time must be at least 30 minutes after arriving time', 'leaving');
                        clearInputValue(leavingInput);
                    } else if (leavingTimeDiffMinutes > 180) {
                        showValidationMessage('Reservation cannot exceed 3 hours', 'leaving');
                        clearInputValue(leavingInput);
                    } else {
                        calculatePrice();
                    }
                }
            } else {
                clearInputValue(leavingInput);
            }
        });

        leavingInput.addEventListener('change', function() {
            hideValidationMessages();

            if (arrivingInput.value && this.value) {
                const arrivingTime = new Date(arrivingInput.value);
                const leavingTime = new Date(this.value);
                const leavingTimeDiffMinutes = getTimeDifferenceInMinutes(leavingTime, arrivingTime);

                if (leavingTimeDiffMinutes < 30) {
                    showValidationMessage('Leaving time must be at least 30 minutes after arriving time', 'leaving');
                    clearInputValue(this);
                    return;
                }

                if (leavingTimeDiffMinutes > 180) {
                    showValidationMessage('Reservation cannot exceed 3 hours', 'leaving');
                    clearInputValue(this);
                    return;
                }

                calculatePrice();
            } else if (this.value && !arrivingInput.value) {
                showValidationMessage('Please select arriving time first', 'leaving');
                clearInputValue(this);
            }
        });

        arrivingInput.addEventListener('focus', hideValidationMessages);
        leavingInput.addEventListener('focus', hideValidationMessages);

        hideValidationMessages();
    }

    function handleReserveButton(availableSlots) {
        if (availableSlots > 0) {
            reserveBtn.classList.remove('bggraydisabled', 'cursor-not-allowed');
            reserveBtn.classList.add('bg-primary');
            reserveBtn.disabled = false;
            if (tooltipMsg) tooltipMsg.style.display = 'none';
        } else {
            reserveBtn.classList.add('bggraydisabled', 'cursor-not-allowed');
            reserveBtn.classList.remove('bg-primary');
            reserveBtn.disabled = true;
            if (tooltipMsg) {
                tooltipMsg.textContent = 'Slots are not available';
                tooltipMsg.style.display = 'block';
            }
        }
    }

    function parseDateTimeLocal(value) {
        if (!value) return null;

        // Case 1: HTML datetime-local format (YYYY-MM-DDTHH:MM)
        if (value.includes("T")) {
            const [datePart, timePart] = value.split("T");
            const [year, month, day] = datePart.split("-").map(Number);
            const [hour, minute] = timePart.split(":").map(Number);
            return new Date(year, month - 1, day, hour, minute);
        }

        // Case 2: Custom format (DD-MM-YYYY h:mm AM/PM)
        const parts = value.split(" ");
        if (parts.length === 3) {
            const [day, month, year] = parts[0].split("-").map(Number);
            let [hour, minute] = parts[1].split(":").map(Number);
            const meridian = parts[2].toUpperCase();

            if (meridian === "PM" && hour < 12) hour += 12;
            if (meridian === "AM" && hour === 12) hour = 0;

            return new Date(year, month - 1, day, hour, minute);
        }

        return null; // Fallback if format doesn’t match
    }

    function calculatePrice() {
        const arriving_time = arrivingInput.value;
        const leaving_time = leavingInput.value;
        const space_id = document.querySelector('input[name="space_id"]').value;
        const vehicle_id = vehicleSelect.value;

        if (arriving_time && leaving_time && vehicle_id) {
            fetch("{{ url('/calculate_price') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ arriving_time, leaving_time, space_id, vehicle_id })
            })
            .then(res => res.json())
            .then(response => {
                if (response.success) {
                    document.querySelector('.calculated_price').textContent = parseFloat(response.total_price).toFixed(2);
                    document.querySelector('.base_price').textContent = parseFloat(response.base_price).toFixed(2);
                    document.querySelector('.tax').textContent = parseFloat(response.tax).toFixed(2);
                    document.getElementById('base_price').value = response.base_price;
                    document.getElementById('tax').value = response.tax;
                    document.querySelector('input[name="price_par_hour"]').value = response.total_price;
                }
            });
        } else {
            document.querySelector('.calculated_price').textContent = '0.00';
            document.querySelector('.base_price').textContent = '0.00';
            document.querySelector('.tax').textContent = '0.00';
            document.getElementById('base_price').value = '';
            document.getElementById('tax').value = '';
            document.querySelector('input[name="price_par_hour"]').value = '0';
        }
    }

    zoneSelect.addEventListener('change', function () {
        const zoneId = this.value;

        if (zoneId !== '') {
            fetch(`/zone/${zoneId}/available-slots`)
                .then(res => res.json())
                .then(data => {
                    const availableSlots = data.available_slots ?? 0;
                    availableSlotsSpan.textContent = availableSlots;
                    handleReserveButton(availableSlots);
                })
                .catch(error => {
                    console.error('Error fetching slots:', error);
                    availableSlotsSpan.textContent = 0;
                    handleReserveButton(0);
                    if (tooltipMsg) {
                        tooltipMsg.textContent = 'Error fetching slots';
                        tooltipMsg.style.display = 'block';
                    }
                });
        } else {
            availableSlotsSpan.textContent = 0;
            handleReserveButton(0);
            if (tooltipMsg) {
                tooltipMsg.textContent = 'Please select a zone';
                tooltipMsg.style.display = 'block';
            }
        }
    });

    [arrivingInput, leavingInput, vehicleSelect].forEach(el => {
        el.addEventListener('change', calculatePrice);
    });

    calculatePrice();
});
*/

document.addEventListener('DOMContentLoaded', function () {
    const zoneSelect = document.getElementById('zone_id');
    const arrivingInput = document.getElementById('arrivingdatetime');
    const leavingInput = document.getElementById('leavingdatetime');
    const vehicleSelect = document.getElementById('vehicle_id');
    const availableSlotsSpan = document.querySelector('span.available_slots');
    const reserveBtn = document.getElementById('reserveBtn');
    const tooltipMsg = document.querySelector('.tooltip_msg');

    // Create validation message elements
    const arrivingValidationMessage = document.createElement('div');
    arrivingValidationMessage.className = 'validation-message text-red-600 text-sm mt-2 font-poppins';
    arrivingValidationMessage.style.display = 'none';
    arrivingInput.parentNode.appendChild(arrivingValidationMessage);

    const leavingValidationMessage = document.createElement('div');
    leavingValidationMessage.className = 'validation-message text-red-600 text-sm mt-2 font-poppins';
    leavingValidationMessage.style.display = 'none';
    leavingInput.parentNode.appendChild(leavingValidationMessage);

    // Initialize constraints
    setDateTimeConstraints();

    // ===== Helper Functions =====
    function showValidationMessage(message, inputType = 'leaving') {
        document.querySelectorAll('.validation-toast').forEach(el => el.remove());

        const toast = document.createElement('div');
        toast.className = 'validation-toast';
        toast.textContent = message;
        document.body.appendChild(toast);

        setTimeout(() => toast.remove(), 5000);

        if (inputType === 'arriving') {
            arrivingValidationMessage.textContent = message;
            arrivingValidationMessage.style.display = 'block';
            leavingValidationMessage.style.display = 'none';
        } else {
            leavingValidationMessage.textContent = message;
            leavingValidationMessage.style.display = 'block';
            arrivingValidationMessage.style.display = 'none';
        }
    }

    function showSuccessToast(message) {
        document.querySelectorAll('.success-toast').forEach(el => el.remove());
        const toast = document.createElement('div');
        toast.className = 'success-toast bg-green-500 text-white p-3 rounded-lg shadow-lg fixed top-4 right-4 z-50';
        toast.textContent = message;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 4000);
    }

    function hideValidationMessages() {
        arrivingValidationMessage.style.display = 'none';
        leavingValidationMessage.style.display = 'none';
    }

    function getTimeDifferenceInMinutes(date1, date2) {
        return (date1 - date2) / (1000 * 60);
    }

    function clearInputValue(inputElement) {
        if (inputElement && inputElement.value) {
            inputElement.value = '';
            inputElement.dispatchEvent(new Event('change', { bubbles: true }));
        }
    }

    // ✅ Robust Date Parser
    function parseDateTimeLocal(value) {
        if (!value) return null;

        // Case 1: HTML datetime-local format (YYYY-MM-DDTHH:MM)
        if (value.includes('T')) {
            const [datePart, timePart] = value.split('T');
            const [year, month, day] = datePart.split('-').map(Number);
            const [hour, minute] = timePart.split(':').map(Number);
            return new Date(year, month - 1, day, hour, minute);
        }

        // Case 2: Custom format (DD-MM-YYYY h:mm AM/PM)
        const parts = value.split(' ');
        if (parts.length === 3) {
            const [day, month, year] = parts[0].split('-').map(Number);
            let [hour, minute] = parts[1].split(':').map(Number);
            const meridian = parts[2].toUpperCase();
            if (meridian === 'PM' && hour < 12) hour += 12;
            if (meridian === 'AM' && hour === 12) hour = 0;
            return new Date(year, month - 1, day, hour, minute);
        }

        return null;
    }

    // ===== Main Logic =====
    function setDateTimeConstraints() {
        const now = new Date();
        const todayEnd = new Date();
        todayEnd.setHours(23, 59, 59, 999);

        const formatDateTime = date => date.toISOString().slice(0, 16);

        arrivingInput.min = formatDateTime(now);
        arrivingInput.max = formatDateTime(todayEnd);
        leavingInput.min = formatDateTime(now);
        leavingInput.max = formatDateTime(todayEnd);

        arrivingInput.addEventListener('change', function () {
            hideValidationMessages();
            if (!this.value) return clearInputValue(leavingInput);

            const arrivingTime = parseDateTimeLocal(this.value);
            const currentTime = new Date();
            const diff = getTimeDifferenceInMinutes(arrivingTime, currentTime);

            if (diff < 0) {
                showValidationMessage('Reservation cannot be in the past', 'arriving');
                return clearInputValue(this);
            }
            if (diff < 30) {
                showValidationMessage('Reservation must be at least 30 minutes from now', 'arriving');
                return clearInputValue(this);
            }
            if (diff > 180) {
                showValidationMessage('Reservation cannot be more than 3 hours from now', 'arriving');
                return clearInputValue(this);
            }

            const minLeaving = new Date(arrivingTime.getTime() + 30 * 60000);
            const maxLeaving = new Date(arrivingTime.getTime() + 3 * 60 * 60000);
            const maxAllowedLeaving = new Date(Math.min(maxLeaving.getTime(), todayEnd.getTime()));

            leavingInput.min = formatDateTime(minLeaving);
            leavingInput.max = formatDateTime(maxAllowedLeaving);

            showSuccessToast('Arriving time is valid! Now select leaving time.');

            // Check existing leaving time validity
            if (leavingInput.value) {
                const leavingTime = parseDateTimeLocal(leavingInput.value);
                const leavingDiff = getTimeDifferenceInMinutes(leavingTime, arrivingTime);
                if (leavingDiff < 30) {
                    showValidationMessage('Leaving time must be at least 30 minutes after arriving time', 'leaving');
                    clearInputValue(leavingInput);
                } else if (leavingDiff > 180) {
                    showValidationMessage('Reservation cannot exceed 3 hours', 'leaving');
                    clearInputValue(leavingInput);
                } else {
                    calculatePrice();
                }
            }
        });

        leavingInput.addEventListener('change', function () {
            console.log('Leaving Input Changed (raw):', this.value);
            console.log('Arriving Input Value:', arrivingInput.value);
            hideValidationMessages();

            if (!arrivingInput.value && this.value) {
                showValidationMessage('Please select arriving time first', 'leaving');
                return clearInputValue(this);
            }

            const arrivingTime = parseDateTimeLocal(arrivingInput.value);
            let leavingTime = parseDateTimeLocal(this.value);
            if (!arrivingTime || !leavingTime) return;

            // Handle next-day rollover case
            let diff = getTimeDifferenceInMinutes(leavingTime, arrivingTime);
            if (diff < 0 && Math.abs(diff) < 24 * 60) {
                leavingTime.setDate(leavingTime.getDate() + 1);
                diff = getTimeDifferenceInMinutes(leavingTime, arrivingTime);
                console.log('Adjusted leaving to next day');
            }

            console.log('Leaving diff (minutes):', diff);

            if (diff < 30) {
                showValidationMessage('Leaving time must be at least 30 minutes after arriving time', 'leaving');
                return clearInputValue(this);
            }
            if (diff > 180) {
                showValidationMessage('Reservation cannot exceed 3 hours', 'leaving');
                return clearInputValue(this);
            }

            showSuccessToast('Perfect! Your reservation timing is valid.');
            calculatePrice();
        });

        arrivingInput.addEventListener('focus', hideValidationMessages);
        leavingInput.addEventListener('focus', hideValidationMessages);
    }

    function handleReserveButton(availableSlots) {
        if (availableSlots > 0) {
            reserveBtn.classList.remove('bggraydisabled', 'cursor-not-allowed');
            reserveBtn.classList.add('bg-primary');
            reserveBtn.disabled = false;
            if (tooltipMsg) tooltipMsg.style.display = 'none';
            showSuccessToast('Slots available! You can proceed with reservation.');
        } else {
            reserveBtn.classList.add('bggraydisabled', 'cursor-not-allowed');
            reserveBtn.classList.remove('bg-primary');
            reserveBtn.disabled = true;
            if (tooltipMsg) {
                tooltipMsg.textContent = 'Slots are not available';
                tooltipMsg.style.display = 'block';
            }
        }
    }

    function calculatePrice() {
        const arriving_time = arrivingInput.value;
        const leaving_time = leavingInput.value;
        const space_id = document.querySelector('input[name="space_id"]').value;
        const vehicle_id = vehicleSelect.value;

        if (arriving_time && leaving_time && vehicle_id) {
            fetch("{{ url('/calculate_price') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ arriving_time, leaving_time, space_id, vehicle_id })
            })
                .then(res => res.json())
                .then(response => {
                    if (response.success) {
                        document.querySelector('.calculated_price').textContent = parseFloat(response.total_price).toFixed(2);
                        document.querySelector('.base_price').textContent = parseFloat(response.base_price).toFixed(2);
                        document.querySelector('.tax').textContent = parseFloat(response.tax).toFixed(2);
                        document.getElementById('base_price').value = response.base_price;
                        document.getElementById('tax').value = response.tax;
                        document.querySelector('input[name="price_par_hour"]').value = response.total_price;
                        showSuccessToast('Price calculated successfully!');
                    }
                });
        } else {
            document.querySelector('.calculated_price').textContent = '0.00';
            document.querySelector('.base_price').textContent = '0.00';
            document.querySelector('.tax').textContent = '0.00';
            document.getElementById('base_price').value = '';
            document.getElementById('tax').value = '';
            document.querySelector('input[name="price_par_hour"]').value = '0';
        }
    }

    zoneSelect.addEventListener('change', function () {
        const zoneId = this.value;
        if (zoneId !== '') {
            fetch(`/zone/${zoneId}/available-slots`)
                .then(res => res.json())
                .then(data => {
                    const availableSlots = data.available_slots ?? 0;
                    availableSlotsSpan.textContent = availableSlots;
                    handleReserveButton(availableSlots);
                })
                .catch(error => {
                    console.error('Error fetching slots:', error);
                    availableSlotsSpan.textContent = 0;
                    handleReserveButton(0);
                    if (tooltipMsg) {
                        tooltipMsg.textContent = 'Error fetching slots';
                        tooltipMsg.style.display = 'block';
                    }
                });
        } else {
            availableSlotsSpan.textContent = 0;
            handleReserveButton(0);
            if (tooltipMsg) {
                tooltipMsg.textContent = 'Please select a zone';
                tooltipMsg.style.display = 'block';
            }
        }
    });

    [arrivingInput, leavingInput, vehicleSelect].forEach(el => {
        el.addEventListener('change', calculatePrice);
    });

    calculatePrice();
});

</script>


<style>
    .bggraydisabled{background: gray}
    p.price_ps {font-size: 18px;}

    /* Add this to your CSS */
    .validation-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 12px 16px;
        border-radius: 8px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        max-width: 300px;
        animation: slideIn 0.3s ease-out;
    }

    @keyframes slideIn {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    .validation-message {
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #dc2626;
        padding: 8px 12px;
        border-radius: 6px;
        margin-top: 8px;
        font-size: 14px;
    }

    .success-toast {
        position: fixed;
        top: 20px;
        right: 20px;
        background-color: #16a34a; /* Tailwind green-600 */
        color: white;
        padding: 12px 16px;
        border-radius: 8px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        font-family: 'Poppins', sans-serif;
        font-size: 14px;
        max-width: 300px;
        animation: slideIn 0.3s ease-out;
    }
    @keyframes fadeInOut {
        0% { opacity: 0; transform: translateY(-10px); }
        10%, 90% { opacity: 1; transform: translateY(0); }
        100% { opacity: 0; transform: translateY(-10px); }
    }
</style>




{{-- Add Vehicle --}}
<div id="AddVehicle" tabindex="-1" aria-hidden="true" class="fixed top-5 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full">
    <div class="relative xxxxl:w-[550px] s:w-full h-full max-w-2xl md:h-auto">
        <!-- Modal content -->
        <div class="relative bg-white rounded-2xl shadow p-6">
            <!-- Modal header -->
            <div class="flex items-start justify-between mb-7">
                <h3 class="font-poppins font-medium text-black text-2xl">
                    {{__('Add vehicle')}}
                </h3>
                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white" data-modal-hide="AddVehicle">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Close modal</span>
                </button>
            </div>
            <!-- Modal body -->
            <form action="" enctype="multipart/form-data">
                <input type="hidden" name="user_id" value="{{ Auth::guard('appuser')->user()->id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-7">
                    <div>
                        <label class="font-poppins font-medium text-black text-base tracking-wide">{{ __('Vehicle brand') }}</label>
                        <input type="text" name="brand" class="w-full border border-[#D5DAE1] rounded-lg mt-2 p-3 font-poppins text-[#667085] text-base">
                        <div class="brand" style="color:red"></div>
                    </div>

                    <div>
                        <label class="font-poppins font-medium text-black text-base tracking-wide">{{ __('Vehicle Model') }}</label>
                        <input type="text" name="model" class="w-full border border-[#D5DAE1] rounded-lg mt-2 p-3 font-poppins text-[#667085] text-base">
                        <div class="model" style="color:red"></div>
                    </div>

                    <div>
                        <label class="font-poppins font-medium text-black text-base tracking-wide">{{ __('Vehicle Number') }}</label>
                        <input type="text" name="vehicle_no" class="w-full border border-[#D5DAE1] rounded-lg mt-2 p-3 font-poppins text-[#667085] text-base">
                        <div class="vehicle_no" style="color:red"></div>
                    </div>

                    <div>
                        <label class="font-poppins font-medium text-black text-base tracking-wide">{{ __('Vehicle Color') }}</label>
                        <input type="text" name="color" class="w-full border border-[#D5DAE1] rounded-lg mt-2 p-3 font-poppins text-[#667085] text-base">
                        <div class="vehicle_color" style="color:red"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-7">
                    <div>
                        <label class="font-poppins font-medium text-black text-base tracking-wide">{{ __('Vehicle RC') }}</label>
                        <input type="file" name="rc" accept=".pdf,.jpg,.jpeg,.png" class="w-full mt-2">
                        <div class="vehicle_rc" style="color:red"></div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-2 mb-10">
                    @foreach($vehicletype as $item)
                    <div class="flex justify-between items-center rounded-lg w-full h-[56px] px-3 bg-light-blue">
                        <div class="flex items-center gap-2">
                            <div class="w-[36px] h-[36px] bg-white rounded-lg">
                            <img src="{{ asset('vehicleType/' . optional($item)->image ?? 'default.png') }}" alt="" class="pl-1.5 pt-2.5 w-[28px] h-[28px]">
                            </div>
                            <label for="bike" class="font-poppins font-normal text-base text-black tracking-wide">{{ $item->title }}</label>
                        </div>
                        <input type="checkbox" value="{{ $item->id }}" name="vehicle_type_id" class="w-[20px] h-[20px] text-blue-600 border-[#BAC7D5] rounded">
                    </div>
                    @endforeach
                    <div class="vehicle_type_id" style="color:red"></div>
                </div>

                <button type="button" class="w-full bg-primary rounded-md font-poppins font-medium text-white text-base py-3 tracking-wide" onclick="addVehicle()">
                    {{ __('Add vehicle') }}
                </button>
            </form>
        </div>
    </div>
</div>

@endsection



