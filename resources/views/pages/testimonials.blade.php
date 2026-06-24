@extends('layouts.app')

@section('title', __('site.nav.testimonials'))

@section('meta')
    <meta name="description" content="Read client reviews and testimonials for Island Square Boat Builders — trusted shipyard in the Maldives.">
@endsection

@section('content')
    <section class="page-header" style="background-image: url('https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.testimonials.title') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.testimonials') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label">Client Reviews</span>
                <h2 class="section-title">{{ __('site.testimonials.title') }}</h2>
                <p class="section-text mx-auto" style="max-width: 650px;">Hear from resort operators, dive centers, and fishing fleets who trust Island Square for their vessel needs.</p>
            </div>

            <div class="row g-4">
                @forelse($testimonials as $testimonial)
                    <div class="col-lg-4 col-md-6">
                        <div class="card testimonial-grid-card h-100 border-0 shadow-sm p-4">
                            <div class="testimonial-stars mb-3">
                                @for($s = 1; $s <= 5; $s++)
                                    <i class="bi bi-star{{ $s <= $testimonial->rating ? '-fill' : '' }} text-teak"></i>
                                @endfor
                            </div>
                            <blockquote class="testimonial-text mb-4">"{{ $testimonial->content }}"</blockquote>
                            <div class="d-flex align-items-center gap-3 mt-auto">
                                @if($testimonial->photo)
                                    <img src="{{ media_url($testimonial->photo) }}"
                                         alt="{{ $testimonial->name }}"
                                         class="testimonial-avatar-sm">
                                @else
                                    <div class="testimonial-avatar-sm-placeholder">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                @endif
                                <div>
                                    <strong class="d-block">{{ $testimonial->name }}</strong>
                                    @if($testimonial->company)
                                        <span class="text-muted small">{{ $testimonial->company }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    @foreach([
                        ['name' => 'Ahmed Rasheed', 'company' => 'Paradise Dive Centre', 'rating' => 5, 'text' => 'Island Square built our custom dive boat exactly to spec. The quality of fiberglass work is outstanding and they delivered on schedule.'],
                        ['name' => 'Fathimath Shareef', 'company' => 'Coral Island Resort', 'rating' => 5, 'text' => 'We\'ve used Island Square for two passenger ferry builds. Professional team, excellent communication, and vessels that perform beautifully in our atoll.'],
                        ['name' => 'Hussain Moosa', 'company' => 'Blue Horizon Fishing', 'rating' => 4, 'text' => 'Great experience from design to delivery. Our fishing vessel handles rough seas well and the wooden finish is top quality craftsmanship.'],
                        ['name' => 'Ibrahim Waheed', 'company' => 'Atoll Transport Services', 'rating' => 5, 'text' => 'Reliable shipyard with fair pricing. They refitted our entire fleet and the after-sales support has been excellent.'],
                        ['name' => 'Aminath Zoona', 'company' => 'Sunset Cruises MV', 'rating' => 5, 'text' => 'The team understood our leisure craft requirements perfectly. Beautiful design and solid construction — our guests love the new boat.'],
                        ['name' => 'Mohamed Naeem', 'company' => 'Industrial Marine Ltd', 'rating' => 5, 'text' => 'Professional workshop with skilled craftsmen. Island Square handled our workboat project with precision and attention to detail.'],
                    ] as $placeholder)
                        <div class="col-lg-4 col-md-6">
                            <div class="card testimonial-grid-card h-100 border-0 shadow-sm p-4">
                                <div class="testimonial-stars mb-3">
                                    @for($s = 1; $s <= 5; $s++)
                                        <i class="bi bi-star{{ $s <= $placeholder['rating'] ? '-fill' : '' }} text-teak"></i>
                                    @endfor
                                </div>
                                <blockquote class="testimonial-text mb-4">"{{ $placeholder['text'] }}"</blockquote>
                                <div class="d-flex align-items-center gap-3 mt-auto">
                                    <div class="testimonial-avatar-sm-placeholder"><i class="bi bi-person-fill"></i></div>
                                    <div>
                                        <strong class="d-block">{{ $placeholder['name'] }}</strong>
                                        <span class="text-muted small">{{ $placeholder['company'] }}</span>
                                    </div>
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
            <h2 class="section-title text-white mb-3">Join Our Satisfied Clients</h2>
            <p class="text-white-50 mb-4">Start your boat building project with the Maldives' trusted shipyard.</p>
            <a href="{{ route('quotation') }}" class="btn btn-teak btn-lg">{{ __('site.form.request_quotation') }}</a>
        </div>
    </section>
@endsection
