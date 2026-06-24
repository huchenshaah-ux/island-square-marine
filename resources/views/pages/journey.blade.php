@extends('layouts.app')

@section('title', __('site.nav.journey'))

@section('meta')
    <meta name="description" content="Explore the history and milestones of Island Square Boat Builders — our journey from a small workshop to a leading Maldivian shipyard.">
@endsection

@section('content')
    <section class="page-header" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.nav.journey') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.journey') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding timeline-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-label">Our History</span>
                <h2 class="section-title">Milestones Along the Way</h2>
                <p class="section-text mx-auto" style="max-width: 650px;">From our first wooden dhoni to delivering custom fiberglass vessels across the atolls — every step has shaped who we are today.</p>
            </div>

            <div class="timeline">
                @forelse($events as $index => $event)
                    <div class="timeline-item {{ $index % 2 === 0 ? 'timeline-left' : 'timeline-right' }}">
                        <div class="timeline-marker">
                            <span class="timeline-year">{{ $event->year }}</span>
                        </div>
                        <div class="timeline-card card border-0 shadow-sm">
                            @if($event->image)
                                <img src="{{ media_url($event->image) }}" alt="{{ app()->getLocale() === 'dv' && $event->title_dv ? $event->title_dv : $event->title_en }}" class="card-img-top">
                            @endif
                            <div class="card-body p-4">
                                <h5 class="card-title">{{ app()->getLocale() === 'dv' && $event->title_dv ? $event->title_dv : $event->title_en }}</h5>
                                <p class="card-text text-muted mb-0">{{ app()->getLocale() === 'dv' && $event->description_dv ? $event->description_dv : $event->description_en }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    @php
                        $placeholderEvents = [
                            ['year' => '2010', 'title' => 'Company Founded', 'desc' => 'Island Square Boat Builders established with a small workshop and a team of five skilled craftsmen.', 'img' => 'photo-1581092160562-40aa08e78837'],
                            ['year' => '2013', 'title' => 'First Fiberglass Vessel', 'desc' => 'Delivered our first custom fiberglass dive boat to a resort in North Malé Atoll.', 'img' => 'photo-1569263979104-865ab7d5ad09'],
                            ['year' => '2016', 'title' => 'Workshop Expansion', 'desc' => 'Expanded facilities to include a dedicated fiberglass lamination bay and paint booth.', 'img' => 'photo-1581091226825-a6a2a5aee158'],
                            ['year' => '2019', 'title' => '50th Vessel Delivered', 'desc' => 'Reached the milestone of 50 completed vessels serving operators across the Maldives.', 'img' => 'photo-1544551763-46a013bb70d5'],
                            ['year' => '2022', 'title' => 'Regional Recognition', 'desc' => 'Recognized as a leading shipyard for custom passenger and dive boat construction in the Indian Ocean.', 'img' => 'photo-1567899378494-47b22a2ae96a'],
                            ['year' => '2025', 'title' => 'Looking Ahead', 'desc' => 'Continuing to innovate with sustainable materials and advanced marine engineering for the next generation of vessels.', 'img' => 'photo-1544551763-77ef1d7cfcf9'],
                        ];
                    @endphp
                    @foreach($placeholderEvents as $index => $event)
                        <div class="timeline-item {{ $index % 2 === 0 ? 'timeline-left' : 'timeline-right' }}">
                            <div class="timeline-marker">
                                <span class="timeline-year">{{ $event['year'] }}</span>
                            </div>
                            <div class="timeline-card card border-0 shadow-sm">
                                <img src="https://images.unsplash.com/{{ $event['img'] }}?w=600" alt="{{ $event['title'] }}" class="card-img-top">
                                <div class="card-body p-4">
                                    <h5 class="card-title">{{ $event['title'] }}</h5>
                                    <p class="card-text text-muted mb-0">{{ $event['desc'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>
@endsection
