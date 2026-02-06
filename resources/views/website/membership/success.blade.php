@extends('website.layout.app', ['activePage' => 'membership-summary'])

@section('content')
<div class="text-center py-20 success-message-subsctiption">
    <h2 class="text-3xl font-bold text-green-600 mb-4">🎉 Subscription Successful!</h2>
    <p class="text-lg text-gray-700">Your membership has been activated using Cash on Delivery.</p>
    <a href="/" class="mt-6 inline-block bg-primary text-white px-6 py-3 rounded hover:bg-blue-700 transition">
        Go to Home
    </a>
</div>
@endsection
