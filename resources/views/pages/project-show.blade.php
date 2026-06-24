@extends('layouts.app')

@section('title', $project->title)

@section('meta')
    <meta name="description" content="{{ Str::limit(strip_tags($project->description), 160) }}">
    @if($project->image)
        <meta property="og:image" content="{{ media_url($project->image) }}">
    @endif
@endsection

@section('content')
    @php
        $categories = \App\Models\Project::categories();
    @endphp

    <section class="page-header" style="background-image: url('{{ $project->image ? media_url($project->image) : 'https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920' }}');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <span class="badge bg-teak mb-2">{{ $categories[$project->category] ?? ucfirst($project->category) }}</span>
            <h1 class="page-header-title">{{ $project->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('projects') }}">{{ __('site.nav.projects') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $project->title }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="project-detail-content mb-5">
                        <div class="content-body">
                            {!! nl2br(e($project->description)) !!}
                        </div>
                        @if($project->completed_at)
                            <p class="text-muted mt-3"><i class="bi bi-calendar-check me-1"></i> Completed: {{ $project->completed_at->format('F Y') }}</p>
                        @endif
                    </div>

                    {{-- Gallery --}}
                    @if($project->gallery && count($project->gallery) > 0)
                        <div class="project-gallery mb-5">
                            <h3 class="h4 mb-4">Project Gallery</h3>
                            <div class="row g-3">
                                @foreach($project->gallery as $image)
                                    <div class="col-md-4">
                                        <a href="{{ media_url($image) }}" target="_blank" rel="noopener">
                                            <img src="{{ media_url($image) }}" alt="{{ $project->title }} gallery" class="img-fluid rounded-3 shadow-sm gallery-thumb">
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Before / After Comparison --}}
                    @if($project->before_image || $project->after_image)
                        <div class="before-after-section mb-5">
                            <h3 class="h4 mb-4">Before & After</h3>
                            <div class="row g-4">
                                @if($project->before_image)
                                    <div class="col-md-6">
                                        <div class="comparison-card">
                                            <span class="comparison-label">Before</span>
                                            <img src="{{ media_url($project->before_image) }}" alt="Before" class="img-fluid rounded-3">
                                        </div>
                                    </div>
                                @endif
                                @if($project->after_image)
                                    <div class="col-md-6">
                                        <div class="comparison-card">
                                            <span class="comparison-label comparison-label-after">After</span>
                                            <img src="{{ media_url($project->after_image) }}" alt="After" class="img-fluid rounded-3">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="before-after-section mb-5">
                            <h3 class="h4 mb-4">Transformation</h3>
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="comparison-card">
                                        <span class="comparison-label">Before</span>
                                        <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=600" alt="Before renovation" class="img-fluid rounded-3">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="comparison-card">
                                        <span class="comparison-label comparison-label-after">After</span>
                                        <img src="https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=600" alt="After renovation" class="img-fluid rounded-3">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="col-lg-4">
                    {{-- Specifications --}}
                    <div class="card sidebar-card border-0 shadow-sm mb-4">
                        <div class="card-header bg-marine text-white">
                            <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Specifications</h5>
                        </div>
                        <div class="card-body p-0">
                            @if($project->specifications && count($project->specifications) > 0)
                                <ul class="list-group list-group-flush spec-list">
                                    @foreach($project->specifications as $key => $value)
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span class="text-muted">{{ is_string($key) ? ucfirst(str_replace('_', ' ', $key)) : 'Spec' }}</span>
                                            <strong>{{ is_array($value) ? json_encode($value) : $value }}</strong>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <ul class="list-group list-group-flush spec-list">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="text-muted">Category</span>
                                        <strong>{{ $categories[$project->category] ?? ucfirst($project->category) }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="text-muted">Material</span>
                                        <strong>{{ in_array($project->category, ['wooden']) ? 'Wood' : 'Fiberglass' }}</strong>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span class="text-muted">Status</span>
                                        <strong class="text-success">Completed</strong>
                                    </li>
                                </ul>
                            @endif
                        </div>
                    </div>

                    <div class="card sidebar-card border-0 shadow-sm">
                        <div class="card-body p-4 text-center">
                            <h5 class="card-title">Start Your Project</h5>
                            <p class="text-muted small">Interested in a similar build? Request a quotation today.</p>
                            <a href="{{ route('quotation') }}" class="btn btn-teak w-100 mb-2">{{ __('site.form.request_quotation') }}</a>
                            <a href="{{ route('projects') }}" class="btn btn-outline-marine w-100">{{ __('site.featured.view_all') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
