@extends('layouts.app')

@section('title', __('site.nav.quotation'))

@section('meta')
    <meta name="description" content="Request a free quotation for your custom boat building project. Island Square Boat Builders — fiberglass and wooden vessels in the Maldives.">
@endsection

@section('content')
    <section class="page-header" style="background-image: url('https://images.unsplash.com/photo-1567899378494-47b22a2ae96a?w=1920');">
        <div class="page-header-overlay"></div>
        <div class="container">
            <h1 class="page-header-title">{{ __('site.form.request_quotation') }}</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb breadcrumb-marine">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ __('site.nav.quotation') }}</li>
                </ol>
            </nav>
        </div>
    </section>

    <section class="section-padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-9">
                    <div class="card form-card border-0 shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <div class="text-center mb-4">
                                <span class="section-label">Get Started</span>
                                <h2 class="section-title h3">Tell Us About Your Project</h2>
                                <p class="text-muted">Fill in the details below and our team will prepare a customized quotation for your vessel.</p>
                            </div>

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form action="{{ route('quotation.store') }}" method="POST" enctype="multipart/form-data" class="quotation-form">
                                @csrf

                                {{-- Contact Information --}}
                                <h5 class="form-section-title"><i class="bi bi-person-fill me-2"></i>Contact Information</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('full_name') is-invalid @enderror" id="full_name" name="full_name" value="{{ old('full_name') }}" required>
                                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="company_name" class="form-label">Company / Organization</label>
                                        <input type="text" class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}">
                                        @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="location" class="form-label">Location / Atoll <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location" value="{{ old('location') }}" placeholder="e.g. North Malé Atoll" required>
                                        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                {{-- Vessel Details --}}
                                <h5 class="form-section-title"><i class="bi bi-water me-2"></i>Vessel Details</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <label for="boat_type" class="form-label">Boat Type <span class="text-danger">*</span></label>
                                        <select class="form-select @error('boat_type') is-invalid @enderror" id="boat_type" name="boat_type" required>
                                            <option value="">Select boat type...</option>
                                            @foreach(['Dive Boat', 'Passenger Ferry', 'Fishing Vessel', 'Speedboat', 'Dhoni', 'Workboat', 'Leisure Craft', 'Other'] as $type)
                                                <option value="{{ $type }}" {{ old('boat_type') === $type ? 'selected' : '' }}>{{ $type }}</option>
                                            @endforeach
                                        </select>
                                        @error('boat_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="material" class="form-label">Material <span class="text-danger">*</span></label>
                                        <select class="form-select @error('material') is-invalid @enderror" id="material" name="material" required>
                                            <option value="">Select material...</option>
                                            <option value="fiberglass" {{ old('material') === 'fiberglass' ? 'selected' : '' }}>Fiberglass</option>
                                            <option value="wooden" {{ old('material') === 'wooden' ? 'selected' : '' }}>Wooden</option>
                                        </select>
                                        @error('material')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="length" class="form-label">Length (meters)</label>
                                        <input type="text" class="form-control @error('length') is-invalid @enderror" id="length" name="length" value="{{ old('length') }}" placeholder="e.g. 12">
                                        @error('length')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="width" class="form-label">Width / Beam (meters)</label>
                                        <input type="text" class="form-control @error('width') is-invalid @enderror" id="width" name="width" value="{{ old('width') }}" placeholder="e.g. 3.5">
                                        @error('width')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="passenger_capacity" class="form-label">Passenger Capacity</label>
                                        <input type="text" class="form-control @error('passenger_capacity') is-invalid @enderror" id="passenger_capacity" name="passenger_capacity" value="{{ old('passenger_capacity') }}" placeholder="e.g. 20">
                                        @error('passenger_capacity')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="intended_use" class="form-label">Intended Use</label>
                                        <input type="text" class="form-control @error('intended_use') is-invalid @enderror" id="intended_use" name="intended_use" value="{{ old('intended_use') }}" placeholder="e.g. Resort guest transfers">
                                        @error('intended_use')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="budget" class="form-label">Estimated Budget (USD)</label>
                                        <input type="text" class="form-control @error('budget') is-invalid @enderror" id="budget" name="budget" value="{{ old('budget') }}" placeholder="e.g. 50,000 - 80,000">
                                        @error('budget')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="engine_requirements" class="form-label">Engine Requirements</label>
                                        <textarea class="form-control @error('engine_requirements') is-invalid @enderror" id="engine_requirements" name="engine_requirements" rows="3" placeholder="Describe engine type, horsepower, or propulsion preferences...">{{ old('engine_requirements') }}</textarea>
                                        @error('engine_requirements')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                {{-- Additional Details --}}
                                <h5 class="form-section-title"><i class="bi bi-file-text me-2"></i>Additional Details</h5>
                                <div class="row g-3 mb-4">
                                    <div class="col-12">
                                        <label for="description" class="form-label">Project Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" placeholder="Describe your project requirements, special features, timeline expectations, etc.">{{ old('description') }}</textarea>
                                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="attachments" class="form-label">Attachments</label>
                                        <input type="file" class="form-control @error('attachments.*') is-invalid @enderror" id="attachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.pdf,.dwg">
                                        <div class="form-text">Upload drawings, reference photos, or specifications (JPG, PNG, PDF, DWG — max 10MB each).</div>
                                        @error('attachments.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-teak btn-lg">
                                        <i class="bi bi-send-fill me-2"></i>{{ __('site.form.request_quotation') }}
                                    </button>
                                </div>

                                <p class="text-muted text-center small mt-3 mb-0">
                                    Already submitted? <a href="{{ route('quotation.track') }}">{{ __('site.nav.track') }}</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
