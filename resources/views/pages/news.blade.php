@extends('layouts.app')

@section('title', __('site.nav.news'))

@section('meta')
    <meta name="description" content="Latest news and updates from Island Square Boat Builders — project completions, shipyard updates, and marine industry insights.">
@endsection

@section('content')
    <section class="page-header" style="background-image: url('https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.nav.news') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.news') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row g-4">
                @forelse($posts as $post)
                    <div class="col-lg-4 col-md-6">
                        <article class="card news-card h-100 border-0 shadow-sm">
                            <a href="{{ route('news.show', $post->slug) }}" class="news-card-img-link">
                                <img src="{{ $post->image ? media_url($post->image) : 'https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=600' }}"
                                     alt="{{ $post->title }}"
                                     class="card-img-top">
                            </a>
                            <div class="card-body p-4">
                                <div class="news-meta mb-2">
                                    @if($post->category)
                                        <span class="badge bg-marine">{{ $post->category }}</span>
                                    @endif
                                    @if($post->published_at)
                                        <span class="text-muted small ms-2">
                                            <i class="bi bi-calendar3 me-1"></i>{{ $post->published_at->format('M d, Y') }}
                                        </span>
                                    @endif
                                </div>
                                <h5 class="card-title">
                                    <a href="{{ route('news.show', $post->slug) }}" class="text-decoration-none text-dark">{{ $post->title }}</a>
                                </h5>
                                @if($post->excerpt)
                                    <p class="card-text text-muted">{{ Str::limit($post->excerpt, 120) }}</p>
                                @endif
                                <a href="{{ route('news.show', $post->slug) }}" class="btn btn-link text-marine p-0">
                                    Read More <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    @foreach([
                        ['title' => 'New Dive Boat Delivered to North Malé Atoll', 'category' => 'Projects', 'date' => 'Jun 15, 2025', 'excerpt' => 'We are proud to announce the delivery of a custom 14-meter fiberglass dive boat built for a leading resort dive centre.', 'img' => 'photo-1569263979104-865ab7d5ad09'],
                        ['title' => 'Workshop Expansion Complete', 'category' => 'Company', 'date' => 'May 28, 2025', 'excerpt' => 'Our shipyard has completed a major facility upgrade, adding a new fiberglass lamination bay and expanded dry dock capacity.', 'img' => 'photo-1581092160562-40aa08e78837'],
                        ['title' => 'Marine Safety Standards Update', 'category' => 'Industry', 'date' => 'May 10, 2025', 'excerpt' => 'Island Square reaffirms commitment to international marine safety standards across all new builds and refit projects.', 'img' => 'photo-1581091226825-a6a2a5aee158'],
                    ] as $placeholder)
                        <div class="col-lg-4 col-md-6">
                            <article class="card news-card h-100 border-0 shadow-sm">
                                <img src="https://images.unsplash.com/{{ $placeholder['img'] }}?w=600" alt="{{ $placeholder['title'] }}" class="card-img-top">
                                <div class="card-body p-4">
                                    <div class="news-meta mb-2">
                                        <span class="badge bg-marine">{{ $placeholder['category'] }}</span>
                                        <span class="text-muted small ms-2"><i class="bi bi-calendar3 me-1"></i>{{ $placeholder['date'] }}</span>
                                    </div>
                                    <h5 class="card-title">{{ $placeholder['title'] }}</h5>
                                    <p class="card-text text-muted">{{ $placeholder['excerpt'] }}</p>
                                </div>
                            </article>
                        </div>
                    @endforeach
                @endforelse
            </div>

            @if($posts instanceof \Illuminate\Pagination\LengthAwarePaginator && $posts->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
