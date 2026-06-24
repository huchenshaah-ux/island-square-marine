@extends('layouts.app')

@section('title', __('site.nav.track'))

@section('meta')
    <meta name="description" content="Track the status of your boat building quotation request with Island Square Boat Builders.">
@endsection

@section('content')
    <section class="page-header page-header-sm" style="background-image: url('https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.nav.track') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.track') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="card form-card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="card-title mb-3">Enter Your Reference Number</h5>
                            <form action="{{ route('quotation.track.search') }}" method="POST" class="track-form">
                                @csrf
                                <div class="input-group">
                                    <input type="text"
                                           class="form-control form-control-lg @error('reference') is-invalid @enderror"
                                           name="reference"
                                           value="{{ old('reference', $reference ?? '') }}"
                                           placeholder="e.g. ISB-XXXXXXXX"
                                           required>
                                    <button type="submit" class="btn btn-marine">{{ __('site.form.track') }}</button>
                                </div>
                                @error('reference')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </form>
                        </div>
                    </div>

                    @if(isset($reference) && $reference)
                        @if($quotation)
                            <div class="card track-result border-0 shadow-sm">
                                <div class="card-header bg-marine text-white d-flex justify-content-between align-items-center">
                                    <span><i class="bi bi-file-earmark-text me-2"></i>Quotation Details</span>
                                    <span class="badge bg-teak">{{ $quotation->reference }}</span>
                                </div>
                                <div class="card-body p-4">
                                    {{-- Status Progress --}}
                                    @php
                                        $statuses = \App\Models\Quotation::statuses();
                                        $statusKeys = array_keys($statuses);
                                        $currentIndex = array_search($quotation->status, $statusKeys);
                                    @endphp
                                    <div class="track-progress mb-4">
                                        <div class="progress-steps d-flex justify-content-between">
                                            @foreach($statusKeys as $index => $statusKey)
                                                <div class="progress-step {{ $index <= $currentIndex ? 'active' : '' }} {{ $index === $currentIndex ? 'current' : '' }}">
                                                    <div class="step-dot"></div>
                                                    <span class="step-label">{{ $statuses[$statusKey] }}</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div class="alert alert-{{ $quotation->status === 'quoted' ? 'success' : ($quotation->status === 'declined' ? 'danger' : 'info') }} mb-4">
                                        <strong>Current Status:</strong> {{ $statuses[$quotation->status] ?? ucfirst($quotation->status) }}
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Submitted</small>
                                            <strong>{{ $quotation->created_at->format('M d, Y') }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Boat Type</small>
                                            <strong>{{ $quotation->boat_type }}</strong>
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">Material</small>
                                            <strong>{{ ucfirst($quotation->material) }}</strong>
                                        </div>
                                        @if($quotation->length)
                                            <div class="col-sm-6">
                                                <small class="text-muted d-block">Length</small>
                                                <strong>{{ $quotation->length }} m</strong>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="card-footer bg-light text-center">
                                    <p class="text-muted small mb-2">Questions about your quotation?</p>
                                    <a href="{{ route('contact') }}" class="btn btn-outline-marine btn-sm">{{ __('site.nav.contact') }}</a>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                No quotation found with reference <strong>{{ $reference }}</strong>. Please check the number and try again.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
