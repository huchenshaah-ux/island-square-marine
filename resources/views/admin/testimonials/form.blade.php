@extends('admin.layout')

@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Create Testimonial')
@section('page_title', $testimonial->exists ? 'Edit Testimonial' : 'Create Testimonial')

@section('content')
<div class="card card-primary">
    <form action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if ($testimonial->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name_en">Name (English) <span class="text-danger">*</span></label>
                        <input type="text" name="name_en" id="name_en" class="form-control @error('name_en') is-invalid @enderror"
                               value="{{ old('name_en', $testimonial->name_en) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="name_dv">Name (Dhivehi)</label>
                        <input type="text" name="name_dv" id="name_dv" class="form-control @error('name_dv') is-invalid @enderror"
                               value="{{ old('name_dv', $testimonial->name_dv) }}">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="company">Company</label>
                <input type="text" name="company" id="company" class="form-control @error('company') is-invalid @enderror"
                       value="{{ old('company', $testimonial->company) }}">
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="content_en">Testimonial (English) <span class="text-danger">*</span></label>
                        <textarea name="content_en" id="content_en" rows="5"
                                  class="form-control @error('content_en') is-invalid @enderror" required>{{ old('content_en', $testimonial->content_en) }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="content_dv">Testimonial (Dhivehi)</label>
                        <textarea name="content_dv" id="content_dv" rows="5"
                                  class="form-control @error('content_dv') is-invalid @enderror">{{ old('content_dv', $testimonial->content_dv) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="rating">Rating <span class="text-danger">*</span></label>
                        <select name="rating" id="rating" class="form-control @error('rating') is-invalid @enderror" required>
                            @for ($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ old('rating', $testimonial->rating ?? 5) == $i ? 'selected' : '' }}>
                                    {{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="sort_order">Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                               value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Options</label>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="custom-control-input" {{ old('is_active', $testimonial->is_active ?? true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="photo">Photo</label>
                <input type="file" name="photo" id="photo" class="form-control-file @error('photo') is-invalid @enderror"
                       accept="image/*">
                @if ($testimonial->photo)
                    <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="" class="img-thumbnail mt-2 rounded-circle" style="max-height: 100px;">
                @endif
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                {{ $testimonial->exists ? 'Update Testimonial' : 'Create Testimonial' }}
            </button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
