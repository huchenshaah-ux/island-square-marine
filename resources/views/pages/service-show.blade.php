@extends('layouts.app')

@section('title', $service->title)

@section('meta')
    <meta name="description" content="{{ Str::limit(strip_tags($service->description), 160) }}">
    @if($service->image)
        <meta property="og:image" content="{{ media_url($service->image) }}">
    @endif
@endsection

@section('content')
    <section class="page-header" style="background-image: url('{{ $service->image ? media_url($service->image) : 'https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=1920' }}');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ $service->title }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('services') }}">{{ __('site.nav.services') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ $service->title }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-8">
                    <div class="service-detail-content">
                        @if($service->icon)
                            <div class="service-icon-inline mb-4">
                                <i class="bi {{ $service->icon }} fs-2"></i>
                            </div>
                        @endif
                        <div class="content-body">
                            {!! nl2br(e($service->description)) !!}
                        </div>
                    </div>

                    <div class="service-features mt-5">
                        <h3 class="h4 mb-4">What's Included</h3>
                        <div class="row g-3">
                            @foreach([
                                'Initial consultation and requirements assessment',
                                'Detailed design and engineering drawings',
                                'Premium materials and certified components',
                                'Skilled craftsmanship and quality control',
                                'Sea trials and final inspection',
                                'After-sales support and warranty',
                            ] as $feature)
                                <div class="col-md-6">
                                    <div class="d-flex align-items-start gap-2">
                                        <i class="bi bi-check-circle-fill text-marine mt-1"></i>
                                        <span>{{ $feature }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card sidebar-card border-0 shadow-sm sticky-top" style="top: 100px;">
                        @if($service->image)
                            <img src="{{ media_url($service->image) }}" alt="{{ $service->title }}" class="card-img-top">
                        @endif
                        <div class="card-body p-4">
                            <h5 class="card-title">Interested in this service?</h5>
                            <p class="text-muted small">Request a free quotation and our team will get back to you within 2 business days.</p>
                            <a href="{{ route('quotation') }}" class="btn btn-teak w-100 mb-2">{{ __('site.form.request_quotation') }}</a>
                            <a href="{{ route('contact') }}" class="btn btn-outline-marine w-100">{{ __('site.nav.contact') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding section-alt">
        <div class="container">
            <div class="text-center mb-4">
                <h3 class="section-title">Related Services</h3>
            </div>
            <div class="row g-4">
                @foreach(\App\Models\Service::where('is_active', true)->where('id', '!=', $service->id)->orderBy('sort_order')->take(3)->get() as $related)
                    <div class="col-md-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <img src="{{ $related->image ? media_url($related->image) : 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=400' }}"
                                 alt="{{ $related->title }}"
                                 class="card-img-top">
                            <div class="card-body">
                                <h5 class="card-title">{{ $related->title }}</h5>
                                <a href="{{ route('services.show', $related->slug) }}" class="btn btn-link text-marine p-0">
                                    {{ __('site.featured.view_details') }} <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
