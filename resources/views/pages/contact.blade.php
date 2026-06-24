@extends('layouts.app')

@section('title', __('site.nav.contact'))

@section('meta')
    <meta name="description" content="Contact Island Square Boat Builders — visit our shipyard, call us, or send a message about your boat building project.">
@endsection

@section('content')
    <section class="page-header" style="background-image: url('https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.nav.contact') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.contact') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row g-5">
                {{-- Contact Info --}}
                <div class="col-lg-5">
                    <span class="section-label">Get in Touch</span>
                    <h2 class="section-title">We'd Love to Hear From You</h2>
                    <p class="section-text">Whether you're planning a new build, need repairs, or have questions about our services — our team is ready to help.</p>

                    <div class="contact-info-list mt-4">
                        <div class="contact-info-item d-flex gap-3 mb-4">
                            <div class="contact-info-icon"><i class="bi bi-geo-alt-fill"></i></div>
                            <div>
                                <h6 class="mb-1">Address</h6>
                                <p class="text-muted mb-0">{{ env('COMPANY_ADDRESS', 'Industrial Zone, Malé, Maldives') }}</p>
                            </div>
                        </div>
                        <div class="contact-info-item d-flex gap-3 mb-4">
                            <div class="contact-info-icon"><i class="bi bi-telephone-fill"></i></div>
                            <div>
                                <h6 class="mb-1">Phone</h6>
                                <p class="mb-0"><a href="tel:{{ env('COMPANY_PHONE', '+960 000 0000') }}">{{ env('COMPANY_PHONE', '+960 000 0000') }}</a></p>
                            </div>
                        </div>
                        <div class="contact-info-item d-flex gap-3 mb-4">
                            <div class="contact-info-icon"><i class="bi bi-envelope-fill"></i></div>
                            <div>
                                <h6 class="mb-1">Email</h6>
                                <p class="mb-0"><a href="mailto:{{ env('COMPANY_EMAIL', 'info@islandsquareboats.mv') }}">{{ env('COMPANY_EMAIL', 'info@islandsquareboats.mv') }}</a></p>
                            </div>
                        </div>
                        <div class="contact-info-item d-flex gap-3 mb-4">
                            <div class="contact-info-icon"><i class="bi bi-clock-fill"></i></div>
                            <div>
                                <h6 class="mb-1">Business Hours</h6>
                                <p class="text-muted mb-0">{{ env('COMPANY_HOURS', 'Sunday - Thursday: 8:00 AM - 5:00 PM') }}</p>
                            </div>
                        </div>
                        @if(env('WHATSAPP_NUMBER'))
                            <div class="contact-info-item d-flex gap-3">
                                <div class="contact-info-icon"><i class="bi bi-whatsapp"></i></div>
                                <div>
                                    <h6 class="mb-1">WhatsApp</h6>
                                    <p class="mb-0">
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', env('WHATSAPP_NUMBER')) }}" target="_blank" rel="noopener">
                                            Chat with us on WhatsApp
                                        </a>
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Contact Form --}}
                <div class="col-lg-7">
                    <div class="card form-card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <h4 class="mb-4">Send Us a Message</h4>

                            @if(session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('contact.store') }}" method="POST">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Your Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="subject" class="form-label">Subject <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('subject') is-invalid @enderror" id="subject" name="subject" value="{{ old('subject') }}" required>
                                        @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="message" class="form-label">Message <span class="text-danger">*</span></label>
                                        <textarea class="form-control @error('message') is-invalid @enderror" id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-teak btn-lg">
                                            <i class="bi bi-send-fill me-2"></i>{{ __('site.form.send_message') }}
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Google Maps --}}
    <section class="map-section">
        <iframe
            src="https://maps.google.com/maps?q=Mal%C3%A9%2C%20Maldives&t=&z=13&ie=UTF8&iwloc=&output=embed"
            width="100%"
            height="450"
            style="border:0;"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="Island Square Boat Builders Location">
        </iframe>
    </section>
@endsection
