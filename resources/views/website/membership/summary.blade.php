@extends('website.layout.app', ['activePage' => 'membership-summary'])

@section('content')
<div class="subscription_summary">
    <div class="inner_subsc container">
        <h2 class="text-3xl font-bold mb-8 text-center text-gray-800">Membership Plan Summary</h2>

        <div class="summary_wrapper">
            {{-- ✅ LEFT SIDE: TABLE WITH PLAN DETAILS --}}
            <div class="summary_item_left">
                <div class="overflow-x-auto bg-white shadow rounded-lg">
                    <table class="paln_details text-left text-sm text-gray-700">
                        <thead class="bg-gray-50 border-b text-gray-900 font-semibold">
                            <tr>
                                <th class="px-6 py-4">Detail</th>
                                <th class="px-6 py-4">Value</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="px-6 py-4">Plan Type</td>
                                <td class="px-6 py-4">{{ $plan['type'] }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-6 py-4">Duration</td>
                                <td class="px-6 py-4">{{ $plan['duration'] }} Days</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-6 py-4">Vehicle Type</td>
                                <td class="px-6 py-4">{{ $plan['vehicle_type'] }}</td>
                            </tr>
                            <tr class="border-b">
                                <td class="px-6 py-4">Parking Space</td>
                                <td class="px-6 py-4">{{ $plan['parking_space'] }}</td>
                            </tr>
                            @if(!empty($plan['features']))
                                <tr class="border-b align-top">
                                    <td class="px-6 py-4">Features</td>
                                    <td class="px-6 py-4">
                                        <ul class="list-disc list-inside space-y-1">
                                            @foreach(explode("\n", $plan['features']) as $feature)
                                                <li>{{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ✅ RIGHT SIDE: TOTAL PRICE & GATEWAY OPTIONS --}}
            <div class="summary_item_right">
                <div class="bg-white shadow rounded-lg p-6 sticky top-20">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">Order Summary</h3>
                    <div class="text-md text-gray-700 mb-6">
                        <div class="flex justify-between mb-2">
                            <span>Subtotal</span>
                            <span>₹{{ number_format($plan['price'], 2) }}</span>
                        </div>
                        <div class="flex justify-between font-semibold text-lg border-t pt-3">
                            <span>Total</span>
                            <span>₹{{ number_format($plan['price'], 2) }}</span>
                        </div>
                    </div>

                    {{-- ✅ Payment Gateway Selection --}}
                    <form method="POST" action="{{ route('purchase-membership') }}">
                        @csrf
                        <input type="hidden" name="plan_id" value="{{ $plan['id'] }}">
                        <input type="hidden" name="user_id" value="{{Auth::guard('appuser')->user()->id}}">
                        <input type="hidden" name="paid_amount" value="{{ $plan['price'] }}">
                        <input type="hidden" name="duration" value="{{ $plan['duration'] }}">
                        <div class="mb-4">
                            <label for="payment_gateway" class="block text-sm font-medium text-gray-700 mb-2">Select Payment Method</label>
                            <select name="payment_gateway" id="payment_gateway" required
                                class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-primary">
                                <option value="" disabled selected>-- Choose Method --</option>
                                <option value="cod">Cash on Delivery</option>
                                <option value="razorpay">Razorpay</option>
                                <option value="stripe">Stripe</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>

                        <button type="submit"
                            class="subscribe-plan w-full bg-primary text-white py-3 text-lg rounded hover:bg-blue-700 transition-all">
                            Proceed to Payment
                        </button>
                    </form>

                    <div class="mt-4 text-center">
                        <a href="{{ url()->previous() }}" class="text-sm text-gray-500 hover:text-primary transition">← Go Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
