@extends('admin.layout')

@section('title', $project->exists ? 'Edit Project' : 'Create Project')
@section('page_title', $project->exists ? 'Edit Project' : 'Create Project')

@section('content')
<div class="card card-primary">
    <form action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if ($project->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title_en">Title (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" id="title_en" class="form-control @error('title_en') is-invalid @enderror"
                               value="{{ old('title_en', $project->title_en) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title_dv">Title (Dhivehi)</label>
                        <input type="text" name="title_dv" id="title_dv" class="form-control @error('title_dv') is-invalid @enderror"
                               value="{{ old('title_dv', $project->title_dv) }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="description_en">Description (English) <span class="text-danger">*</span></label>
                        <textarea name="description_en" id="description_en" rows="5"
                                  class="form-control @error('description_en') is-invalid @enderror" required>{{ old('description_en', $project->description_en) }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="description_dv">Description (Dhivehi)</label>
                        <textarea name="description_dv" id="description_dv" rows="5"
                                  class="form-control @error('description_dv') is-invalid @enderror">{{ old('description_dv', $project->description_dv) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="category">Category <span class="text-danger">*</span></label>
                        <select name="category" id="category" class="form-control @error('category') is-invalid @enderror" required>
                            <option value="">Select category</option>
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" {{ old('category', $project->category) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="completed_at">Completed Date</label>
                        <input type="date" name="completed_at" id="completed_at"
                               class="form-control @error('completed_at') is-invalid @enderror"
                               value="{{ old('completed_at', $project->completed_at?->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Options</label>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_featured" id="is_featured" value="1"
                                   class="custom-control-input" {{ old('is_featured', $project->is_featured) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_featured">Featured</label>
                        </div>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   class="custom-control-input" {{ old('is_active', $project->is_active ?? true) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_active">Active</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="image">Main Image {{ $project->exists ? '' : '*' }}</label>
                        <input type="file" name="image" id="image" class="form-control-file @error('image') is-invalid @enderror"
                               accept="image/*" {{ $project->exists ? '' : 'required' }}>
                        @if ($project->image)
                            <img src="{{ asset('storage/' . $project->image) }}" alt="" class="img-thumbnail mt-2" style="max-height: 100px;">
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="before_image">Before Image</label>
                        <input type="file" name="before_image" id="before_image" class="form-control-file @error('before_image') is-invalid @enderror"
                               accept="image/*">
                        @if ($project->before_image)
                            <img src="{{ asset('storage/' . $project->before_image) }}" alt="" class="img-thumbnail mt-2" style="max-height: 100px;">
                        @endif
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="after_image">After Image</label>
                        <input type="file" name="after_image" id="after_image" class="form-control-file @error('after_image') is-invalid @enderror"
                               accept="image/*">
                        @if ($project->after_image)
                            <img src="{{ asset('storage/' . $project->after_image) }}" alt="" class="img-thumbnail mt-2" style="max-height: 100px;">
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                {{ $project->exists ? 'Update Project' : 'Create Project' }}
            </button>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
