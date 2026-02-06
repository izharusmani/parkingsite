@extends('layouts.app', ['title' => __('FAQ')],['activePage' => 'faq'])

@section('content')
     @include('layouts.headers.header',
      array(
          'class'=>'info',
          'title'=>"FAQ",'description'=>'',
          'icon'=>'fas fa-home',
          'breadcrumb'=>array([
            'text'=>'FAQ'
],['text'=>'Edit FAQ'])))
  

    <div class="container-fluid mt--7">
        <div class="row">
            <div class="col-xl-12 order-xl-1">
                <div class="card bg-secondary shadow">
                    <div class="card-header bg-white border-0">
                        <div class="row align-items-center">
                            <div class="col-8">
                                <h3 class="mb-0">{{ __('Edit FAQ') }}</h3>
                            </div>
                            <div class="col-4 text-right">
                                <a href="{{ route('faq.index') }}" class="btn btn-sm btn-primary">{{ __('Back to list') }}</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('faq.update', $faq) }}" autocomplete="off">
                            @csrf
                            @method('PUT')
                            
                            {{-- In your faq/edit.blade.php --}}
                            <div class="form-group{{ $errors->has('faq_category_id') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="faq_category_id">{{ __('Category') }} <span class="text-danger">*</span></label>
                                <select name="faq_category_id" id="faq_category_id" class="form-control form-control-alternative{{ $errors->has('faq_category_id') ? ' is-invalid' : '' }}" required>
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('faq_category_id', $faq->faq_category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->has('faq_category_id'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('faq_category_id') }}</strong>
                                    </span>
                                @endif
                            </div>
                            
                            <div class="form-group{{ $errors->has('question') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="question">{{ __('Question') }} <span class="text-danger">*</span></label>
                                <input type="text" name="question" id="question" class="form-control form-control-alternative{{ $errors->has('question') ? ' is-invalid' : '' }}" value="{{ old('question', $faq->question) }}" required autofocus>

                                @if ($errors->has('question'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('question') }}</strong>
                                    </span>
                                @endif
                            </div>
                            
                            <div class="form-group{{ $errors->has('answer') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="answer">{{ __('Answer') }} <span class="text-danger">*</span></label>                            
                                <textarea name="answer" id="answer" cols="30" rows="7" class="form-control form-control-alternative{{ $errors->has('answer') ? ' is-invalid' : '' }}" required>{{ old('answer', $faq->answer) }}</textarea>
                                @if ($errors->has('answer'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('answer') }}</strong>
                                    </span>
                                @endif
                            </div>
                           
                            <div class="text-center">
                                <button type="submit" class="btn btn-success mt-4">
                                    <i class="fas fa-save"></i> {{ __('Update FAQ') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection