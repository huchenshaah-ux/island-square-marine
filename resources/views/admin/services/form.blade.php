@extends('admin.layout')

@section('title', $service->exists ? 'Edit Service' : 'Create Service')
@section('page_title', $service->exists ? 'Edit Service' : 'Create Service')

@section('content')
<div class="card card-primary">
    <form action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title_en">Title (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" id="title_en" class="form-control @error('title_en') is-invalid @enderror"
                               value="{{ old('title_en', $service->title_en) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title_dv">Title (Dhivehi)</label>
                        <input type="text" name="title_dv" id="title_dv" class="form-control @error('title_dv') is-invalid @enderror"
                               value="{{ old('title_dv', $service->title_dv) }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="description_en">Description (English) <span class="text-danger">*</span></label>
                        <textarea name="description_en" id="description_en" rows="5"
                                  class="form-control @error('description_en') is-invalid @enderror" required>{{ old('description_en', $service->description_en) }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="description_dv">Description (Dhivehi)</label>
                        <textarea name="description_dv" id="description_dv" rows="5"
                                  class="form-control @error('description_dv') is-invalid @enderror">{{ old('description_dv', $service->description_dv) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="icon">Icon Class</label>
                        <input type="text" name="icon" id="icon" class="form-control @error('icon') is-invalid @enderror"
                               value="{{ old('icon', $service->icon) }}" placeholder="fas fa-anchor">
                        <small class="form-text text-muted">Font Awesome class, e.g. fas fa-anchor</small>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="sort_order">Sort Order</label>
                        <input type="number" name="sort_order" id="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                               value="{{ old('sort_order', $service->sort_order ?? 0) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Options</label>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="custom-control-input" {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Image</label>
                <input type="file" name="image" id="image" class="form-control-file @error('image') is-invalid @enderror"
                       accept="image/*">
                @if ($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" alt="" class="img-thumbnail mt-2" style="max-height: 100px;">
                @endif
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                {{ $service->exists ? 'Update Service' : 'Create Service' }}
            </button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
