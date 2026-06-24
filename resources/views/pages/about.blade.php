@extends('layouts.app')

@section('title', __('site.nav.about'))

@section('meta')
    <meta name="description" content="Learn about Island Square Boat Builders — our history, vision, mission, team, and world-class workshop facilities in the Maldives.">
@endsection

@section('content')
    {{-- Page Header --}}
    <section class="page-header" style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.nav.about') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.about') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    {{-- Company History --}}
    <section class="section-padding">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6 order-lg-2">
                    <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=800"
                         alt="Boat builders at work"
                         class="img-fluid rounded-3 shadow-marine">
                </div>
                <div class="col-lg-6 order-lg-1">
                    <span class="section-label">Our Story</span>
                    <h2 class="section-title">Building Boats for the Maldives Since Day One</h2>
                    <p class="section-text">Island Square Boat Builders was founded with a clear mission: to deliver world-class fiberglass and wooden vessels tailored to the unique demands of Maldivian waters. From humble beginnings in a small workshop, we have grown into one of the region's most trusted shipyards.</p>
                    <p class="section-text">Our skilled craftsmen combine traditional boat-building techniques with modern marine engineering, ensuring every vessel we deliver meets the highest standards of safety, durability, and performance.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Vision & Mission --}}
    <section class="section-padding section-alt">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card card-marine h-100 p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-eye-fill"></i>
                        </div>
                        <h3 class="h4 card-title">Our Vision</h3>
                        <p class="card-text text-muted mb-0">To be the leading boat building shipyard in the Maldives and Indian Ocean region, recognized for exceptional craftsmanship, innovation, and customer satisfaction.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-teak-accent h-100 p-4">
                        <div class="feature-icon mb-3">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h3 class="h4 card-title">Our Mission</h3>
                        <p class="card-text text-muted mb-0">To design and build high-quality custom vessels using premium materials and proven techniques, while providing reliable after-sales support that keeps our clients operating safely at sea.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Team Members --}}
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label">Meet the Team</span>
                <h2 class="section-title">Our Expert Craftsmen</h2>
                <p class="section-text mx-auto" style="max-width: 650px;">Dedicated professionals with decades of combined experience in marine construction and engineering.</p>
            </div>
            <div class="row g-4">
                @forelse($teamMembers as $member)
                    <div class="col-lg-3 col-md-6">
                        <div class="card team-card h-100 border-0 shadow-sm text-center">
                            <div class="team-card-img">
                                <img src="{{ $member->photo ? media_url($member->photo) : 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400' }}"
                                     alt="{{ app()->getLocale() === 'dv' && $member->name_dv ? $member->name_dv : $member->name_en }}"
                                     class="card-img-top">
                            </div>
                            <div class="card-body">
                                <h5 class="card-title mb-1">{{ app()->getLocale() === 'dv' && $member->name_dv ? $member->name_dv : $member->name_en }}</h5>
                                <p class="text-marine small fw-semibold mb-2">{{ app()->getLocale() === 'dv' && $member->role_dv ? $member->role_dv : $member->role_en }}</p>
                                @if($member->bio_en)
                                    <p class="card-text text-muted small">{{ Str::limit(app()->getLocale() === 'dv' && $member->bio_dv ? $member->bio_dv : $member->bio_en, 120) }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    @foreach([
                        ['name' => 'Ahmed Hassan', 'role' => 'Master Shipwright', 'img' => 'photo-1560250097-0b93528c311a'],
                        ['name' => 'Ibrahim Mohamed', 'role' => 'Fiberglass Specialist', 'img' => 'photo-1472099645785-5658abf4ff4e'],
                        ['name' => 'Mohamed Ali', 'role' => 'Marine Engineer', 'img' => 'photo-1519085360753-af0119f7cbe7'],
                        ['name' => 'Aishath Naseem', 'role' => 'Project Manager', 'img' => 'photo-1573496359142-b8d87734a5a2'],
                    ] as $placeholder)
                        <div class="col-lg-3 col-md-6">
                            <div class="card team-card h-100 border-0 shadow-sm text-center">
                                <img src="https://images.unsplash.com/{{ $placeholder['img'] }}?w=400" alt="{{ $placeholder['name'] }}" class="card-img-top">
                                <div class="card-body">
                                    <h5 class="card-title mb-1">{{ $placeholder['name'] }}</h5>
                                    <p class="text-marine small fw-semibold mb-0">{{ $placeholder['role'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- Workshop Facilities --}}
    <section class="section-padding bg-marine-light">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="section-label">Our Facilities</span>
                    <h2 class="section-title">State-of-the-Art Workshop</h2>
                    <p class="section-text">Our modern shipyard spans a fully equipped workshop with dedicated zones for fiberglass lamination, wooden hull construction, painting, and final assembly. We maintain climate-controlled storage for marine-grade materials and operate our own slipway for launch and haul-out services.</p>
                    <ul class="facility-list list-unstyled">
                        <li><i class="bi bi-check-circle-fill text-marine me-2"></i> 2,500 sqm covered workshop area</li>
                        <li><i class="bi bi-check-circle-fill text-marine me-2"></i> Fiberglass lamination bay with ventilation systems</li>
                        <li><i class="bi bi-check-circle-fill text-marine me-2"></i> Traditional wooden boat building loft</li>
                        <li><i class="bi bi-check-circle-fill text-marine me-2"></i> Marine paint booth and finishing area</li>
                        <li><i class="bi bi-check-circle-fill text-marine me-2"></i> On-site slipway and dry dock access</li>
                    </ul>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?w=500" alt="Workshop interior" class="img-fluid rounded-3 shadow-sm">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=500" alt="Boat construction" class="img-fluid rounded-3 shadow-sm mt-4">
                        </div>
                        <div class="col-12">
                            <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800" alt="Shipyard overview" class="img-fluid rounded-3 shadow-sm">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Certifications --}}
    <section class="section-padding">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label">Quality Assurance</span>
                <h2 class="section-title">Certifications & Standards</h2>
            </div>
            <div class="row g-4 justify-content-center">
                @foreach([
                    ['icon' => 'bi-shield-check', 'title' => 'Marine Safety Certified', 'desc' => 'All vessels built to international marine safety standards and Maldivian maritime regulations.'],
                    ['icon' => 'bi-award', 'title' => 'ISO Quality Management', 'desc' => 'Structured quality control processes throughout design, construction, and delivery phases.'],
                    ['icon' => 'bi-patch-check', 'title' => 'Certified Materials', 'desc' => 'Premium fiberglass resins, marine-grade timber, and certified hardware from trusted suppliers.'],
                    ['icon' => 'bi-clipboard2-check', 'title' => 'Inspection & Testing', 'desc' => 'Comprehensive sea trials and structural inspections before every vessel handover.'],
                ] as $cert)
                    <div class="col-lg-3 col-md-6">
                        <div class="card cert-card h-100 text-center p-4 border-0 shadow-sm">
                            <i class="bi {{ $cert['icon'] }} fs-1 text-marine mb-3"></i>
                            <h5>{{ $cert['title'] }}</h5>
                            <p class="text-muted small mb-0">{{ $cert['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
