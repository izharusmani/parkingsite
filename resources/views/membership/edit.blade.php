@extends('layouts.app', ['title' => __('Membership')],['activePage' => 'membership'])
@section('content')
     @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"Membership",'description'=>'',
          'icon'=>'fas fa-home',
          'breadcrumb'=>array([
            'text'=>'Membership'
],['text'=>'Edit details'])))
  

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-12 text-right">
                                <a href="{{ route('membership.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('membership.update', $membership) }}" autocomplete="off" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                                <div class="row pl-lg-4">
                                    <div class="col-6">
                                        <div class="form-group{{ $errors->has('membership_name') ? ' has-danger' : '' }}">
                                            <label class="form-control-label" for="input-name">{{ __('Membership Name') }}</label>
                                            <input type="text" name="membership_name" id="input-name" class="form-control form-control-alternative{{ $errors->has('membership_name') ? ' is-invalid' : '' }}" placeholder="{{ __('Membership') }}" value="{{ old('membership_name',$membership->membership_name) }}"  autofocus required>
    
                                            @if ($errors->has('membership_name'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('membership_name') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="form-group{{ $errors->has('max_space_limit') ? ' has-danger' : '' }}">
                                            <label class="form-control-label" for="input-name">{{ __('Max Space Limit') }}</label>
                                            <input type="text" name="max_space_limit" id="input-name" class="form-control form-control-alternative{{ $errors->has('max_space_limit') ? ' is-invalid' : '' }}" placeholder="{{ __('Max Space Limit') }}" value="{{ old('max_space_limit',$membership->max_space_limit) }}"  autofocus required>
    
                                            @if ($errors->has('max_space_limit'))
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $errors->first('max_space_limit') }}</strong>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="pl-lg-4">
                                    <div class="form-group">
                                        <label class="form-control-label" for="input-name">{{ __('Status') }}</label>
                                        <select name="status" class="form-control form-control-alternative">
                                            <option value="1" {{ $membership->status == 1 ? 'selected' : '' }}>{{ __('Active') }}</option>
                                            <option value="0" {{ $membership->status == 0 ? 'selected' : '' }}>{{ __('De-Active') }}</option>
                                        </select>

                                        @if ($errors->has('status'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('status') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="pl-lg-4">
                                    <div class="form-group">
                                        <label class="col-form-label">{{__('Membership plan validity and price')}}</label>
                                        @foreach ($membership->plan as $plan)
                                            <div class="registrations-info mt-3">
                                                <div class="row form-row reg-cont">
                                                    <div class="col-12 col-md-5 form-group">
                                                        <label class="col-form-group">{{__('Month')}}</label>
                                                        <input type="number" min="1" name="month[]" value="{{ $plan->month }}" required class="form-control">
                                                    </div>
                                                    <div class="col-12 col-md-5 form-group">
                                                        <label>{{__('price')}}</label>
                                                        <input type="number" min="1" name="price[]" value="{{ $plan->price }}" required class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                        <div class="add-more">
                                            <a href="javascript:void(0);" class="add-reg"><i class="fa fa-plus-circle"></i>{{__(' Add More')}}</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="text-center">
                                    <button type="submit" class="btn btn-primary mt-4 rtl_btn">{{ __('Save') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')

<script>
    $(".registrations-info").on('click','.trash', function () {
        $(this).closest('.reg-cont').remove();
        return false;
    });

    $(".add-reg").on('click', function () {
        var regcontent = '<div class="row form-row reg-cont">' +
            '<div class="col-12 col-md-5">' +
                '<div class="form-group">' +
                    '<label>Month</label>' +
                    '<input type="number" name="month[]" required class="form-control">' +
                '</div>' +
            '</div>' +
            '<div class="col-12 col-md-5">' +
                '<div class="form-group">' +
                    '<label>Price</label>' +
                    '<input type="number" name="price[]" required class="form-control">' +
                '</div>' +
            '</div>' +
            '<div class="col-12 col-md-2">' +
                '<label class="d-md-block d-sm-none d-none">&nbsp;</label>' +
                '<a href="javascript:void(0)" class="btn btn-danger trash"><i class="far fa-trash-alt"></i></a>' +
            '</div>' +
        '</div>';
    
        $(".registrations-info").append(regcontent);
        return false;
    });
</script>
@endpush