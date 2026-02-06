@extends('layouts.app', ['title' => __('Edit FAQ Category')], ['activePage' => 'faq-categories'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'Edit FAQ Category',
    'icon' => 'fas fa-edit',
    'breadcrumb' => [
        ['text' => 'FAQ Categories', 'route' => 'faq-categories.index'],
        ['text' => 'Edit']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-12 order-xl-1">
            <div class="card shadow">
                <div class="card-header bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Edit FAQ Category</h3>
                        </div>
                        <div class="col-4 text-right">
                            <a href="{{ route('faq-categories.index') }}" class="btn btn-sm btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <form method="post" action="{{ route('faq-categories.update', $faqCategory) }}" autocomplete="off">
                        @csrf
                        @method('PUT')

                        <div class="pl-lg-4">
                            <div class="form-group{{ $errors->has('name') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="input-name">Category Name</label>
                                <input type="text" name="name" id="input-name" class="form-control form-control-alternative{{ $errors->has('name') ? ' is-invalid' : '' }}" placeholder="Enter category name" value="{{ old('name', $faqCategory->name) }}" required autofocus>
                                @if ($errors->has('name'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('name') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="form-group{{ $errors->has('description') ? ' has-danger' : '' }}">
                                <label class="form-control-label" for="input-description">Description</label>
                                <textarea name="description" id="input-description" class="form-control form-control-alternative{{ $errors->has('description') ? ' is-invalid' : '' }}" placeholder="Enter category description" rows="3">{{ old('description', $faqCategory->description) }}</textarea>
                                @if ($errors->has('description'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('description') }}</strong>
                                    </span>
                                @endif
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group{{ $errors->has('sort_order') ? ' has-danger' : '' }}">
                                        <label class="form-control-label" for="input-sort-order">Sort Order</label>
                                        <input type="number" name="sort_order" id="input-sort-order" class="form-control form-control-alternative{{ $errors->has('sort_order') ? ' is-invalid' : '' }}" placeholder="Enter sort order" value="{{ old('sort_order', $faqCategory->sort_order) }}">
                                        @if ($errors->has('sort_order'))
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $errors->first('sort_order') }}</strong>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-control-label">Status</label>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" name="is_active" class="custom-control-input" id="input-is-active" value="1" {{ old('is_active', $faqCategory->is_active) ? 'checked' : '' }}>
                                            <label class="custom-control-label" for="input-is-active">Active Category</label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-success mt-4">
                                    <i class="fas fa-save"></i> Update Category
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection