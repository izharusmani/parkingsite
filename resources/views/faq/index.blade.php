@extends('layouts.app', ['title' => __('FAQ Management')], ['activePage' => 'faq'])

@section('content')
@include('layouts.headers.header', [
    'class' => 'info',
    'title' => 'FAQ Management',
    'icon' => 'fas fa-question-circle',
    'breadcrumb' => [
        ['text' => 'FAQs']
    ]
])

<div class="container-fluid mt--7">
    <div class="row">
        <div class="col">
            <div class="card shadow">
                <div class="card-header border-0">
                    <div class="row align-items-center">
                        <div class="col-8">
                            <h3 class="mb-0">Frequently Asked Questions</h3>
                        </div>
                        <div class="col-4 text-right">
                            <a href="{{ route('faq.create') }}" class="btn btn-sm btn-primary">
                                <i class="fas fa-plus"></i> Add FAQ
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">
                                <span>&times;</span>
                            </button>
                        </div>
                    @endif
                </div>

                <div class="table-responsive p-4">
                    <table class="table align-items-center table-flush">
                        <thead class="thead-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Category</th>
                                <th scope="col">Question</th>
                                <th scope="col">Answer</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($faqs as $faq)
                                <tr>
                                    <td scope="row">{{ $loop->iteration }}</td>
                                    <td>
                                        @if($faq->category)
                                            <span class="badge badge-info">{{ $faq->category->name }}</span>
                                        @else
                                            <span class="badge badge-secondary">No Category</span>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($faq->question, 50) }}</td>
                                    <td>{{ Str::limit(strip_tags($faq->answer), 70) }}</td>
                                    <td>{{ $faq->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <a href="{{ route('faq.edit', $faq->id) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('faq.destroy', $faq->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this FAQ?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                            @if($faqs->isEmpty())
                                <tr>
                                    <td colspan="6" class="text-center">No FAQs found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection