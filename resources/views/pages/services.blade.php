@extends('layouts.app')

@section('title', __('site.nav.services'))

@section('meta')
    <meta name="description" content="Explore our comprehensive boat building services — fiberglass construction, wooden boats, repairs, refits, and custom design in the Maldives.">
@endsection

@section('content')
    <section class="page-header" style="background-image: url('https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.nav.services') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.services') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label">What We Offer</span>
                <h2 class="section-title">Complete Marine Solutions</h2>
                <p class="section-text mx-auto" style="max-width: 700px;">From new vessel construction to repairs and refits, Island Square Boat Builders provides end-to-end services for operators across the Maldives.</p>
            </div>

            <div class="row g-4">
                @forelse($services as $service)
                    <div class="col-lg-4 col-md-6">
                        <div class="card service-card h-100 border-0 shadow-sm">
                            <div class="service-card-img">
                                <img src="{{ $service->image ? media_url($service->image) : 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=600' }}"
                                     alt="{{ $service->title }}"
                                     class="card-img-top">
                                <div class="service-icon">
                                    <i class="bi {{ $service->icon ?? 'bi-tools' }}"></i>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <h5 class="card-title">{{ $service->title }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($service->description, 150) }}</p>
                                <a href="{{ route('services.show', $service->slug) }}" class="btn btn-outline-marine btn-sm">
                                    {{ __('site.featured.view_details') }} <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    @php
                        $placeholderServices = [
                            ['icon' => 'bi-layers-fill', 'title' => 'Fiberglass Boat Construction', 'desc' => 'Custom fiberglass hull design and construction for dive boats, ferries, and leisure craft.', 'img' => 'photo-1569263979104-865ab7d5ad09'],
                            ['icon' => 'bi-tree-fill', 'title' => 'Wooden Boat Building', 'desc' => 'Traditional and modern wooden vessel construction using premium marine-grade timber.', 'img' => 'photo-1544551763-46a013bb70d5'],
                            ['icon' => 'bi-wrench-adjustable', 'title' => 'Repairs & Refits', 'desc' => 'Structural repairs, hull restoration, and complete vessel refit services.', 'img' => 'photo-1581092160562-40aa08e78837'],
                            ['icon' => 'bi-pencil-ruler', 'title' => 'Custom Design', 'desc' => 'Naval architecture and custom design tailored to your operational requirements.', 'img' => 'photo-1581091226825-a6a2a5aee158'],
                            ['icon' => 'bi-gear-fill', 'title' => 'Engine Installation', 'desc' => 'Outboard and inboard engine fitting, propulsion systems, and electrical work.', 'img' => 'photo-1567899378494-47b22a2ae96a'],
                            ['icon' => 'bi-shield-check', 'title' => 'Maintenance Plans', 'desc' => 'Scheduled maintenance programs to keep your fleet operating at peak performance.', 'img' => 'photo-1544551763-77ef1d7cfcf9'],
                        ];
                    @endphp
                    @foreach($placeholderServices as $ps)
                        <div class="col-lg-4 col-md-6">
                            <div class="card service-card h-100 border-0 shadow-sm">
                                <img src="https://images.unsplash.com/{{ $ps['img'] }}?w=600" alt="{{ $ps['title'] }}" class="card-img-top">
                                <div class="card-body p-4">
                                    <div class="service-icon-inline mb-3"><i class="bi {{ $ps['icon'] }}"></i></div>
                                    <h5 class="card-title">{{ $ps['title'] }}</h5>
                                    <p class="card-text text-muted">{{ $ps['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    <section class="section-padding section-cta">
        <div class="container text-center">
            <h2 class="section-title text-white mb-3">Need a Custom Solution?</h2>
            <p class="text-white-50 mb-4">Tell us about your project and we'll provide a detailed quotation.</p>
            <a href="{{ route('quotation') }}" class="btn btn-teak btn-lg">{{ __('site.form.request_quotation') }}</a>
        </div>
    </section>
@endsection
