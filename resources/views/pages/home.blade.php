@extends('layouts.app')

@php
    $categories = \App\Models\Project::categories();
@endphp

@section('title', __('site.nav.home'))

@section('content')
    {{-- Hero Section --}}
    <section class="hero-section" style="background-image: url('https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920');">
        <div class="hero-overlay"></div>
        <div class="container hero-content">
            <div class="row justify-content-center">
                <div class="col-lg-9 text-center">
                    <h1 class="hero-title animate-fade-up">{{ __('site.hero.title') }}</h1>
                    <p class="hero-subtitle animate-fade-up delay-1">{{ __('site.hero.subtitle') }}</p>
                    <div class="hero-actions animate-fade-up delay-2">
                        <a href="{{ route('quotation') }}" class="btn btn-teak btn-lg me-2 mb-2">{{ __('site.hero.cta_quote') }}</a>
                        <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg mb-2">{{ __('site.hero.cta_contact') }}</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Intro Section --}}
    <section class="section-padding section-alt">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800"
                         alt="Boat building workshop"
                         class="img-fluid rounded-3 shadow-marine">
                </div>
                <div class="col-lg-6">
                    <span class="section-label">Island Square Boat Builders</span>
                    <h2 class="section-title">{{ __('site.intro.title') }}</h2>
                    <p class="section-text">{{ __('site.intro.text') }}</p>
                    <a href="{{ route('about') }}" class="btn btn-marine">{{ __('site.nav.about') }} <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="section-padding bg-marine-light">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label">Excellence at Sea</span>
                <h2 class="section-title">{{ __('site.why.title') }}</h2>
            </div>
            <div class="row g-4">
                @php
                    $whyItems = [
                        ['icon' => 'bi-people-fill', 'title' => __('site.why.builders'), 'desc' => __('site.why.builders_desc')],
                        ['icon' => 'bi-gem', 'title' => __('site.why.materials'), 'desc' => __('site.why.materials_desc')],
                        ['icon' => 'bi-pencil-ruler', 'title' => __('site.why.designs'), 'desc' => __('site.why.designs_desc')],
                        ['icon' => 'bi-headset', 'title' => __('site.why.support'), 'desc' => __('site.why.support_desc')],
                        ['icon' => 'bi-clock-history', 'title' => __('site.why.delivery'), 'desc' => __('site.why.delivery_desc')],
                    ];
                @endphp
                @foreach($whyItems as $item)
                    <div class="col-lg-4 col-md-6">
                        <div class="card card-marine h-100 text-center p-4">
                            <div class="feature-icon mx-auto mb-3">
                                <i class="bi {{ $item['icon'] }}"></i>
                            </div>
                            <h5 class="card-title">{{ $item['title'] }}</h5>
                            <p class="card-text text-muted mb-0">{{ $item['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Projects --}}
    <section class="section-padding">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end mb-5 gap-3">
                <div>
                    <span class="section-label">Our Portfolio</span>
                    <h2 class="section-title mb-0">{{ __('site.featured.title') }}</h2>
                </div>
                <a href="{{ route('projects') }}" class="btn btn-outline-marine">{{ __('site.featured.view_all') }} <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
            <div class="row g-4">
                @forelse($featuredProjects as $project)
                    <div class="col-lg-4 col-md-6">
                        <div class="card project-card h-100 border-0 shadow-sm">
                            <div class="project-card-img">
                                <img src="{{ $project->image ? media_url($project->image) : 'https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=600' }}"
                                     alt="{{ $project->title }}"
                                     class="card-img-top">
                                <span class="project-category-badge">{{ $categories[$project->category] ?? ucfirst($project->category) }}</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $project->title }}</h5>
                                <p class="card-text text-muted">{{ Str::limit($project->description, 100) }}</p>
                                <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-link text-marine p-0">
                                    {{ __('site.featured.view_details') }} <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    @for($i = 0; $i < 3; $i++)
                        <div class="col-lg-4 col-md-6">
                            <div class="card project-card h-100 border-0 shadow-sm">
                                <img src="https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=600&sig={{ $i }}"
                                     alt="Featured project"
                                     class="card-img-top">
                                <div class="card-body">
                                    <h5 class="card-title">Custom Vessel Project</h5>
                                    <p class="card-text text-muted">Professional boat building craftsmanship for Maldivian waters.</p>
                                </div>
                            </div>
                        </div>
                    @endfor
                @endforelse
            </div>
        </div>
    </section>

    {{-- Testimonials Carousel --}}
    <section class="section-padding section-testimonials bg-marine">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label text-teak">Client Reviews</span>
                <h2 class="section-title text-white">{{ __('site.testimonials.title') }}</h2>
            </div>
            <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    @forelse($testimonials as $index => $testimonial)
                        <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="testimonial-card mx-auto text-center">
                                <div class="testimonial-stars mb-3">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="bi bi-star{{ $s <= $testimonial->rating ? '-fill' : '' }} text-teak"></i>
                                    @endfor
                                </div>
                                <blockquote class="testimonial-quote">"{{ $testimonial->content }}"</blockquote>
                                <div class="testimonial-author mt-4">
                                    @if($testimonial->photo)
                                        <img src="{{ media_url($testimonial->photo) }}" alt="{{ $testimonial->name }}" class="testimonial-avatar">
                                    @else
                                        <div class="testimonial-avatar-placeholder"><i class="bi bi-person-fill"></i></div>
                                    @endif
                                    <div>
                                        <strong class="text-white d-block">{{ $testimonial->name }}</strong>
                                        @if($testimonial->company)
                                            <span class="text-teak-light">{{ $testimonial->company }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="carousel-item active">
                            <div class="testimonial-card mx-auto text-center">
                                <div class="testimonial-stars mb-3">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="bi bi-star-fill text-teak"></i>
                                    @endfor
                                </div>
                                <blockquote class="testimonial-quote">"Island Square delivered our dive boat on schedule with exceptional build quality. Highly recommended for any marine project in the Maldives."</blockquote>
                                <div class="testimonial-author mt-4">
                                    <div class="testimonial-avatar-placeholder"><i class="bi bi-person-fill"></i></div>
                                    <div>
                                        <strong class="text-white d-block">Resort Operations Manager</strong>
                                        <span class="text-teak-light">North Malé Atoll</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>
                @if($testimonials->count() > 1)
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                @endif
            </div>
        </div>
    </section>

    {{-- CTA Banner --}}
    <section class="section-padding section-cta">
        <div class="container text-center">
            <h2 class="section-title text-white mb-3">Ready to Build Your Next Vessel?</h2>
            <p class="text-white-50 mb-4 mx-auto" style="max-width: 600px;">Get a detailed quotation for your custom boat project. Our team will respond within 2 business days.</p>
            <a href="{{ route('quotation') }}" class="btn btn-teak btn-lg">{{ __('site.form.request_quotation') }}</a>
        </div>
    </section>
@endsection
