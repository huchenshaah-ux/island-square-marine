@extends('layouts.app')

@section('title', __('site.nav.projects'))

@section('meta')
    <meta name="description" content="Browse our portfolio of fiberglass and wooden boat projects — dive boats, passenger ferries, fishing vessels, and workshop builds in the Maldives.">
@endsection

@section('content')
    <section class="page-header" style="background-image: url('https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.nav.projects') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.projects') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            {{-- Category Filters --}}
            <div class="project-filters text-center mb-5">
                <button type="button" class="btn btn-filter active" data-filter="all">All Projects</button>
                @foreach($categories as $key => $label)
                    <button type="button" class="btn btn-filter" data-filter="{{ $key }}">{{ $label }}</button>
                @endforeach
            </div>

            {{-- Project Grid --}}
            <div class="row g-4" id="projectGrid">
                @forelse($projects as $project)
                    <div class="col-lg-4 col-md-6 project-item" data-category="{{ $project->category }}">
                        <div class="card project-card h-100 border-0 shadow-sm">
                            <div class="project-card-img project-lightbox-trigger" role="button"
                                 data-bs-toggle="modal"
                                 data-bs-target="#lightboxModal"
                                 data-image="{{ $project->image ? media_url($project->image) : 'https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=800' }}"
                                 data-title="{{ $project->title }}">
                                <img src="{{ $project->image ? media_url($project->image) : 'https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=600' }}"
                                     alt="{{ $project->title }}"
                                     class="card-img-top">
                                <div class="project-overlay">
                                    <i class="bi bi-zoom-in"></i>
                                </div>
                                <span class="project-category-badge">{{ $categories[$project->category] ?? ucfirst($project->category) }}</span>
                            </div>
                            <div class="card-body">
                                <h5 class="card-title">{{ $project->title }}</h5>
                                <p class="card-text text-muted small">{{ Str::limit($project->description, 100) }}</p>
                                @if($project->completed_at)
                                    <p class="text-muted small mb-2"><i class="bi bi-calendar3 me-1"></i> {{ $project->completed_at->format('M Y') }}</p>
                                @endif
                                <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-outline-marine btn-sm">
                                    {{ __('site.featured.view_details') }} <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    @foreach($categories as $key => $label)
                        <div class="col-lg-4 col-md-6 project-item" data-category="{{ $key }}">
                            <div class="card project-card h-100 border-0 shadow-sm">
                                <img src="https://images.unsplash.com/photo-1569263979104-865ab7d5ad09?w=600&sig={{ $key }}" alt="{{ $label }}" class="card-img-top">
                                <div class="card-body">
                                    <span class="badge bg-marine mb-2">{{ $label }}</span>
                                    <h5 class="card-title">Sample {{ $label }} Project</h5>
                                    <p class="card-text text-muted small">Professional vessel construction for Maldivian waters.</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- Lightbox Modal --}}
    <div class="modal fade" id="lightboxModal" tabindex="-1" aria-labelledby="lightboxModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark border-0">
                <div class="modal-header border-0">
                    <h5 class="modal-title text-white" id="lightboxModalLabel"></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0 text-center">
                    <img src="" alt="" class="img-fluid lightbox-image" id="lightboxImage">
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const filterBtns = document.querySelectorAll('.btn-filter');
        const projectItems = document.querySelectorAll('.project-item');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', function () {
                filterBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                const filter = this.dataset.filter;

                projectItems.forEach(item => {
                    if (filter === 'all' || item.dataset.category === filter) {
                        item.classList.remove('d-none');
                    } else {
                        item.classList.add('d-none');
                    }
                });
            });
        });

        document.querySelectorAll('.project-lightbox-trigger').forEach(trigger => {
            trigger.addEventListener('click', function () {
                document.getElementById('lightboxImage').src = this.dataset.image;
                document.getElementById('lightboxImage').alt = this.dataset.title;
                document.getElementById('lightboxModalLabel').textContent = this.dataset.title;
            });
        });
    });
</script>
@endpush
