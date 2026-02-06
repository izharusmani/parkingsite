@extends('website.layout.app', ['activePage' => 'membership'])
@section('content')
<div class="container">
    <div class="content_section row" style="padding: 60px 0;">
        <h5 class="font-poppins font-semibold text-[#404F65] text-2xl mb-10">{{ __('My Membership Plans') }}</h5>

        <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
            <ul class="flex l:flex-row s:flex-col flex-wrap -mb-px font-poppins font-medium text-lg text-[#556987]" id="myTab" data-tabs-toggle="#myTabContent" role="tablist">
                <li class="mr-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="current-membership-tab" data-tabs-target="#current-membership" type="button" role="tab" aria-controls="current-membership" aria-selected="false">
                        {{ __('Current Memberships') }}
                    </button>
                </li>
                <li class="mr-2" role="presentation">
                    <button class="inline-block p-4 border-b-2 rounded-t-lg" id="expired-membership-tab" data-tabs-target="#expired-membership" type="button" role="tab" aria-controls="expired-membership" aria-selected="false">
                        {{ __('Expired Memberships') }}
                    </button>
                </li>
            </ul>
        </div>

        <div id="myTabContent">
            {{-- Current Memberships --}}
            <div class="hidden" id="current-membership" role="tabpanel" aria-labelledby="current-membership-tab">
                @forelse($currentMemberships as $membership)
                <div class="bg-white rounded-lg shadow w-full xxxxl:p-8 s:p-5 mb-5">
                    <div class="flex justify-between md:flex-row s:flex-col">
                        <div class="s:mb-5 md:mb-0">
                            <div class="flex gap-4 mb-3">
                                <h6 class="text-gray font-poppins font-medium text-base bg-[#F7F8F9] px-3 h-8 p-1 tracking-wide rounded"># {{ $membership->id }}</h6>
                                <h6 class="text-green-600 font-poppins font-medium text-base bg-green-100 px-3 h-8 p-1 tracking-wide rounded">{{ __('Active') }}</h6>
                            </div>
                            <h5 class="font-poppins font-medium text-[#404F65] text-xl tracking-wide mb-3">
                                <strong>Plan: </strong>{{ $membership->membershipPlan->planType->name ?? __('Plan') }}
                            </h5>
                            <div class="plan_information_meta">
                                <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-2"><strong>{{ __('Space/Site') }}</strong> <span> {{ $membership->membershipPlan->space->title ?? __('Parking Space') }}</span></h6>
                                <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-2"><strong>{{ __('Vehicle Type') }}</strong> <span> {{ $membership->membershipPlan->vehicleType->title ?? __('Vehicle Type') }}</span></h6>
                                <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-2"><strong>{{ __('Payment Mode') }}</strong> <span> {{ $membership->payment_method ?? __('COD') }}</span></h6>
                                @php
                                    switch ($membership->payment_status) {
                                        case 1:
                                            $paymentStatus = __('Complete');
                                            $statusClass = 'text-green';
                                            break;
                                        case 2:
                                            $paymentStatus = __('Cancelled');
                                            $statusClass = 'text-red';
                                            break;
                                        default:
                                            $paymentStatus = __('Remaining');
                                            $statusClass = 'text-yellow';
                                            break;
                                    }
                                @endphp
                                <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-2">
                                    <strong>{{ __('Payment Status') }}</strong>
                                    <span class="{{ $statusClass }}">{{ $paymentStatus }}</span>
                                </h6>
                            </div>
                            <div class="flex md:gap-12 s:gap-5 md:flex-row s:flex-col">
                                @if($membership->payment_status == 1)
                                    <div>
                                        <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-2">{{ __('Start Date') }}</h6>
                                        <h4 class="font-poppins font-medium text-[#404F65] text-base">{{ \Carbon\Carbon::parse($membership->start_date)->format('Y-m-d') }}</h4>
                                    </div>
                                    <div>
                                        <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-2">{{ __('End Date') }}</h6>
                                        <h4 class="font-poppins font-medium text-[#404F65] text-base">{{ \Carbon\Carbon::parse($membership->end_date)->format('Y-m-d') }}</h4>
                                    </div>
                                @else
                                    <div class="col-span-2">
                                        <p class="font-poppins font-medium text-yellow-600 text-base bg-yellow-100 p-3 rounded">
                                            {{ __('After successful payment, your plan will start.') }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <h6 class="font-poppins font-medium text-[#4D5F7A] text-2xl mb-2">{{ $settings->currency }} {{ number_format($membership->paid_amount, 2) }}</h6>
                        </div>
                    </div>
                </div>
                @empty
                <p class="font-poppins font-medium text-lg text-[#556987] text-center mt-10">{{ __('No active memberships') }}</p>
                @endforelse
            </div>

            {{-- Expired Memberships --}}
            <div class="hidden" id="expired-membership" role="tabpanel" aria-labelledby="expired-membership-tab">
                @forelse($expiredMemberships as $membership)
                <div class="bg-white rounded-lg shadow w-full xxxxl:p-8 s:p-5 mb-5">
                    <div class="flex justify-between md:flex-row s:flex-col">
                        <div class="s:mb-5 md:mb-0">
                            <div class="flex gap-4 mb-3">
                                <h6 class="text-gray font-poppins font-medium text-base bg-[#F7F8F9] px-3 h-8 p-1 tracking-wide rounded"># {{ $membership->id }}</h6>
                                <h6 class="text-red-600 font-poppins font-medium text-base bg-red-100 px-3 h-8 p-1 tracking-wide rounded">{{ __('Expired') }}</h6>
                            </div>
                            <h5 class="font-poppins font-medium text-[#404F65] text-xl tracking-wide mb-3">
                                {{ $membership->plan->title ?? __('Plan') }}
                            </h5>
                            <div class="flex md:gap-12 s:gap-5 md:flex-row s:flex-col">
                                <div>
                                    <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-2">{{ __('Start Date') }}</h6>
                                    <h4 class="font-poppins font-medium text-[#404F65] text-base">{{ \Carbon\Carbon::parse($membership->start_date)->format('Y-m-d') }}</h4>
                                </div>
                                <div>
                                    <h6 class="font-poppins font-normal text-[#8896AB] text-base mb-2">{{ __('End Date') }}</h6>
                                    <h4 class="font-poppins font-medium text-[#404F65] text-base">{{ \Carbon\Carbon::parse($membership->end_date)->format('Y-m-d') }}</h4>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h6 class="font-poppins font-medium text-[#4D5F7A] text-2xl mb-2">{{ $settings->currency }} {{ number_format($membership->paid_amount, 2) }}</h6>
                        </div>
                    </div>
                </div>
                @empty
                <p class="font-poppins font-medium text-lg text-[#556987] text-center mt-10">{{ __('No expired memberships') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
