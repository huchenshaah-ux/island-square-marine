@extends('layouts.app')

@section('title', $post->title)

@section('meta')
    <meta name="description" content="{{ Str::limit(strip_tags($post->excerpt ?: $post->content), 160) }}">
    @if($post->image)
        <meta property="og:image" content="{{ media_url($post->image) }}">
    @endif
    <meta property="og:type" content="article">
    @if($post->published_at)
        <meta property="article:published_time" content="{{ $post->published_at->toIso8601String() }}">
    @endif
@endsection

@section('content')
    <section class="page-header page-header-sm" style="background-image: url('{{ $post->image ? media_url($post->image) : 'https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=1920' }}');">
        <div class="page-header-overlay"></div>
        <div class="container">
            @if($post->category)
                <span class="badge bg-teak mb-2">{{ $post->category }}</span>
            @endif
            <h1 class="page-header-title">{{ $post->title }}</h1>
            <div class="news-header-meta text-white-50">
                @if($post->published_at)
                    <span><i class="bi bi-calendar3 me-1"></i>{{ $post->published_at->format('F d, Y') }}</span>
                @endif
            </div>
            <nav aria-label="breadcrumb" class="mt-3">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('news') }}">{{ __('site.nav.news') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 40) }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    @if($post->image)
                        <img src="{{ media_url($post->image) }}" alt="{{ $post->title }}" class="img-fluid rounded-3 shadow-marine mb-4 w-100">
                    @endif

                    @if($post->excerpt)
                        <p class="lead text-muted mb-4">{{ $post->excerpt }}</p>
                    @endif

                    <article class="news-article-content content-body">
                        {!! nl2br(e($post->content)) !!}
                    </article>

                    <hr class="my-5">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <a href="{{ route('news') }}" class="btn btn-outline-marine">
                            <i class="bi bi-arrow-left me-1"></i> Back to News
                        </a>
                        <div class="news-share">
                            <span class="text-muted me-2">Share:</span>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" aria-label="Share on Facebook">
                                <i class="bi bi-facebook"></i>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($post->title) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary" aria-label="Share on Twitter">
                                <i class="bi bi-twitter-x"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Related Posts --}}
    @php
        $relatedPosts = \App\Models\BlogPost::where('is_published', true)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->take(3)
            ->get();
    @endphp
    @if($relatedPosts->count() > 0)
        <section class="section-padding section-alt">
            <div class="container">
                <h3 class="section-title mb-4">Related Articles</h3>
                <div class="row g-4">
                    @foreach($relatedPosts as $related)
                        <div class="col-md-4">
                            <article class="card news-card h-100 border-0 shadow-sm">
                                <img src="{{ $related->image ? media_url($related->image) : 'https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=400' }}"
                                     alt="{{ $related->title }}"
                                     class="card-img-top">
                                <div class="card-body p-3">
                                    <h6 class="card-title">
                                        <a href="{{ route('news.show', $related->slug) }}" class="text-decoration-none text-dark">{{ $related->title }}</a>
                                    </h6>
                                    @if($related->published_at)
                                        <span class="text-muted small">{{ $related->published_at->format('M d, Y') }}</span>
                                    @endif
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
