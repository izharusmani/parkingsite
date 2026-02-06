@extends('layouts.app', ['title' => __('Website Content')],['activePage' => 'website_content'])
@section('content')
@include('layouts.headers.header',
array(
'class'=>'primary',
'title'=>"Website Content",'description'=>'',
'icon'=>'fas fa-home',
'breadcrumb'=>array([

'text'=>'Website Content'
])))

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">

            <form method="post" autocomplete="off" action="{{ route('webcontent.update',$webcontent) }}" enctype="multipart/form-data">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <button type="submit" class="btn btn-sm btn-primary">{{ __('Update') }}</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        @csrf
                        @method('PUT')
                        <div class="pl-lg-4">
                            <div class="form-group{{ $errors->has('about_us') ? ' has-danger' : '' }}">

                                <label class="form-control-label" for="name">{{ __('About us')}}</label>
                                <textarea name="about_us" id="about_us" class="form-control form-control-alternative{{ $errors->has('about_us') ? ' is-invalid' : '' }}" rows="10" placeholder="Write a Website Content ...">{!! $webcontent->about_us !!}</textarea>

                                @if ($errors->has('description'))
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $errors->first('description') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="pl-lg-4">
                            <div class="form-group{{ $errors->has('pp') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="name">{{ __('Privacy Policy')}}</label>
                                <textarea name="pp" id="pp" class="form-control form-control-alternative{{ $errors->has('pp') ? ' is-invalid' : '' }}" rows="10" placeholder="Write a Privacy Policy Content ...">{!! $webcontent->pp !!}</textarea>
                                @if ($errors->has('pp'))
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $errors->first('pp') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                        <div class="pl-lg-4">
                            <div class="form-group{{ $errors->has('terms_condition') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="name">{{ __('Terms & Conditions')}}</label>
                                <textarea name="terms_condition" id="terms_condition" class="form-control form-control-alternative{{ $errors->has('terms_condition') ? ' is-invalid' : '' }}" rows="10" placeholder="Write a Terms & Conditions Content ...">{!! $webcontent->terms_condition !!}</textarea>
                                @if ($errors->has('terms_condition'))
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $errors->first('terms_condition') }}</strong>
                                </span>
                                @endif
                            </div>
                        </div>

                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection