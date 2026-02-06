@extends('layouts.app', ['title' => __('Privacy And Policy')],['activePage' => 'setting'])
@section('content')
@include('layouts.headers.header',
array(
'class'=>'success',
'title'=>"Settings",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([

'text'=>'Setting'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">
            <div class="card bg-secondary shadow">
                <div class="card-header bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col-12">
                            <h3 class="mb-0">{{ __('Configuration Detail') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    @if (session('status'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('status') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    @endif
                </div>
                <div class="p-4">
                    <div class="nav-wrapper">
                        <ul class="nav nav-pills nav-fill flex-column flex-md-row" id="tabs-icons-text" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link mb-sm-3 mb-md-0 active" id="tabs-icons-text-1-tab" data-toggle="tab"
                                    href="#tabs-icons-text-1" role="tab" aria-controls="tabs-icons-text-1"
                                    aria-selected="true">
                                    <i class="ni ni-email-83 mr-2"></i>{{__('General Settings')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-2-tab" data-toggle="tab"
                                    href="#tabs-icons-text-2" role="tab" aria-controls="tabs-icons-text-2"
                                    aria-selected="false">
                                    <i class="ni ni-email-83 mr-2"></i>{{__('Email')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-3-tab" data-toggle="tab"
                                    href="#tabs-icons-text-3" role="tab" aria-controls="tabs-icons-text-3"
                                    aria-selected="false">
                                    <i class="ni ni-credit-card mr-2"></i>{{__('Payment gateways')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-4-tab" data-toggle="tab"
                                    href="#tabs-icons-text-4" role="tab" aria-controls="tabs-icons-text-4"
                                    aria-selected="false">
                                    <i class="ni ni-bell-55 mr-2"></i>{{__('Notification')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-5-tab" data-toggle="tab"
                                    href="#tabs-icons-text-5" role="tab" aria-controls="tabs-icons-text-5"
                                    aria-selected="false">
                                    <i class="ni ni-send mr-2"></i>{{__('TWILIO')}}
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-6-tab" data-toggle="tab"
                                    href="#tabs-icons-text-6" role="tab" aria-controls="tabs-icons-text-6"
                                    aria-selected="false">
                                    <i class="fa fa-parking mr-2"></i>{{__('Matrix')}}
                                </a>
                            </li>
                            <!-- New Syncing Tab -->
                            <li class="nav-item">
                                <a class="nav-link mb-sm-3 mb-md-0" id="tabs-icons-text-7-tab" data-toggle="tab"
                                    href="#tabs-icons-text-7" role="tab" aria-controls="tabs-icons-text-7"
                                    aria-selected="false">
                                    <i class="ni ni-refresh-02 mr-2"></i>{{__('Syncing')}}
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card shadow">
                        <div class="card-body">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade show active" id="tabs-icons-text-1" role="tabpanel"
                                    aria-labelledby="tabs-icons-text-1-tab">
                                    <form method="post" action="{{ route('setting.generalsetting') }}"
                                        autocomplete="off" enctype="multipart/form-data" id="myform" class="myform">
                                        @csrf
                                        @method('put')
                                        <div class="pl-lg-4">
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <label for="Image" class="col-form-label"> {{__('Logo')}}</label>
                                                    <div class="avatar-upload avatar-box avatar-box-left">
                                                        <div class="avatar-edit">
                                                            <input type='file' id="image" name="logo"
                                                                accept=".png, .jpg, .jpeg" />
                                                            <label for="image"></label>
                                                        </div>
                                                        <div class="avatar-preview">
                                                            <div id="imagePreview"
                                                                style="background-image: url({{ url('upload/'.$data->logo) }});">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @error('logo')
                                                    <div class="custom_error">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Image" class="col-form-label"> {{__('White
                                                        Logo')}}</label>
                                                    <div class="avatar-upload avatar-box avatar-box-left">
                                                        <div class="avatar-edit">
                                                            <input type='file' id="image1" name="white_logo"
                                                                accept=".png, .jpg, .jpeg" />
                                                            <label for="image1"></label>
                                                        </div>
                                                        <div class="avatar-preview">
                                                            <div id="imagePreview1"
                                                                style="background-image: url({{ url('upload/'.$data->white_logo) }});">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @error('white_logo')
                                                    <div class="custom_error">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Image" class="col-form-label"> {{__('Favicon')}}</label>
                                                    <div class="avatar-upload avatar-box avatar-box-left">
                                                        <div class="avatar-edit">
                                                            <input type='file' id="image2" name="favicon"
                                                                accept=".png, .jpg, .jpeg" />
                                                            <label for="image2"></label>
                                                        </div>
                                                        <div class="avatar-preview">
                                                            <div id="imagePreview2"
                                                                style="background-image: url({{ url('upload/'.$data->favicon) }});">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @error('favicon')
                                                    <div class="custom_error">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-3">
                                                    <label for="Image" class="col-form-label"> {{__('Background
                                                        Image')}}</label>
                                                    <div class="avatar-upload avatar-box avatar-box-left">
                                                        <div class="avatar-edit">
                                                            <input type='file' id="image3" name="bg_img"
                                                                accept=".png, .jpg, .jpeg" />
                                                            <label for="image3"></label>
                                                        </div>
                                                        <div class="avatar-preview">
                                                            <div id="imagePreview3"
                                                                style="background-image: url({{ url('upload/'.$data->bg_img) }});">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @error('bg_img')
                                                    <div class="custom_error">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                                </div>
                                                <div class="col-md-6 mt-2">
                                                    <div
                                                        class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="name">{{ __('Name')
                                                            }}</label>
                                                        <input type="text" name="name" id="input-name"
                                                            class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                            value="{{ old('name',$data['name']) }}" autofocus required>

                                                        @if ($errors->has('name'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('name') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mt-2">
                                                    <div
                                                        class="form-group{{ $errors->has('color') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="color">{{ __('Color')
                                                            }}</label>
                                                        <input type="color" name="color" id="input-name"
                                                            class="form-control form-control-alternative{{ $errors->has('color') ? ' is-invalid' : '' }}"
                                                            value="{{ old('color',$data['color']) }}" autofocus
                                                            required>

                                                        @if ($errors->has('color'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('name') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div
                                                        class="form-group{{ $errors->has('currency') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="name">{{ __('Currency')
                                                            }}</label>
                                                        <select name="currency_code"
                                                            class="form-control form-control-alternative select2">
                                                            @foreach ($currencies as $currency)
                                                            <option value="{{$currency->id}}" {{ $currency->id ==
                                                                $data->currency_id ? 'selected' :
                                                                ''}}>{{$currency->country}}&nbsp;&nbsp;({{$currency->currency}})&nbsp;&nbsp;({{$currency->code}})
                                                            </option>
                                                            @endforeach
                                                        </select>

                                                        @if ($errors->has('currency'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('currency') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                
                                                <div class="col-md-12">
                                                    <div class="form-group{{ $errors->has('tax_multiplier') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="name">{{ __('Tax Multiplier')
                                                            }}</label>
                                                        <input type="text" name="tax_multiplier" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('tax_multiplier') ? ' is-invalid' : '' }}"
                                                            value="{{ old('tax_multiplier',$data['tax_multiplier']) }}" autofocus
                                                            required>
                                                        @if ($errors->has('tax_multiplier'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('tax_multiplier') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-md-12">
                                                    <div
                                                        class="form-group{{ $errors->has('timezone') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="name">{{ __('Timezone')
                                                            }}</label>
                                                        <select name="timezone"
                                                            class="form-control form-control-alternative select2">
                                                            @foreach ($timezones as $timezone)
                                                            <option value="{{$timezone->TimeZone}}" {{ $timezone->
                                                                TimeZone == $data->timezone ? 'selected' :
                                                                ''}}>{{$timezone->TimeZone}}&nbsp;&nbsp;({{$timezone->UTC_offset}})&nbsp;&nbsp;({{$timezone->UTC_DST_offset}})
                                                            </option>
                                                            @endforeach
                                                        </select>

                                                        @if ($errors->has('timezone'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('timezone') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-6 d-flex justify-content-between">
                                                    <div
                                                        class="form-group{{ $errors->has('trial_days') ? ' has-danger' : '' }} col-10">
                                                        <label class="form-control-label" for="name">{{ __('Trial Days')
                                                            }}</label>
                                                        <input type="number" name="trial_days" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('trial_days') ? ' is-invalid' : '' }}"
                                                            value="{{ old('trial_days',$data['trial_days']) }}" autofocus min="0"
                                                            required>
                                                        @if ($errors->has('trial_days'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('trial_days') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-6 d-flex justify-content-between">
                                                    <div
                                                        class="form-group{{ $errors->has('map_key') ? ' has-danger' : '' }} col-10">
                                                        <label class="form-control-label" for="name">{{ __('Map key')
                                                            }}</label>
                                                        <input type="text" name="map_key" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('map_key') ? ' is-invalid' : '' }}"
                                                            value="{{ old('map_key',$data['map_key']) }}" autofocus
                                                            required>
                                                        @if ($errors->has('map_key'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('map_key') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>

                                                    <div class="text-center">
                                                        <a type="submit"
                                                            href="https://developers.google.com/maps/documentation"
                                                            target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                            __('Help') }}</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{ __('Save')
                                                }}</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane fade" id="tabs-icons-text-2" role="tabpanel"
                                    aria-labelledby="tabs-icons-text-1-tab">
                                    <form method="post" action="{{ route('setting.email') }}" autocomplete="off" id="myform" class="myform"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <div class="pl-lg-4">
                                            <div class="row">

                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('mail_username') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MAIL USERNAME">{{
                                                            __('MAIL
                                                            USERNAME') }}</label>
                                                        <input type="text" name="mail_username" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('mail_username') ? ' is-invalid' : '' }}"
                                                            value="{{ old('mail_username',$data['mail_username']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('mail_username'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('mail_username') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('mail_password') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MAIL PASSWORD">{{
                                                            __('MAIL
                                                            PASSWORD') }}</label>
                                                        <input type="text" name="mail_password" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('mail_password') ? ' is-invalid' : '' }}"
                                                            value="{{ old('mail_password',$data['mail_password']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('mail_password'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('mail_password') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('mail_driver') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MAIL DRIVER">{{ __('MAIL
                                                            DRIVER') }}</label>
                                                        <input type="text" name="mail_driver" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('mail_driver') ? ' is-invalid' : '' }}"
                                                            value="{{ old('mail_driver',$data['mail_driver']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('mail_driver'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('mail_driver') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('mail_host') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MAIL HOST">{{ __('MAIL
                                                            HOST')
                                                            }}</label>
                                                        <input type="text" name="mail_host" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('mail_host') ? ' is-invalid' : '' }}"
                                                            value="{{ old('mail_host',$data['mail_host']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('mail_host'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('mail_host') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('mail_port') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MAIL PORT">{{ __('MAIL
                                                            PORT')
                                                            }}</label>
                                                        <input type="text" name="mail_port" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                            value="{{ old('mail_port',$data['mail_port']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('mail_port'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('mail_port') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('mail_encryption') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MAIL ENCRYPTION">{{
                                                            __('MAIL
                                                            ENCRYPTION') }}</label>
                                                        <input type="text" name="mail_encryption" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('mail_encryption') ? ' is-invalid' : '' }}"
                                                            value="{{ old('mail_encryption',$data['mail_encryption']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('mail_encryption'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('mail_encryption') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('mail_from_address') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MAIL FROM ADDRESS">{{ __('MAIL
                                                            FROM ADDRESS')
                                                            }}</label>
                                                        <input type="text" name="mail_from_address" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}"
                                                            value="{{ old('mail_from_address',$data['mail_from_address']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('mail_from_address'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('mail_from_address') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('mail_from_name') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MAIL FROM NAME">{{
                                                            __('MAIL
                                                            FROM NAME') }}</label>
                                                        <input type="text" name="mail_from_name" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('mail_from_name') ? ' is-invalid' : '' }}"
                                                            value="{{ old('mail_from_name',$data['mail_from_name']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('mail_from_name'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('mail_from_name') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="row" style="margin-top:35px">
                                                        <div class="col-6"> <label class="form-control-label">{{ __('Email OTP
                                                                Verification') }}?</label>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="custom-toggle">
                                                                <input type="checkbox" name="email_verification"
                                                                    id="email_verification" {{ $data->email_verification == 1 ? 'checked' : '' }}>
                                                                <span class="custom-toggle-slider rounded-circle"
                                                                    data-label-off="No" data-label-on="Yes"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between pb-5">
                                                <div class="text-center d-flex">
                                                    <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{__('Save') }}</button>
                                                    <button type="button" data-toggle="modal" data-target="#exampleModalCenter" class=" btn btn-primary mt-4 rtl_btn ">{{__('Test Mail')}}</button>
                                                </div>
                                                <div class="text-center">
                                                    <a type="submit"
                                                        href="https://sendgrid.com/blog/what-is-an-smtp-server/"
                                                        target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Help')
                                                        }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane fade" id="tabs-icons-text-3" role="tabpanel"
                                    aria-labelledby="tabs-icons-text-2-tab">
                                    <form method="post" action="{{ route('setting.payments') }}" autocomplete="off" id="myform" class="myform"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('put')
                                        </h6>
                                        <div class="pl-lg-4">
                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox mb-3">
                                                            <input class="hide_value custom-control-input" value="1"
                                                                name="stripe_status" {{ $data['stripe_status']==1
                                                                ? 'checked' : '' }} id="customCheck1" type="checkbox">
                                                            <label class="custom-control-label" for="customCheck1">{{
                                                                __('Stripe') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('STRIPE_SECRET') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="STRIPE SECRET">{{
                                                            __('Stripe
                                                            secret') }}</label>
                                                        <input type="text" name="stripe_secret" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('stripe_secret') ? ' is-invalid' : '' }}"
                                                            value="{{ old('stripe_secret',$data['stripe_secret']) }}">

                                                        @if ($errors->has('stripe_secret'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('stripe_secret') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('stripe_public') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="STRIPE KEY">{{ __('Stripe
                                                            Public key') }}</label>
                                                        <input type="text" name="stripe_public" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('stripe_public') ? ' is-invalid' : '' }}"
                                                            value="{{ old('stripe_public',$data['stripe_public']) }}">

                                                        @if ($errors->has('stripe_public'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('stripe_public') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <div class="text-center">
                                                            <a type="submit"
                                                                href="https://stripe.com/docs/keys#obtain-api-keys"
                                                                target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                                __('Help') }}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox mb-3">
                                                            <input class="hide_value custom-control-input" value="1"
                                                                name="razorpay_status" {{ $data['razorpay_status']==1
                                                                ? 'checked' : '' }} id="razorpay" type="checkbox">
                                                            <label class="custom-control-label" for="razorpay">{{
                                                                __('Razorpay') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('razorpay_key') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="Razorpay key">{{
                                                            __('Razorpay
                                                            key') }}</label>
                                                        <input type="text" name="razorpay_key" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('razorpay_key') ? ' is-invalid' : '' }}"
                                                            value="{{ old('razorpay_key',$data['razorpay_key']) }}">

                                                        @if ($errors->has('razorpay_key'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('razorpay_key') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('razorpay_key') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="Razorpay key">{{
                                                            __('Razorpay
                                                            Secret key') }}</label>
                                                        <input type="text" name="razorpay_secret_key" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('razorpay_secret_key') ? ' is-invalid' : '' }}"
                                                            value="{{ old('razorpay_secret_key',$data['razorpay_secret_key']) }}">

                                                        @if ($errors->has('razorpay_key'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('razorpay_secret_key') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <div class="text-center">
                                                            <a type="submit"
                                                                href="https://razorpay.com/docs/payments/dashboard/settings/api-keys/"
                                                                target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                                __('Help') }}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox mb-3">
                                                            <input class="hide_value custom-control-input" value="1"
                                                                name="paypal_status" {{ $data['paypal_status']==1
                                                                ? 'checked' : '' }} id="paypal" type="checkbox">
                                                            <label class="custom-control-label" for="paypal">{{
                                                                __('Paypal')
                                                                }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('paypal_sandbox') ? ' has-danger' : '' }}">
                                                        <label class="hide_value form-control-label"
                                                            for="Paypal Client Id">{{ __('Paypal Sandbox key')
                                                            }}</label>
                                                        <input type="text" name="paypal_sandbox" id="input-name"
                                                            class="form-control form-control-alternative{{ $errors->has('paypal_sandbox') ? ' is-invalid' : '' }}"
                                                            value="{{ old('paypal_sandbox',$data['paypal_sandbox']) }}">

                                                        @if ($errors->has('paypal_sandbox'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('paypal_sandbox') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('paypal_production') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="Paypal secret key">{{
                                                            __('Paypal Production key') }}</label>
                                                        <input type="text" name="paypal_production" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('paypal_production') ? ' is-invalid' : '' }}"
                                                            value="{{ old('paypal_production',$data['paypal_production']) }}">

                                                        @if ($errors->has('paypal_production'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('paypal_production') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="offset-2 col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('paypal_client_id') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="Paypal Client Id">{{
                                                            __('Paypal Client Id') }}</label>
                                                        <input type="text" name="paypal_client_id" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('paypal_client_id') ? ' is-invalid' : '' }}"
                                                            value="{{ old('paypal_client_id',$data['paypal_client_id']) }}">

                                                        @if ($errors->has('paypal_client_id'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('paypal_client_id') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('paypal_secret_key') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="Paypal secret key">{{
                                                            __('Paypal Secret key') }}</label>
                                                        <input type="text" name="paypal_secret_key" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('paypal_secret_key') ? ' is-invalid' : '' }}"
                                                            value="{{ old('paypal_secret_key',$data['paypal_secret_key']) }}">

                                                        @if ($errors->has('paypal_secret_key'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('paypal_secret_key') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <div class="text-center">
                                                            <a type="submit"
                                                                href="https://www.appinvoice.com/en/s/documentation/how-to-get-paypal-client-id-and-secret-key-22"
                                                                target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                                __('Help') }}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <div class="custom-control custom-checkbox mb-3">
                                                            <input class="hide_value custom-control-input" value="1"
                                                                id="flutterwavekey" {{ $data['flutterwave_status']==1
                                                                ? 'checked' : '' }} name="flutterwave_status"
                                                                type="checkbox">
                                                            <label class="custom-control-label" for="flutterwavekey">{{
                                                                __('Flutterwave') }}</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('flutterwave_key') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="Flutterwave">{{
                                                            __('Flutterwave') }}</label>
                                                        <input type="text" name="flutterwave_key" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('flutterwave_key') ? ' is-invalid' : '' }}"
                                                            value="{{ old('flutterwave_key',$data['flutterwave_key']) }}">

                                                        @if ($errors->has('flutterwave_key'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('flutterwave_key') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-4">
                                                    <div
                                                        class="form-group{{ $errors->has('isLiveMode') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="Flutterwave">{{ __('Is
                                                            live
                                                            mode?') }}</label>
                                                        <select name="isLiveMode" class="form-control">
                                                            <option value="1" {{ $data['isLiveMode']==1 ? 'selected'
                                                                : '' }}>{{ __('Yes') }}</option>
                                                            <option value="0" {{ $data['isLiveMode']==0 ? 'selected'
                                                                : '' }}>{{ __('No') }}</option>
                                                        </select>

                                                        @if ($errors->has('isLiveMode'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('isLiveMode') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-2">
                                                    <div class="form-group">
                                                        <div class="text-center">
                                                            <a type="submit"
                                                                href="https://developer.flutterwave.com/docs/quickstart/"
                                                                target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                                __('Help') }}</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="text-center">
                                                <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{ __('Save')
                                                    }}</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="tab-pane fade" id="tabs-icons-text-4" role="tabpanel"
                                    aria-labelledby="tabs-icons-text-3-tab">
                                    <form method="post" action="{{ route('setting.notification') }}" autocomplete="off" id="myform" class="myform"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('put')
                                        <div class="pl-lg-4">
                                            <div class="row">

                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('APP_ID') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="APP ID">{{ __('APP ID')
                                                            }}</label>
                                                        <input type="text" name="APP_ID" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('APP_ID') ? ' is-invalid' : '' }}"
                                                            value="{{ old('APP_ID',$data['app_id']) }}" autofocus
                                                            required>

                                                        @if ($errors->has('APP_ID'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('APP_ID') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">

                                                    <div
                                                        class="form-group{{ $errors->has('REST_API_KEY') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="REST API KEY">{{ __('REST
                                                            API
                                                            KEY') }}</label>
                                                        <input type="text" name="REST_API_KEY" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('REST_API_KEY') ? ' is-invalid' : '' }}"
                                                            value="{{ old('REST_API_KEY',$data['rest_api_key']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('REST_API_KEY'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('REST_API_KEY') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">

                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('USER_AUTH_KEY') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="USER AUTH KEY">{{
                                                            __('USER
                                                            AUTH KEY') }}</label>
                                                        <input type="text" name="USER_AUTH_KEY" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('USER_AUTH_KEY') ? ' is-invalid' : '' }}"
                                                            value="{{ old('USER_AUTH_KEY',$data['user_auth_key']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('USER_AUTH_KEY'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('APP_ID') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('PROJECT_NUMBER') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="PROJECT NUMBER">{{
                                                            __('PROJECT NUMBER') }}</label>
                                                        <input type="text" name="PROJECT_NUMBER" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('PROJECT_NUMBER') ? ' is-invalid' : '' }}"
                                                            value="{{ old('PROJECT_NUMBER',$data['project_number']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('PROJECT_NUMBER'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('PROJECT_NUMBER') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"> <label class="form-control-label">{{ __('Push
                                                        Notification') }}?</label>
                                                </div>
                                                <div class="col-10">
                                                    <label class="custom-toggle">
                                                        <input type="checkbox" value="1" name="push" id="push" checked>
                                                        <span class="custom-toggle-slider rounded-circle"
                                                            data-label-off="No" data-label-on="Yes"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between pb-5">
                                                <div class="text-center">
                                                    <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Save')
                                                        }}</button>
                                                </div>
                                                <div class="text-center">
                                                    <a type="submit"
                                                        href="https://documentation.onesignal.com/docs/accounts-and-keys"
                                                        target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Help')
                                                        }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <form method="post" action="{{ route('setting.ownerNotification') }}" id="myform" class="myform"
                                        autocomplete="off" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <div class="pl-lg-4">
                                            <div class="row">

                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('OWNER_APP_ID') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="OWNER APP ID">{{
                                                            __('OWNER
                                                            APP ID') }}</label>
                                                        <input type="text" name="OWNER_APP_ID" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('OWNER_APP_ID') ? ' is-invalid' : '' }}"
                                                            value="{{ old('OWNER_APP_ID',$data['owner_app_id']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('OWNER_APP_ID'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('OWNER_APP_ID') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">

                                                    <div
                                                        class="form-group{{ $errors->has('OWNER_REST_API_KEY') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="OWNER REST API KEY">{{
                                                            __('OWNER REST API KEY') }}</label>
                                                        <input type="text" name="OWNER_REST_API_KEY" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('OWNER_REST_API_KEY') ? ' is-invalid' : '' }}"
                                                            value="{{ old('OWNER_REST_API_KEY',$data['owner_rest_api_key']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('OWNER_REST_API_KEY'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('OWNER_REST_API_KEY') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">

                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('OWNER_AUTH_KEY') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="OWNER AUTH KEY">{{
                                                            __('OWNER
                                                            AUTH KEY') }}</label>
                                                        <input type="text" name="OWNER_AUTH_KEY" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('OWNER_AUTH_KEY') ? ' is-invalid' : '' }}"
                                                            value="{{ old('OWNER_AUTH_KEY',$data['owner_auth_key']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('OWNER_AUTH_KEY'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('OWNER_AUTH_KEY') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2">
                                                    <label class="form-control-label">{{ __('Push Notification')
                                                        }}?</label>
                                                </div>
                                                <div class="col-10">
                                                    <label class="custom-toggle">
                                                        <input type="checkbox" value="1" name="push" id="push" checked>
                                                        <span class="custom-toggle-slider rounded-circle"
                                                            data-label-off="No" data-label-on="Yes"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between pb-5">
                                                <div class="text-center">
                                                    <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Save')
                                                        }}</button>
                                                </div>
                                                <div class="text-center">
                                                    <a type="submit"
                                                        href="https://documentation.onesignal.com/docs/accounts-and-keys"
                                                        target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Help')
                                                        }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                    <form method="post" action="{{ route('setting.guardNotification') }}" id="myform" class="myform"
                                        autocomplete="off" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')
                                        <div class="pl-lg-4">
                                            <div class="row">
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('GUARD_APP_ID') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="GUARD APP ID">{{
                                                            __('GUARD
                                                            APP ID') }}</label>
                                                        <input type="text" name="GUARD_APP_ID" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('GUARD_APP_ID') ? ' is-invalid' : '' }}"
                                                            value="{{ old('GUARD_APP_ID',$data['guard_app_id']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('GUARD_APP_ID'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('GUARD_APP_ID') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('GUARD_REST_API_KEY') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="GUARD REST API KEY">{{
                                                            __('GUARD REST API KEY') }}</label>
                                                        <input type="text" name="GUARD_REST_API_KEY" id="input-name"
                                                            class="hide_value form-control form-control-alternative{{ $errors->has('GUARD_REST_API_KEY') ? ' is-invalid' : '' }}"
                                                            value="{{ old('GUARD_REST_API_KEY',$data['guard_rest_api_key']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('GUARD_REST_API_KEY'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('GUARD_REST_API_KEY') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('GUARD_AUTH_KEY') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="GUARD AUTH KEY">{{
                                                            __('GUARD
                                                            AUTH KEY') }}</label>
                                                        <input type="text" name="GUARD_AUTH_KEY" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('GUARD_AUTH_KEY') ? ' is-invalid' : '' }}"
                                                            value="{{ old('GUARD_AUTH_KEY',$data['guard_auth_key']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('GUARD_AUTH_KEY'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('GUARD_AUTH_KEY') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-2"> <label class="form-control-label">{{ __('Push
                                                        Notification') }}?</label>
                                                </div>
                                                <div class="col-10">
                                                    <label class="custom-toggle">
                                                        <input type="checkbox" value="1" name="push" id="push" checked>
                                                        <span class="custom-toggle-slider rounded-circle"
                                                            data-label-off="No" data-label-on="Yes"></span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between pb-5">
                                                <div class="text-center">
                                                    <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Save')
                                                        }}</button>
                                                </div>
                                                <div class="text-center">
                                                    <a type="submit"
                                                        href="https://documentation.onesignal.com/docs/accounts-and-keys"
                                                        target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Help')
                                                        }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>

                                </div>
                                <div class="tab-pane fade" id="tabs-icons-text-5" role="tabpanel"
                                    aria-labelledby="tabs-icons-text-4-tab">
                                    <form method="post" action="{{ route('setting.twilio') }}" autocomplete="off" id="myform" class="myform"
                                        enctype="multipart/form-data">
                                        @csrf
                                        @method('put')
                                        <div class="pl-lg-4">


                                            <div class="row">

                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('twilio_id') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="TWILIO SID">{{ __('TWILIO
                                                            SID') }}</label>
                                                        <input type="text" name="twilio_id" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('twilio_id') ? ' is-invalid' : '' }}"
                                                            value="{{ old('twilio_id',$data['twilio_id']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('twilio_id'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('twilio_id') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('twilio_auth_token') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="TWILIO AUTH TOKEN">{{
                                                            __('TWILIO AUTH TOKEN') }}</label>
                                                        <input type="text" name="twilio_auth_token" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('twilio_auth_token') ? ' is-invalid' : '' }}"
                                                            value="{{ old('twilio_auth_token',$data['twilio_auth_token']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('twilio_auth_token'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('twilio_auth_token') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">

                                                <div class="col-6">
                                                    <div
                                                        class="form-group{{ $errors->has('twilio_number') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="TWILIO NUMBER">{{
                                                            __('TWILIO
                                                            NUMBER') }}</label>
                                                        <input type="text" name="twilio_number" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('twilio_number') ? ' is-invalid' : '' }}"
                                                            value="{{ old('twilio_number',$data['twilio_number']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('twilio_number'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('twilio_number') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-6">

                                                    <div
                                                        class="form-group{{ $errors->has('country_code') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="COUNTRY CODE">{{
                                                            __('COUNTRY
                                                            CODE') }}</label>
                                                        <input type="text" name="country_code" id="input-name"
                                                            class="hide_value form-control
                                                            form-control-alternative{{ $errors->has('country_code') ? ' is-invalid' : '' }}"
                                                            value="{{ old('country_code',$data['country_code']) }}"
                                                            autofocus required>

                                                        @if ($errors->has('country_code'))
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $errors->first('country_code') }}</strong>
                                                        </span>
                                                        @endif
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="row" style="margin-top:35px">
                                                        <div class="col-6"> <label class="form-control-label">{{ __('SMS
                                                                OTP
                                                                Verification') }}?</label>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="custom-toggle">
                                                                <input type="checkbox" value="1" name="verification"
                                                                    id="verification" {{$data['verification']=='1'
                                                                    ? 'checked' : '' }}>
                                                                <span class="custom-toggle-slider rounded-circle"
                                                                    data-label-off="No" data-label-on="Yes"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-flex justify-content-between pb-5">
                                                <div class="text-center">
                                                    <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Save')
                                                        }}</button>
                                                </div>
                                                <div class="text-center">
                                                    <a type="submit"
                                                        href="https://www.twilio.com/docs/glossary/what-is-an-api-key"
                                                        target="_blank" class="btn btn-primary mt-4 rtl_btn">{{
                                                        __('Help')
                                                        }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                

                                <div class="tab-pane fade" id="tabs-icons-text-6" role="tabpanel"
                                    aria-labelledby="tabs-icons-text-6-tab">
                                    <form method="post" action="{{ route('setting.matrix') }}" autocomplete="off" id="myform" class="myform" enctype="multipart/form-data">
                                        @csrf
                                        @method('put')

                                        <div class="pl-lg-4">
                                            <div class="row">

                                                <div class="col-6">
                                                    <div class="form-group{{ $errors->has('matrix_ip') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MATRIX IP">{{ __('Matrix Controller IP') }}</label>
                                                        <input type="text" name="matrix_ip" id="matrix_ip"
                                                            class="form-control form-control-alternative{{ $errors->has('matrix_ip') ? ' is-invalid' : '' }}"
                                                            value="{{ old('matrix_ip', $data['matrix_ip'] ?? '') }}" required autofocus>
                                                        @if ($errors->has('matrix_ip'))
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $errors->first('matrix_ip') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group{{ $errors->has('matrix_port') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="MATRIX PORT">{{ __('Port') }}</label>
                                                        <input type="text" name="matrix_port" id="matrix_port"
                                                            class="form-control form-control-alternative{{ $errors->has('matrix_port') ? ' is-invalid' : '' }}"
                                                            value="{{ old('matrix_port', $data['matrix_port'] ?? '') }}" required>
                                                        @if ($errors->has('matrix_port'))
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $errors->first('matrix_port') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row">

                                                <div class="col-6">
                                                    <div class="form-group{{ $errors->has('matrix_username') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="USERNAME">{{ __('Username') }}</label>
                                                        <input type="text" name="matrix_username" id="matrix_username"
                                                            class="form-control form-control-alternative{{ $errors->has('matrix_username') ? ' is-invalid' : '' }}"
                                                            value="{{ old('matrix_username', $data['matrix_username'] ?? '') }}" required>
                                                        @if ($errors->has('matrix_username'))
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $errors->first('matrix_username') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group{{ $errors->has('matrix_password') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="PASSWORD">{{ __('Password') }}</label>
                                                        <input type="password" name="matrix_password" id="matrix_password"
                                                            class="form-control form-control-alternative{{ $errors->has('matrix_password') ? ' is-invalid' : '' }}"
                                                            value="{{ old('matrix_password', $data['matrix_password'] ?? '') }}" required>
                                                        @if ($errors->has('matrix_password'))
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $errors->first('matrix_password') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row">

                                                <div class="col-6">
                                                    <div class="form-group{{ $errors->has('device_id') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="DEVICE ID">{{ __('Device ID') }}</label>
                                                        <input type="text" name="device_id" id="device_id"
                                                            class="form-control form-control-alternative{{ $errors->has('device_id') ? ' is-invalid' : '' }}"
                                                            value="{{ old('device_id', $data['device_id'] ?? '') }}" required>
                                                        @if ($errors->has('device_id'))
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $errors->first('device_id') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                                <div class="col-6">
                                                    <div class="form-group{{ $errors->has('relay_open_time') ? ' has-danger' : '' }}">
                                                        <label class="form-control-label" for="RELAY TIME">{{ __('Relay Open Time (in seconds)') }}</label>
                                                        <input type="number" name="relay_open_time" id="relay_open_time"
                                                            class="form-control form-control-alternative{{ $errors->has('relay_open_time') ? ' is-invalid' : '' }}"
                                                            value="{{ old('relay_open_time', $data['relay_open_time'] ?? '5') }}" min="1" required>
                                                        @if ($errors->has('relay_open_time'))
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $errors->first('relay_open_time') }}</strong>
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="row">
                                                <div class="col-6">
                                                    <div class="row" style="margin-top:35px">
                                                        <div class="col-6">
                                                            <label class="form-control-label">{{ __('Automatic Barrier Mode') }}?</label>
                                                        </div>
                                                        <div class="col-6">
                                                            <label class="custom-toggle">
                                                                <input type="checkbox" value="1" name="auto_mode" id="auto_mode" {{ isset($data['auto_mode']) && $data['auto_mode'] == '1' ? 'checked' : '' }}>
                                                                <span class="custom-toggle-slider rounded-circle" data-label-off="No" data-label-on="Yes"></span>
                                                            </label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between pb-5">
                                                <div class="text-center">
                                                    <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{ __('Save') }}</button>
                                                </div>
                                                <div class="text-center">
                                                    <a href="https://matrixaccesscontrol.com/products/barrier-api/" target="_blank" class="btn btn-primary mt-4 rtl_btn">{{ __('Matrix Barrier API Help') }}</a>
                                                </div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                
                                <div class="tab-pane fade" id="tabs-icons-text-7" role="tabpanel"
                                    aria-labelledby="tabs-icons-text-7-tab">
                                    <div class="pl-lg-4">
                                        <div class="row">
                                            <div class="col-12">
                                                <h4 class="mb-3">{{ __('Parking Data Synchronization') }}</h4>
                                                <p class="text-muted">{{ __('Manage data synchronization between local and production server.') }}</p>
                                            </div>
                                        </div>
                                        
                                        <!-- Sync Status Card -->
                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <div class="card bg-gradient-default shadow">
                                                    <div class="card-body">
                                                        <h5 class="card-title text-white">{{ __('Current Sync Status') }}</h5>
                                                        <div id="currentSyncStatus">
                                                            <div class="d-flex justify-content-center">
                                                                <div class="spinner-border text-light" role="status">
                                                                    <span class="sr-only">Loading...</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Manual Force Sync Card -->
                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <div class="card bg-gradient-info shadow">
                                                    <div class="card-body">
                                                        <h5 class="card-title text-white">{{ __('Manual Force Sync') }}</h5>
                                                        <p class="card-text text-white">{{ __('Manually trigger a two-way data synchronization between local and production server.') }}</p>
                                                        
                                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                                            <div>
                                                                <span class="badge badge-warning">{{ __('Last Sync') }}: 
                                                                    <span id="lastSyncTime">Loading...</span>
                                                                </span>
                                                            </div>
                                                            <div class="btn-group" role="group">
                                                                <button type="button" class="btn btn-warning" id="manualSyncBtn">
                                                                    <i class="ni ni-refresh-02 mr-1"></i> {{ __('Two-Way Sync') }}
                                                                </button>
                                                                <button type="button" class="btn btn-outline-warning" id="forceSyncBtn">
                                                                    <i class="ni ni-settings mr-1"></i> {{ __('Force Sync') }}
                                                                </button>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Sync Progress -->
                                                        <div id="syncProgress" class="mt-3" style="display: none;">
                                                            <div class="progress" style="height: 20px;">
                                                                <div id="syncProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" 
                                                                     role="progressbar" style="width: 0%">0%</div>
                                                            </div>
                                                            <div class="text-center mt-2">
                                                                <span id="syncProgressText" class="text-white">{{ __('Starting synchronization...') }}</span>
                                                            </div>
                                                        </div>
                                                        
                                                        <!-- Sync Results -->
                                                        <div id="syncResults" class="mt-3" style="display: none;"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Sync Controls -->
                                        <div class="row mt-4">
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{ __('Sync Controls') }}</h5>
                                                        <!-- <div class="form-group">
                                                            <label class="form-control-label">{{ __('Sync Direction') }}</label>
                                                            <select class="form-control" id="syncDirection">
                                                                <option value="both">Two-Way Sync (Local ↔ Production)</option>
                                                                <option value="to_server">Push to Server (Local → Production)</option>
                                                                <option value="from_server">Pull from Server (Production → Local)</option>
                                                            </select>
                                                        </div> -->
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="clearCache" checked>
                                                            <label class="form-check-label" for="clearCache">
                                                                Clear authentication cache before sync
                                                            </label>
                                                        </div>
                                                        <button type="button" class="btn btn-primary mt-3" id="testServerBtn">
                                                            <i class="ni ni-cloud-upload-96 mr-1"></i> Test Server Connection
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h5 class="card-title">{{ __('Pending Records') }}</h5>
                                                        <div id="pendingRecords">
                                                            <div class="text-center">
                                                                <div class="spinner-border" role="status">
                                                                    <span class="sr-only">Loading...</span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <button type="button" class="btn btn-sm btn-outline-info mt-3" id="loadPendingRecords">
                                                            <i class="ni ni-refresh-02 mr-1"></i> Refresh List
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <!-- Sync Logs -->
                                        <div class="row mt-4">
                                            <div class="col-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <h5 class="card-title d-flex justify-content-between align-items-center">
                                                            {{ __('Sync Logs') }}
                                                            <button type="button" class="btn btn-sm btn-outline-secondary" onclick="clearSyncLogs()">
                                                                <i class="ni ni-fat-remove mr-1"></i> Clear Logs
                                                            </button>
                                                        </h5>
                                                        <div id="syncLogs" class="sync-logs" style="max-height: 200px; overflow-y: auto;">
                                                            <div class="text-muted text-center">No logs yet</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">{{__('Test Mail')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <label class="col-form-label">{{__('Recipient Email for SMTP Testing')}}</label>
                <input type="text" name="mail_to" id="to" value="{{auth()->user()->email}}" required
                    class="form-control @error('mail_to') is-invalid @enderror">
                <span class="text-danger" id="validate"></span>
                @error('mail_to')
                <div class="invalid-feedback">
                    {{ $message }}
                </div>
                @enderror
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">{{__('Close')}}</button>
                <button type="button" class="btn btn-primary" id="TestMail" onclick="demo()">{{__('Send')}}</button>
            </div>
            <div class="emailstatus text-right mr-3"></div>
        </div>
    </div>
</div>
@endsection
<script>
function demo()
{
    var button = document.getElementById('TestMail');
    var mail_to = $('[name="mail_to"]').val();
    console.log('mail',mail_to);
    if(mail_to == "")
    {
        $('#validate').text('Email Field Is Required.');
        return;
    }

    button.addEventListener('click', function (event) {
        event.preventDefault();
        $('.emailstatus').html('<div class=" mt-3"><h6>Sending...</h6></div>');
        $.ajax({
            type: "GET",
            data:  { to: mail_to },
            url: base_url + '/test_mail',
            success: function (result) {
                if (result.success == true) {
                    console.log(result);
                    $('.emailstatus').html('');
                    $('.emailstatus').html(' <div class="text-success mt-3"><h6>' + result.message + '</h6></div>');
                } else if (result.success == false) {
                    $('.emailstatus').html('');
                    $('.emailstatus').html(' <div class="text-danger mt-3"><h6>' + result.message + '</h6></div>');
                    $('.emailerror').html(' <div class="text-danger mt-2"><p>' + result.data + '</p></div>');
                }
            }
        });

    });
}
</script>

@push('js')
<script>
/*    
$(document).ready(function () {
    // Base URL for API calls
    const API_BASE_URL = '{{ url('/api') }}';

    // Initialize when tab is shown
    $('#tabs-icons-text-7-tab').on('shown.bs.tab', function() {
        loadSyncStatus();
        loadPendingRecords();
    });

    // ===============================
    // Load current sync status
    // ===============================
    function loadSyncStatus() {
        $.ajax({
            url: API_BASE_URL + '/sync/status',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    updateSyncStatusDisplay(response.status);
                } else {
                    $('#currentSyncStatus').html(`
                        <div class="alert alert-warning">
                            <i class="ni ni-notification-70 mr-1"></i> ${response.error || 'Failed to load sync status'}
                        </div>
                    `);
                }
            },
            error: function(xhr) {
                $('#currentSyncStatus').html(`
                    <div class="alert alert-danger">
                        <i class="ni ni-fat-remove mr-1"></i> Failed to load sync status: Network error
                    </div>
                `);
            }
        });
    }

    // Update sync status display
    function updateSyncStatusDisplay(status) {
        const lastSync = status.last_sync ? new Date(status.last_sync).toLocaleString() : 'Never';
        const serverStatus = status.server_available ? 
            '<span class="badge badge-success text-white">Online</span>' : 
            '<span class="badge badge-danger text-white">Offline</span>';
        
        $('#lastSyncTime').text(lastSync);
        
        $('#currentSyncStatus').html(`
            <h2 class="sync_head_type">Booking Sync Status</h2>
            <div class="row text-white">
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.bookings.pending}</h3>
                        <small>Pending</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.bookings.failed}</h3>
                        <small>Failed</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.bookings.completed}</h3>
                        <small>Completed</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div>${serverStatus}</div>
                        <small>Server</small>
                    </div>
                </div>
            </div>
            <h2 class="sync_head_type">Membership Sync Status</h2>
            <div class="row text-white">
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.memberships.pending}</h3>
                        <small>Pending</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.memberships.failed}</h3>
                        <small>Failed</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.memberships.completed}</h3>
                        <small>Completed</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div>${serverStatus}</div>
                        <small>Server</small>
                    </div>
                </div>
            </div>
            <h2 class="sync_head_type">Transaction Sync Status</h2>
            <div class="row text-white">
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.transactions.pending}</h3>
                        <small>Pending</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.transactions.failed}</h3>
                        <small>Failed</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <h3 class="mb-0">${status.transactions.completed}</h3>
                        <small>Completed</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="text-center">
                        <div>${serverStatus}</div>
                        <small>Server</small>
                    </div>
                </div>
            </div>
        `);
    }

    // Manual Sync Button - Single Event Handler
    $('#manualSyncBtn').on('click', function () {
        const syncDirection = 'both';
        const clearCache = $('#clearCache').is(':checked');
        
        console.log('Manual sync triggered');
        
        // Disable buttons and show progress
        $('#manualSyncBtn, #forceSyncBtn').prop('disabled', true);
        $('#syncProgress').show();
        $('#syncResults').hide();
        
        // Add log entry
        addSyncLog('Starting manual two-way sync...', 'info');
        
        // Prepare request data
        const requestData = {
            type: syncDirection
        };
        
        // Update progress
        updateProgress(10, 'Initializing sync...');
        
        if (clearCache) {
            // Clear cache first if requested
            updateProgress(20, 'Clearing authentication cache...');
            clearSyncCache().then(() => {
                performManualSync(requestData);
            });
        } else {
            performManualSync(requestData);
        }
    });

    // Perform the actual sync
    function performManualSync(requestData) {
        updateProgress(30, 'Connecting to server...');
        
        $.ajax({
            url: API_BASE_URL + '/sync/manual',
            type: 'POST',
            data: requestData,
            success: function(response) {
                if (response.success) {
                    updateProgress(100, 'Sync completed successfully!');
                    showSyncResults(response, 'success');
                    addSyncLog('Manual sync completed successfully', 'success');
                } else {
                    updateProgress(100, 'Sync failed!');
                    showSyncResults(response, 'error');
                    addSyncLog('Manual sync failed: ' + (response.error || 'Unknown error'), 'error');
                }
            },
            error: function(xhr) {
                updateProgress(100, 'Sync failed!');
                const errorMsg = xhr.responseJSON?.error || 'Network error occurred';
                showSyncResults({success: false, error: errorMsg}, 'error');
                addSyncLog('Manual sync error: ' + errorMsg, 'error');
            },
            complete: function() {
                // Re-enable buttons after delay
                setTimeout(() => {
                    $('#manualSyncBtn, #forceSyncBtn').prop('disabled', false);
                    loadSyncStatus();
                    loadPendingRecords();
                }, 2000);
            }
        });
    }

    // Force Sync Button - Single Event Handler  
    $('#forceSyncBtn').on('click', function () {
        console.log('Force sync triggered');
        
        if (!confirm('This will clear authentication cache and force a full resync. Continue?')) {
            return;
        }
        
        $('#manualSyncBtn, #forceSyncBtn').prop('disabled', true);
        $('#syncProgress').show();
        $('#syncResults').hide();
        
        addSyncLog('Starting force sync with cache clearance...', 'warning');
        updateProgress(10, 'Clearing cache and initializing...');
        
        $.ajax({
            url: API_BASE_URL + '/sync/force',
            type: 'POST',
            success: function(response) {
                if (response.success) {
                    updateProgress(100, 'Force sync completed!');
                    showSyncResults(response, 'success');
                    addSyncLog('Force sync completed successfully', 'success');
                } else {
                    updateProgress(100, 'Force sync failed!');
                    showSyncResults(response, 'error');
                    addSyncLog('Force sync failed: ' + (response.error || 'Unknown error'), 'error');
                }
            },
            error: function(xhr) {
                updateProgress(100, 'Force sync failed!');
                const errorMsg = xhr.responseJSON?.error || 'Network error occurred';
                showSyncResults({success: false, error: errorMsg}, 'error');
                addSyncLog('Force sync error: ' + errorMsg, 'error');
            },
            complete: function() {
                setTimeout(() => {
                    $('#manualSyncBtn, #forceSyncBtn').prop('disabled', false);
                    loadSyncStatus();
                    loadPendingRecords();
                }, 2000);
            }
        });
    });

    // Test server connection
    function testServerConnection() {
        addSyncLog('Testing server connection...', 'info');
        
        $.ajax({
            url: API_BASE_URL + '/sync/status',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const status = response.status;
                    const message = status.server_available ? 
                        'Server is online and accessible' : 
                        'Server is offline or unreachable';
                    
                    addSyncLog('Connection test: ' + message, 
                        status.server_available ? 'success' : 'error');
                    
                    if (!status.server_available) {
                        alert('Warning: Server is currently unavailable. Some sync operations may fail.');
                    } else {
                        alert('Success: Server connection is working properly.');
                    }
                }
            },
            error: function() {
                addSyncLog('Connection test failed: Cannot reach sync service', 'error');
                alert('Error: Cannot connect to sync service. Check your network connection.');
            }
        });
    }

    $('#testServerBtn').on('click', function () {
        testServerConnection();
    });

    // Load pending records
    function loadPendingRecords() {
        $.ajax({
            url: API_BASE_URL + '/sync/pending-records',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    displayPendingRecords(response.data);
                } else {
                    $('#pendingRecords').html(`
                        <div class="alert alert-warning">
                            ${response.error || 'Failed to load pending records'}
                        </div>
                    `);
                }
            },
            error: function() {
                $('#pendingRecords').html(`
                    <div class="alert alert-danger">
                        Failed to load pending records: Network error
                    </div>
                `);
            }
        });
    }

    $('#loadPendingRecords').on('click', function () {
        loadPendingRecords();
    });

    // Display pending records
    function displayPendingRecords(records) {
        console.log('Pending records:', records);
        
        // Calculate total records
        const totalBookings = records.bookings ? records.bookings.length : 0;
        const totalMemberships = records.memberships ? records.memberships.length : 0;
        const totalTransactions = records.transactions ? records.transactions.length : 0;
        const totalRecords = totalBookings + totalMemberships + totalTransactions;
        
        if (totalRecords === 0) {
            $('#pendingRecords').html(`
                <div class="text-center text-muted">
                    <i class="ni ni-check-bold ni-2x mb-2"></i>
                    <p>No pending sync records</p>
                </div>
            `);
            return;
        }
        
        let html = `<div class="list-group list-group-flush">`;
        
        // Display bookings
        if (records.bookings && records.bookings.length > 0) {
            html += `<div class="list-group-header bg-light py-2 px-3">
                        <h6 class="mb-0">Bookings (${totalBookings})</h6>
                    </div>`;
            records.bookings.forEach(record => {
                const statusClass = record.sync_status === 'failed' ? 'danger' : 'warning';
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge badge-${statusClass} mr-2">${record.sync_status}</span>
                            ${record.order_no}
                            <small class="text-muted d-block">Created: ${new Date(record.created_at).toLocaleString()}</small>
                            <small class="text-muted">Attempts: ${record.sync_attempts}</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="retrySyncRecord(${record.id}, 'booking')">
                            Retry
                        </button>
                    </div>
                `;
            });
        }
        
        // Display memberships
        if (records.memberships && records.memberships.length > 0) {
            html += `<div class="list-group-header bg-light py-2 px-3">
                        <h6 class="mb-0">Memberships (${totalMemberships})</h6>
                    </div>`;
            records.memberships.forEach(record => {
                const statusClass = record.sync_status === 'failed' ? 'danger' : 'warning';
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge badge-${statusClass} mr-2">${record.sync_status}</span>
                            Owner ID: ${record.owner_id} | Membership ID: ${record.membership_id}
                            <small class="text-muted d-block">Created: ${new Date(record.created_at).toLocaleString()}</small>
                            <small class="text-muted">Attempts: ${record.sync_attempts}</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="retrySyncRecord(${record.id}, 'membership')">
                            Retry
                        </button>
                    </div>
                `;
            });
        }
        
        // Display transactions
        if (records.transactions && records.transactions.length > 0) {
            html += `<div class="list-group-header bg-light py-2 px-3">
                        <h6 class="mb-0">Transactions (${totalTransactions})</h6>
                    </div>`;
            records.transactions.forEach(record => {
                const statusClass = record.sync_status === 'failed' ? 'danger' : 'warning';
                const displayText = record.txn_id ? `TXN: ${record.txn_id}` : `ID: ${record.id}`;
                html += `
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge badge-${statusClass} mr-2">${record.sync_status}</span>
                            ${displayText}
                            <small class="text-muted d-block">Created: ${new Date(record.created_at).toLocaleString()}</small>
                            <small class="text-muted">Attempts: ${record.sync_attempts}</small>
                        </div>
                        <button class="btn btn-sm btn-outline-primary" onclick="retrySyncRecord(${record.id}, 'transaction')">
                            Retry
                        </button>
                    </div>
                `;
            });
        }
        
        html += `</div>`;
        
        $('#pendingRecords').html(html);
    }

    // Retry specific record - FIXED: This function was missing
    window.retrySyncRecord = function(recordId, recordType) {
        addSyncLog(`Retrying ${recordType} record ${recordId}...`, 'info');
        
        $.ajax({
            url: API_BASE_URL + '/sync/retry-record/' + recordId,
            type: 'POST',
            data: { type: recordType },
            success: function(response) {
                if (response.success) {
                    addSyncLog(`${recordType} record ${recordId} retry successful`, 'success');
                    loadPendingRecords();
                    loadSyncStatus();
                } else {
                    addSyncLog(`${recordType} record ${recordId} retry failed: ${response.error}`, 'error');
                    alert(`Retry failed: ${response.error}`);
                }
            },
            error: function(xhr) {
                addSyncLog(`${recordType} record ${recordId} retry error: Network failure`, 'error');
                alert('Network error occurred while retrying record');
            }
        });
    };

    // Clear sync cache
    function clearSyncCache() {
        return new Promise((resolve) => {
            $.ajax({
                url: API_BASE_URL + '/sync/clear-cache',
                type: 'POST',
                success: function(response) {
                    if (response.success) {
                        addSyncLog('Authentication cache cleared successfully', 'info');
                    } else {
                        addSyncLog('Cache clearance completed with warnings', 'warning');
                    }
                    resolve();
                },
                error: function() {
                    addSyncLog('Cache clearance failed - using fallback', 'warning');
                    resolve(); // Continue anyway
                }
            });
        });
    }

    // Update progress bar
    function updateProgress(percent, text) {
        $('#syncProgressBar').css('width', percent + '%').text(percent + '%');
        $('#syncProgressText').text(text);
    }

    // Show sync results
    function showSyncResults(response, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        let html = `<div class="alert ${alertClass}">`;
        
        if (type === 'success') {
            html += `<h6><i class="ni ni-check-bold mr-1"></i> Sync Completed Successfully</h6>`;
            if (response.to_server) {
                html += `<p>To Server: ${response.to_server.synced} synced, ${response.to_server.failed} failed</p>`;
            }
            if (response.from_server) {
                html += `<p>From Server: ${response.from_server.received} records received</p>`;
            }
            if (response.message) {
                html += `<p><strong>Message:</strong> ${response.message}</p>`;
            }
        } else {
            html += `<h6><i class="ni ni-fat-remove mr-1"></i> Sync Failed</h6>`;
            html += `<p>Error: ${response.error || 'Unknown error'}</p>`;
        }
        
        html += `</div>`;
        $('#syncResults').html(html).show();
    }

    // Add log entry
    function addSyncLog(message, type = 'info') {
        const timestamp = new Date().toLocaleTimeString();
        const icon = type === 'success' ? 'ni-check-bold' : 
                    type === 'error' ? 'ni-fat-remove' : 
                    type === 'warning' ? 'ni-notification-70' : 'ni-info';
        const color = type === 'success' ? 'text-success' : 
                    type === 'error' ? 'text-danger' : 
                    type === 'warning' ? 'text-warning' : 'text-info';
        
        const logEntry = `
            <div class="log-entry d-flex align-items-center ${color}">
                <i class="ni ${icon} mr-2"></i>
                <small>${timestamp}</small>
                <span class="ml-2">${message}</span>
            </div>
        `;
        
        $('#syncLogs').prepend(logEntry);
        
        // Remove oldest log if too many
        if ($('#syncLogs .log-entry').length > 50) {
            $('#syncLogs .log-entry').last().remove();
        }
    }

    // Clear sync logs
    window.clearSyncLogs = function() {
        $('#syncLogs').html('<div class="text-muted text-center">No logs yet</div>');
        addSyncLog('Logs cleared manually', 'info');
    };

    // Auto-refresh status every 30 seconds
    setInterval(() => {
        if ($('#tabs-icons-text-7').hasClass('active')) {
            loadSyncStatus();
        }
    }, 30000);
});*/

$(document).ready(function () {
    // Base URL for API calls
    const API_BASE_URL = '{{ url('/api') }}';

    // Initialize when tab is shown
    $('#tabs-icons-text-7-tab').on('shown.bs.tab', function() {
        loadSyncStatus();
        loadPendingRecords();
    });

    // ===============================
    // Load current sync status
    // ===============================
    function loadSyncStatus() {
        $.ajax({
            url: API_BASE_URL + '/sync/status',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    updateSyncStatusDisplay(response.status);
                } else {
                    $('#currentSyncStatus').html(`
                        <div class="alert alert-warning">
                            <i class="ni ni-notification-70 mr-1"></i> ${response.error || 'Failed to load sync status'}
                        </div>
                    `);
                }
            },
            error: function(xhr) {
                $('#currentSyncStatus').html(`
                    <div class="alert alert-danger">
                        <i class="ni ni-fat-remove mr-1"></i> Failed to load sync status: Network error
                    </div>
                `);
            }
        });
    }

    // Update sync status display
    function updateSyncStatusDisplay(status) {
        const lastSync = status.last_sync ? new Date(status.last_sync).toLocaleString() : 'Never';
        const serverStatus = status.server_available ? 
            '<span class="badge badge-success text-white">Online</span>' : 
            '<span class="badge badge-danger text-white">Offline</span>';
        
        $('#lastSyncTime').text(lastSync);
        
        let html = '';

        // Original models
        const models = [
            { key: 'bookings', name: 'Booking', icon: 'ni ni-calendar-grid-58' },
            { key: 'memberships', name: 'Membership', icon: 'ni ni-badge' },
            { key: 'transactions', name: 'Transaction', icon: 'ni ni-credit-card' },
            { key: 'users', name: 'User', icon: 'ni ni-single-02' },
            { key: 'user_vehicles', name: 'User Vehicle', icon: 'ni ni-bus-front-12' },
            { key: 'parking_spaces', name: 'Parking Space', icon: 'ni ni-square-pin' }
        ];

        models.forEach(model => {
            if (status[model.key]) {
                html += `
                    <h2 class="sync_head_type">
                        <i class="${model.icon} mr-2"></i>${model.name} Sync Status
                    </h2>
                    <div class="row text-white">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h3 class="mb-0">${status[model.key].pending || 0}</h3>
                                <small>Pending</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h3 class="mb-0">${status[model.key].failed || 0}</h3>
                                <small>Failed</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h3 class="mb-0">${status[model.key].completed || 0}</h3>
                                <small>Completed</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <div>${serverStatus}</div>
                                <small>Server</small>
                            </div>
                        </div>
                    </div>
                `;
            }
        });

        $('#currentSyncStatus').html(html);
    }

    // Manual Sync Button - Single Event Handler
    $('#manualSyncBtn').on('click', function () {
        const syncDirection = 'both';
        const clearCache = $('#clearCache').is(':checked');
        
        console.log('Manual sync triggered');
        
        // Disable buttons and show progress
        $('#manualSyncBtn, #forceSyncBtn').prop('disabled', true);
        $('#syncProgress').show();
        $('#syncResults').hide();
        
        // Add log entry
        addSyncLog('Starting manual two-way sync...', 'info');
        
        // Prepare request data
        const requestData = {
            type: syncDirection
        };
        
        // Update progress
        updateProgress(10, 'Initializing sync...');
        
        if (clearCache) {
            // Clear cache first if requested
            updateProgress(20, 'Clearing authentication cache...');
            clearSyncCache().then(() => {
                performManualSync(requestData);
            });
        } else {
            performManualSync(requestData);
        }
    });

    // Perform the actual sync
    function performManualSync(requestData) {
        updateProgress(30, 'Connecting to server...');
        
        $.ajax({
            url: API_BASE_URL + '/sync/manual',
            type: 'POST',
            data: requestData,
            success: function(response) {
                if (response.success) {
                    updateProgress(100, 'Sync completed successfully!');
                    showSyncResults(response, 'success');
                    addSyncLog('Manual sync completed successfully', 'success');
                } else {
                    updateProgress(100, 'Sync failed!');
                    showSyncResults(response, 'error');
                    addSyncLog('Manual sync failed: ' + (response.error || 'Unknown error'), 'error');
                }
            },
            error: function(xhr) {
                updateProgress(100, 'Sync failed!');
                const errorMsg = xhr.responseJSON?.error || 'Network error occurred';
                showSyncResults({success: false, error: errorMsg}, 'error');
                addSyncLog('Manual sync error: ' + errorMsg, 'error');
            },
            complete: function() {
                // Re-enable buttons after delay
                setTimeout(() => {
                    $('#manualSyncBtn, #forceSyncBtn').prop('disabled', false);
                    loadSyncStatus();
                    loadPendingRecords();
                }, 2000);
            }
        });
    }

    // Force Sync Button - Single Event Handler  
    $('#forceSyncBtn').on('click', function () {
        console.log('Force sync triggered');
        
        if (!confirm('This will clear authentication cache and force a full resync. Continue?')) {
            return;
        }
        
        $('#manualSyncBtn, #forceSyncBtn').prop('disabled', true);
        $('#syncProgress').show();
        $('#syncResults').hide();
        
        addSyncLog('Starting force sync with cache clearance...', 'warning');
        updateProgress(10, 'Clearing cache and initializing...');
        
        $.ajax({
            url: API_BASE_URL + '/sync/force',
            type: 'POST',
            success: function(response) {
                if (response.success) {
                    updateProgress(100, 'Force sync completed!');
                    showSyncResults(response, 'success');
                    addSyncLog('Force sync completed successfully', 'success');
                } else {
                    updateProgress(100, 'Force sync failed!');
                    showSyncResults(response, 'error');
                    addSyncLog('Force sync failed: ' + (response.error || 'Unknown error'), 'error');
                }
            },
            error: function(xhr) {
                updateProgress(100, 'Force sync failed!');
                const errorMsg = xhr.responseJSON?.error || 'Network error occurred';
                showSyncResults({success: false, error: errorMsg}, 'error');
                addSyncLog('Force sync error: ' + errorMsg, 'error');
            },
            complete: function() {
                setTimeout(() => {
                    $('#manualSyncBtn, #forceSyncBtn').prop('disabled', false);
                    loadSyncStatus();
                    loadPendingRecords();
                }, 2000);
            }
        });
    });

    // Test server connection
    function testServerConnection() {
        addSyncLog('Testing server connection...', 'info');
        
        $.ajax({
            url: API_BASE_URL + '/sync/status',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    const status = response.status;
                    const message = status.server_available ? 
                        'Server is online and accessible' : 
                        'Server is offline or unreachable';
                    
                    addSyncLog('Connection test: ' + message, 
                        status.server_available ? 'success' : 'error');
                    
                    if (!status.server_available) {
                        alert('Warning: Server is currently unavailable. Some sync operations may fail.');
                    } else {
                        alert('Success: Server connection is working properly.');
                    }
                }
            },
            error: function() {
                addSyncLog('Connection test failed: Cannot reach sync service', 'error');
                alert('Error: Cannot connect to sync service. Check your network connection.');
            }
        });
    }

    $('#testServerBtn').on('click', function () {
        testServerConnection();
    });

    // Load pending records
    function loadPendingRecords() {
        $.ajax({
            url: API_BASE_URL + '/sync/pending-records',
            type: 'GET',
            success: function(response) {
                if (response.success) {
                    displayPendingRecords(response.data);
                } else {
                    $('#pendingRecords').html(`
                        <div class="alert alert-warning">
                            ${response.error || 'Failed to load pending records'}
                        </div>
                    `);
                }
            },
            error: function() {
                $('#pendingRecords').html(`
                    <div class="alert alert-danger">
                        Failed to load pending records: Network error
                    </div>
                `);
            }
        });
    }

    $('#loadPendingRecords').on('click', function () {
        loadPendingRecords();
    });

    // Display pending records
    function displayPendingRecords(records) {
        console.log('Pending records:', records);
        
        // Calculate total records
        const totalBookings = records.bookings ? records.bookings.length : 0;
        const totalMemberships = records.memberships ? records.memberships.length : 0;
        const totalTransactions = records.transactions ? records.transactions.length : 0;
        const totalUsers = records.users ? records.users.length : 0;
        const totalUserVehicles = records.user_vehicles ? records.user_vehicles.length : 0;
        const totalParkingSpaces = records.parking_spaces ? records.parking_spaces.length : 0;
        const totalRecords = totalBookings + totalMemberships + totalTransactions + totalUsers + totalUserVehicles + totalParkingSpaces;
        
        if (totalRecords === 0) {
            $('#pendingRecords').html(`
                <div class="text-center text-muted">
                    <i class="ni ni-check-bold ni-2x mb-2"></i>
                    <p>No pending sync records</p>
                </div>
            `);
            return;
        }
        
        let html = `<div class="list-group list-group-flush">`;
        
        // Model configurations
        const modelConfigs = [
            {
                key: 'bookings',
                name: 'Bookings',
                displayText: (record) => record.order_no,
                icon: 'ni-calendar-grid-58'
            },
            {
                key: 'memberships',
                name: 'Memberships',
                displayText: (record) => `Owner ID: ${record.owner_id} | Membership ID: ${record.membership_id}`,
                icon: 'ni-badge'
            },
            {
                key: 'transactions',
                name: 'Transactions',
                displayText: (record) => record.txn_id ? `TXN: ${record.txn_id}` : `ID: ${record.id}`,
                icon: 'ni-credit-card'
            },
            {
                key: 'users',
                name: 'Users',
                displayText: (record) => `${record.name} (${record.email})`,
                icon: 'ni-single-02'
            },
            {
                key: 'user_vehicles',
                name: 'User Vehicles',
                displayText: (record) => `${record.brand} ${record.model} - ${record.vehicle_no}`,
                icon: 'ni-bus-front-12'
            },
            {
                key: 'parking_spaces',
                name: 'Parking Spaces',
                displayText: (record) => `${record.title} - ${record.address}`,
                icon: 'ni-square-pin'
            }
        ];

        // Display records for each model type
        modelConfigs.forEach(config => {
            if (records[config.key] && records[config.key].length > 0) {
                const count = records[config.key].length;
                html += `
                    <div class="list-group-header bg-light py-2 px-3">
                        <h6 class="mb-0">
                            <i class="ni ${config.icon} mr-2"></i>${config.name} (${count})
                        </h6>
                    </div>`;
                
                records[config.key].forEach(record => {
                    const statusClass = record.sync_status === 'failed' ? 'danger' : 'warning';
                    const lastAttempt = record.last_sync_attempt ? 
                        new Date(record.last_sync_attempt).toLocaleString() : 'Never';
                    
                    html += `
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="flex-grow-1">
                                <span class="badge badge-${statusClass} mr-2">${record.sync_status}</span>
                                ${config.displayText(record)}
                                <small class="text-muted d-block mt-1">
                                    <i class="ni ni-watch-time mr-1"></i>Created: ${new Date(record.created_at).toLocaleString()}
                                </small>
                                <small class="text-muted">
                                    <i class="ni ni-refresh mr-1"></i>Attempts: ${record.sync_attempts} | Last: ${lastAttempt}
                                </small>
                            </div>
                            <button class="btn btn-sm btn-outline-primary ml-2" 
                                    onclick="retrySyncRecord(${record.id}, '${config.key.slice(0, -1)}')">
                                <i class="ni ni-refresh"></i> Retry
                            </button>
                        </div>
                    `;
                });
            }
        });
        
        html += `</div>`;
        
        $('#pendingRecords').html(html);
    }

    // Retry specific record
    window.retrySyncRecord = function(recordId, recordType) {
        addSyncLog(`Retrying ${recordType} record ${recordId}...`, 'info');
        
        $.ajax({
            url: API_BASE_URL + '/sync/retry/' + recordType + '/' + recordId,
            type: 'POST',
            success: function(response) {
                if (response.success) {
                    addSyncLog(`${recordType} record ${recordId} retry successful`, 'success');
                    loadPendingRecords();
                    loadSyncStatus();
                    
                    // Show success notification
                    showNotification(`${recordType.replace('_', ' ')} sync retried successfully`, 'success');
                } else {
                    addSyncLog(`${recordType} record ${recordId} retry failed: ${response.error}`, 'error');
                    showNotification(`Retry failed: ${response.error}`, 'error');
                }
            },
            error: function(xhr) {
                addSyncLog(`${recordType} record ${recordId} retry error: Network failure`, 'error');
                showNotification('Network error occurred while retrying record', 'error');
            }
        });
    };

    // Bulk retry all failed records
    window.bulkRetryAll = function() {
        if (!confirm('This will retry all failed sync records. Continue?')) {
            return;
        }

        addSyncLog('Starting bulk retry of all failed records...', 'warning');
        
        $.ajax({
            url: API_BASE_URL + '/sync/retry/bulk',
            type: 'POST',
            data: { type: 'all' },
            success: function(response) {
                if (response.success) {
                    addSyncLog('Bulk retry completed successfully', 'success');
                    loadPendingRecords();
                    loadSyncStatus();
                    showNotification('Bulk retry completed successfully', 'success');
                } else {
                    addSyncLog('Bulk retry failed: ' + (response.error || 'Unknown error'), 'error');
                    showNotification('Bulk retry failed: ' + (response.error || 'Unknown error'), 'error');
                }
            },
            error: function(xhr) {
                addSyncLog('Bulk retry error: Network failure', 'error');
                showNotification('Network error occurred during bulk retry', 'error');
            }
        });
    };

    // Clear sync cache
    function clearSyncCache() {
        return new Promise((resolve) => {
            $.ajax({
                url: API_BASE_URL + '/sync/clear-cache',
                type: 'POST',
                success: function(response) {
                    if (response.success) {
                        addSyncLog('Authentication cache cleared successfully', 'info');
                    } else {
                        addSyncLog('Cache clearance completed with warnings', 'warning');
                    }
                    resolve();
                },
                error: function() {
                    addSyncLog('Cache clearance failed - using fallback', 'warning');
                    resolve(); // Continue anyway
                }
            });
        });
    }

    // Update progress bar
    function updateProgress(percent, text) {
        $('#syncProgressBar').css('width', percent + '%').text(percent + '%');
        $('#syncProgressText').text(text);
    }

    // Show sync results
    function showSyncResults(response, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        let html = `<div class="alert ${alertClass}">`;
        
        if (type === 'success') {
            html += `<h6><i class="ni ni-check-bold mr-1"></i> Sync Completed Successfully</h6>`;
            
            // Show detailed results for each model type
            const modelTypes = ['bookings', 'memberships', 'transactions', 'users', 'user_vehicles', 'parking_spaces'];
            
            if (response.to_server) {
                html += `<div class="mt-2"><strong>To Server:</strong></div>`;
                modelTypes.forEach(model => {
                    if (response.to_server[model]) {
                        const result = response.to_server[model];
                        html += `<small class="d-block">${model.replace('_', ' ')}: ${result.synced || 0} synced, ${result.failed || 0} failed</small>`;
                    }
                });
            }
            
            if (response.from_server) {
                html += `<div class="mt-2"><strong>From Server:</strong></div>`;
                modelTypes.forEach(model => {
                    if (response.from_server[model]) {
                        const result = response.from_server[model];
                        html += `<small class="d-block">${model.replace('_', ' ')}: ${result.received || 0} received</small>`;
                    }
                });
            }
            
            if (response.message) {
                html += `<p class="mt-2 mb-0"><strong>Message:</strong> ${response.message}</p>`;
            }
        } else {
            html += `<h6><i class="ni ni-fat-remove mr-1"></i> Sync Failed</h6>`;
            html += `<p class="mb-0">Error: ${response.error || 'Unknown error'}</p>`;
        }
        
        html += `</div>`;
        $('#syncResults').html(html).show();
    }

    // Add log entry
    function addSyncLog(message, type = 'info') {
        const timestamp = new Date().toLocaleTimeString();
        const icon = type === 'success' ? 'ni-check-bold' : 
                    type === 'error' ? 'ni-fat-remove' : 
                    type === 'warning' ? 'ni-notification-70' : 'ni-info';
        const color = type === 'success' ? 'text-success' : 
                    type === 'error' ? 'text-danger' : 
                    type === 'warning' ? 'text-warning' : 'text-info';
        
        const logEntry = `
            <div class="log-entry d-flex align-items-center ${color}">
                <i class="ni ${icon} mr-2"></i>
                <small class="text-muted">${timestamp}</small>
                <span class="ml-2">${message}</span>
            </div>
        `;
        
        $('#syncLogs').prepend(logEntry);
        
        // Remove oldest log if too many
        if ($('#syncLogs .log-entry').length > 50) {
            $('#syncLogs .log-entry').last().remove();
        }
        
        // Auto-scroll to top
        $('#syncLogs').scrollTop(0);
    }

    // Show notification
    function showNotification(message, type = 'info') {
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 
                          type === 'warning' ? 'alert-warning' : 'alert-info';
        
        const notification = $(`
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `);
        
        $('#notifications').append(notification);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            notification.alert('close');
        }, 5000);
    }

    // Clear sync logs
    window.clearSyncLogs = function() {
        $('#syncLogs').html('<div class="text-muted text-center py-3">No logs yet</div>');
        addSyncLog('Logs cleared manually', 'info');
    };

    // Auto-refresh status every 30 seconds
    setInterval(() => {
        if ($('#tabs-icons-text-7').hasClass('active')) {
            loadSyncStatus();
        }
    }, 30000);

    // Load initial data
    if ($('#tabs-icons-text-7').hasClass('active')) {
        loadSyncStatus();
        loadPendingRecords();
    }
});
</script>
@endpush
<style>
.sync-logs {
    font-family: 'Courier New', monospace;
    font-size: 0.8rem;
}
.log-entry {
    border-bottom: 1px solid #f0f0f0;
    padding: 2px 0;
}
.log-entry:last-child {
    border-bottom: none;
}
#currentSyncStatus h3 {
    color: #fff;
}
.log-entry span {
    font-size: 18px;
}
.btn-group {
    gap: 10px;
}
.btn-group button#forceSyncBtn {
    background: black;
    color: #fff;
}
div#currentSyncStatus span.badge.badge-success {
    color: #fff !important;
}
h2.sync_head_type {
    text-align: left;
    color: #fff;
    font-size: 11px;
    border-bottom: 1px solid  #ccc;
    margin: 13px 0;
    padding-top: 20px;
    padding-bottom: 10px;
}
</style>
