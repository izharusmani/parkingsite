@extends('layouts.app', ['title' => __('FAQ Category Details')], ['activePage' => 'faq-categories'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'FAQ Category Details',
    'icon' => 'fas fa-folder',
    'breadcrumb' => [
        ['text' => 'FAQ Categories', 'route' => 'faq-categories.index'],
        ['text' => 'Details']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col-xl-8 order-xl-1">
            <div class="card shadow">
                <div class="card-header bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Category Information</h3>
                        </div>
                        <div class="col-4 text-right">
                            <a href="{{ route('faq-categories.edit', $faqCategory) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="pl-lg-4">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-control-label">Category Name</label>
                                    <div class="form-control-plaintext">{{ $faqCategory->name }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label">Slug</label>
                                    <div class="form-control-plaintext">
                                        <span class="badge badge-light">{{ $faqCategory->slug }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label">Sort Order</label>
                                    <div class="form-control-plaintext">{{ $faqCategory->sort_order }}</div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label">Status</label>
                                    <div class="form-control-plaintext">
                                        <span class="badge badge-{{ $faqCategory->is_active ? 'success' : 'secondary' }}">
                                            {{ $faqCategory->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label">Total FAQs</label>
                                    <div class="form-control-plaintext">
                                        <span class="badge badge-info">{{ $faqCategory->faqs->count() }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="form-group">
                                    <label class="form-control-label">Description</label>
                                    <div class="form-control-plaintext">
                                        {{ $faqCategory->description ?? 'No description provided.' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label">Created At</label>
                                    <div class="form-control-plaintext">
                                        {{ $faqCategory->created_at->format('M d, Y \a\t h:i A') }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label class="form-control-label">Updated At</label>
                                    <div class="form-control-plaintext">
                                        {{ $faqCategory->updated_at->format('M d, Y \a\t h:i A') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 order-xl-2">
            <div class="card shadow">
                <div class="card-header bg-white border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Related FAQs</h3>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    @if($faqs->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($faqs as $faq)
                                <div class="list-group-item px-0">
                                    <div class="row align-items-center">
                                        <div class="col-auto">
                                            <i class="fas fa-question-circle text-info"></i>
                                        </div>
                                        <div class="col">
                                            <h6 class="mb-0">{{ Str::limit($faq->question, 50) }}</h6>
                                            <small class="text-muted">Created: {{ $faq->created_at->format('M d, Y') }}</small>
                                        </div>
                                        <div class="col-auto">
                                            <a href="{{ route('faq.edit', $faq->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted">
                            <i class="fas fa-question-circle fa-2x mb-3"></i>
                            <p>No FAQs found in this category.</p>
                            <a href="{{ route('faq.create') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Add FAQ
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection