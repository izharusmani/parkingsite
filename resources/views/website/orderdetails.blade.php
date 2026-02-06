@extends('website.layout.app', ['activePage' => 'orderdetails'])
@section('content')
<div class="container">
    <div class="content_section row" style="padding: 60px 0;">
        <a href="{{url('/display_parking_booking')}}"><img src="{{asset('website/icon/left-arrow.svg')}}" alt="" class="mb-10"></a>
        <div class="flex gap-8 xl:flex-row s:flex-col">
            <div>
                {{-- Booking Details --}}
                <div class="bg-white rounded-2xl xxxxl:p-6 xxxxl:w-[872px] shadow-sm mb-6 s:p-4 s:w-full">
                    <h5 class="font-poppins font-semibold text-[#404F65] text-2xl tracking-wide mb-7">{{__('Booking Details')}}</h5>
                    <div class="flex justify-between l:items-center mb-8 l:flex-row s:flex-col">
                        <div class="xxxxl:mb-0 s:mb-5">
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-1">{{__('Booking id')}}</h6>
                            <h5 class="font-poppins font-medium text-[#404F65] text-base">#{{$orderdetails->id}}</h5>
                        </div>
                        <button class="bg-light-blue font-poppins font-medium text-base text-primary px-4 py-1 rounded tracking-wide">{{__('Booked')}}</button>
                    </div>
                    <div class="flex l:gap-12 s:gap-5 mb-8 l:flex-row s:flex-col">
                        <!-- <div>
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-1">{{__('Slot')}}</h6>
                            <h5 class="font-poppins font-medium text-[#404F65] text-base">{{-- $orderdetails->SpaceSlot->name --}}</h5>
                        </div> -->
                        <div>
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-1">{{__('Vehicle')}}</h6>
                            <h5 class="font-poppins font-medium text-[#404F65] text-base">{{$orderdetails->Vehicle->brand}}</h5>
                        </div>
                        <div>
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-1">{{__('Vehicle number')}}</h6>
                            <h5 class="font-poppins font-medium text-[#404F65] text-base">{{$orderdetails->Vehicle->vehicle_no}}</h5>
                        </div>
                    </div>
                    <div class="flex justify-between xxxxl:items-center md:flex-row s:flex-col">
                        <div class="xxxxl:mb-0 s:mb-5">
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-1">{{__('In time')}}</h6>
                            <h5 class="font-poppins font-medium text-[#404F65] text-base">{{ \Carbon\Carbon::parse($orderdetails->arriving_time)->format('d-m-Y, h:i A') }}</h5>
                        </div>
                        <div class="flex items-center xxxxl:mb-0 s:mb-5">
                            <span class="border h-px w-full bg-light-gray md:w-[60px] s:w-[60px] md:mr-5 s:mr-2"></span>
                            <div class="flex gap-2">
                                <img src="{{asset('website/icon/clock.svg')}}" alt="">
                                <h6 class="font-poppins font-medium text-[#404F65] text-base">
                                    @if ($dayDifference > 0)
                                    {{ $dayDifference }} {{ __('Day') }}
                                    @if ($dayDifference > 1)
                                    {{ __('s') }}
                                    @endif

                                    @endif
                                    @if ($hourDifference > 0)
                                    {{ $hourDifference }} {{ __('Hour') }}
                                    @if ($hourDifference > 1)
                                    {{ __('s') }}
                                    @endif

                                    @endif
                                    @if ($minuteDifference > 0)
                                    {{ $minuteDifference }} {{ __('Minute') }}
                                    @if ($minuteDifference > 1)
                                    {{ __('s') }}
                                    @endif

                                    @endif
                                    @if ($secondDifference > 0)
                                    {{ $secondDifference }} {{ __('Second') }}
                                    @if ($secondDifference > 1)
                                    {{ __('s') }}
                                    @endif
                                    @endif
                                </h6>
                            </div>
                            <span class="border h-px w-full bg-light-gray md:w-[60px] s:w-[60px] md:ml-5 s:ml-2"></span>
                        </div>
                        <div>
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-1">{{__('Out time')}}</h6>
                            <h5 class="font-poppins font-medium text-[#404F65] text-base">{{ \Carbon\Carbon::parse($orderdetails->leaving_time)->format('d-m-Y, h:i A')}}</h5>
                        </div>
                    </div>
                </div>

                {{-- Payment Details --}}
                <div class="bg-white rounded-2xl xxxxl:p-6 xxxxl:w-[872px] shadow-sm mb-6 s:p-4 s:w-full ">
                    <h5 class="font-poppins font-semibold text-[#404F65] text-2xl tracking-wide mb-7">{{__('Payment Details')}}</h5>
                    <div class="grid md:grid-cols-4 md:divide-x s:grid-cols-1 xxxxl:gap-0 s:gap-5">
                        <div>
                            <div class="price_group">
                                <h6 class="font-poppins font-normal text-[#8896AB] text-base tracking-wide mb-1">{{__('Base Price')}}</h6>
                                <h6 class="font-poppins font-normal text-[#4D5F7A] text-base tracking-wide">{{$setting->currency}} {{$orderdetails->base_price}}</h6>
                            </div>
                            <div class="price_group">
                                <h6 class="font-poppins font-normal text-[#8896AB] text-base tracking-wide mb-1">{{__('Tax')}}</h6>
                                <h6 class="font-poppins font-normal text-[#4D5F7A] text-base tracking-wide">{{$setting->currency}} {{$orderdetails->tax}}</h6>
                            </div>
                            <div class="price_group">
                                <h6 class="font-poppins font-normal text-[#8896AB] text-base tracking-wide mb-1">{{__('Total')}}</h6>
                                <h6 class="font-poppins font-normal text-[#4D5F7A] text-base tracking-wide">{{$setting->currency}} {{number_format($orderdetails->total_amount, 2)}}</h6>
                            </div>
                        </div>
                        <div class="md:pl-5 s:pl-0">
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base tracking-wide mb-1">{{__('Payment Status')}}</h6>
                            @if($orderdetails->payment_status == 0)
                            <h6 class="font-poppins font-normal text-[#F59E0B] text-base tracking-wide">{{__('Remaining')}}</h6>
                            @elseif($orderdetails->payment_status == 1)
                            <h6 class="font-poppins font-normal text-[#16A34A] text-base tracking-wide">{{__('Complete')}}</h6>
                            @elseif($orderdetails->payment_status == 2)
                            <h6 class="font-poppins font-normal text-dark-orange text-base tracking-wide">{{__('Cancel')}}</h6>
                            @endif
                        </div>
                        <div class="md:pl-5 s:pl-0">
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base tracking-wide mb-1">{{__('Payment mode')}}</h6>
                            <h6 class="font-poppins font-normal text-[#4D5F7A] text-base tracking-wide">{{$orderdetails->payment_type}}</h6>
                        </div>
                        <div class="md:pl-5 s:pl-0">
                            <h6 class="font-poppins font-normal text-[#8896AB] text-base tracking-wide mb-1">{{__('Booking date')}}</h6>
                            <h6 class="font-poppins font-normal text-[#4D5F7A] text-base tracking-wide">{{ \Carbon\Carbon::parse($orderdetails->created_at)->format('d-m-Y, h:i A')}}</h6>
                        </div>
                    </div>
                </div>

                {{-- Rate --}}

                @if(Session::has('success'))
                <div class="success">
                    <div class="alert-success text-center">{{ session::get('success')}}</div>
                </div>
                @endif
                @if($review->isNotEmpty())
                <div class="bg-white rounded-2xl xxxxl:p-6 xxxxl:w-[872px] shadow-sm s:w-full s:p-4" style="display:none">
                    <h5 class="font-poppins font-semibold text-[#404F65] text-2xl tracking-wide mb-5">{{__('Rate your experience')}}</h5>
                    <form action="{{url('/edit_review')}}" method="post">
                        @csrf
                        <input type="hidden" name="user_id" value="{{Auth::guard('appuser')->user()->id}}">
                        <input type="hidden" name="space_id" value="{{$orderdetails->Space->id}}">
                        <input type="hidden" name="star" id="star">
                        <div class="flex gap-2 mb-4">
                            @php
                            $rating = $review->first()->star;
                            @endphp
                            @for ($i = 1; $i <= 5; $i++) @if ($i <=$rating) <span class="fa fa-star checked text-[#F59E0B]" onclick="setRating({{ $i }})" id="star-{{ $i }}"></span>
                                @else
                                <span class="fa fa-star text-[#D5DAE1]" onclick="setRating({{ $i }})" id="star-{{ $i }}"></span>
                                @endif
                                @endfor
                        </div>
                        <textarea name="description" rows="3" class="w-full border border-[#EEF0F3] rounded-[8px] font-poppins font-normal text-gray text-sm mb-5" placeholder="Write review">{{$review->first()->description}}</textarea>

                        <button type="submit" class="border border-primary px-10 py-4 font-poppins font-medium text-primary text-base rounded">{{__('Edit')}}</button>
                    </form>
                </div>
                @else
                <div class="bg-white rounded-2xl xxxxl:p-6 xxxxl:w-[872px] shadow-sm s:w-full s:p-4" style="display:none">
                    <h5 class="font-poppins font-semibold text-[#404F65] text-2xl tracking-wide mb-5">{{__('Rate your experience')}}</h5>
                    <form action="{{url('/review')}}" method="post">
                        @csrf
                        <input type="hidden" name="user_id" value="{{Auth::guard('appuser')->user()->id}}">
                        <input type="hidden" name="space_id" value="{{$orderdetails->Space->id}}">
                        <input type="hidden" name="star" id="star" value="0">
                        <div class="flex gap-2 mb-4">
                            <span class="fa fa-star checked text-[#D5DAE1]" onclick="setRating(1)" id="star-1"></span>
                            <span class="fa fa-star checked text-[#D5DAE1]" onclick="setRating(2)" id="star-2"></span>
                            <span class="fa fa-star checked text-[#D5DAE1]" onclick="setRating(3)" id="star-3"></span>
                            <span class="fa fa-star checked text-[#D5DAE1]" onclick="setRating(4)" id="star-4"></span>
                            <span class="fa fa-star checked text-[#D5DAE1]" onclick="setRating(5)" id="star-5"></span>
                        </div>
                        @error('star')
                        <div class="text-red-500">{{ $message }}</div>
                        @enderror
                        
                        <textarea name="description" rows="3" class="w-full border border-[#EEF0F3] rounded-[8px] font-poppins font-normal text-gray text-sm" placeholder="Write review"></textarea>
                        @error('description')
                        <div class="text-red-500">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="border border-primary px-10 py-4 font-poppins font-medium text-primary text-base rounded mt-5">{{__('Submit')}}</button>
                    </form>
                </div>
                @endif
            </div>
            <div class="bg-white xxxxl:p-6 shadow-sm rounded-2xl xxxxl:w-[424px] lg:w-[500px] !h-fit s:w-full s:p-4">
                <h5 class="font-poppins font-semibold text-[#404F65] text-2xl tracking-wide mb-2">{{__('Parking Details')}}</h5>
                <div>
                    <p class="font-poppins font-normal text-sm text-[#556987] mb-2 text-let">{{__('Scan below QR code at entrance of the parking')}}</p>
                    <div class="qr_code_image">{!! $result !!}</div>
                    <!-- <img src="data:image/png;base64,{{-- base64_encode($result) --}}" alt="QR Code" class="mx-auto object-cover w-48 h-48 mb-14"> -->

                    <div class="flex justify-between mb-2">
                        <div class="w-[200px]">
                            <h5 class="font-poppins font-medium text-[#404F65] text-base tracking-wide mb-2">{{$orderdetails->Space->title}}</h5>
                            <p class="font-poppins font-normal text-[#556987] text-sm">{{$orderdetails->Space->address}}</p>
                        </div>
                        <div>
                            <div class="flex gap-1 mb-3">
                                <img src="{{asset('website/icon/star.svg')}}" alt="">
                                <h6 class="font-poppins font-normal text-[#8896AB] text-sm ">{{__('4.0')}}</h6>
                            </div>
                            <div class="bg-light-perot w-9 h-9 rounded ml-1">
                                <img src="{{asset('website/icon/directions.svg')}}" alt="" class="mx-auto p-2">
                            </div>
                        </div>
                    </div>
                    <button class="w-full border border-[#FBD6D0] rounded-[6px] py-3 font-poppins font-normal text-dark-orange text-lg tracking-wide" data-modal-target="DeleteSlot" data-modal-toggle="DeleteSlot">{{__('Cancel Booking')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Delete Modal --}}
<div id="DeleteSlot" data-modal-backdrop="static" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-modal md:h-full">
    <div class="relative sm:w-[450px] s:w-full h-full max-w-2xl md:h-auto">
        <!-- Modal content -->
        <div class="relative bg-white rounded-lg shadow dark:bg-gray-700 p-5">
            <!-- Modal body -->
            <p class="font-poppins font-medium text-[#404F65] text-2xl text-center mb-10">{{__('Are you sure want to cancel booking?')}}</p>
            <div class="flex gap-3 mt-4 justify-end mr-2 l:flex-row s:flex-col">

                <button class="border border-gray rounded font-poppins font-normal text-base text-[#8896AB] px-6 py-2 tracking-wide" type="button" data-modal-hide="DeleteSlot">{{__('No')}}</button>
                <form action="{{url('/booking_cancel/'.$orderdetails->id)}}" method="post">
                    @csrf
                    @method('post')
                    <button class="bg-dark-orange rounded font-poppins font-normal text-base text-white px-6 py-2 tracking-wide" type="submit">{{__('Yes')}}</button>
                </form>
            </div>
        </div>
    </div>
</div>
<style>
.qr_code_image {
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
}
.qr_code_image svg {
    width: 220px;
    height: 220px;
}
.price_group {
    display: flex;
    gap: 10px;
}
</style>
@endsection