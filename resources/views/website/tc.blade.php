@extends('website.layout.app', ['activePage' => 'tc'])
@section('content')
<div class="container">
    <div class="content_section" style="padding: 60px 0;">
        <h5 class="font-poppins font-semibold text-[#404F65] text-2xl mb-10">{{__('Terms and Condition')}}</h5>
        <p class="font-poppins font-normal text-[#404F65] text-base leading-7 tracking-wide mb-5">{!! $settings->terms_condition !!}</p>        
    </div>
</div>
@endsection