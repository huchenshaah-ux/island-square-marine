@extends('admin.layout')

@section('title', $post->exists ? 'Edit Post' : 'Create Post')
@section('page_title', $post->exists ? 'Edit Post' : 'Create Post')

@section('content')
<div class="card card-primary">
    <form action="{{ $post->exists ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
          method="POST" enctype="multipart/form-data">
        @csrf
        @if ($post->exists)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title_en">Title (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" id="title_en" class="form-control @error('title_en') is-invalid @enderror"
                               value="{{ old('title_en', $post->title_en) }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="title_dv">Title (Dhivehi)</label>
                        <input type="text" name="title_dv" id="title_dv" class="form-control @error('title_dv') is-invalid @enderror"
                               value="{{ old('title_dv', $post->title_dv) }}">
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="excerpt_en">Excerpt (English)</label>
                        <textarea name="excerpt_en" id="excerpt_en" rows="3"
                                  class="form-control @error('excerpt_en') is-invalid @enderror">{{ old('excerpt_en', $post->excerpt_en) }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="excerpt_dv">Excerpt (Dhivehi)</label>
                        <textarea name="excerpt_dv" id="excerpt_dv" rows="3"
                                  class="form-control @error('excerpt_dv') is-invalid @enderror">{{ old('excerpt_dv', $post->excerpt_dv) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="content_en">Content (English) <span class="text-danger">*</span></label>
                        <textarea name="content_en" id="content_en" rows="8"
                                  class="form-control @error('content_en') is-invalid @enderror" required>{{ old('content_en', $post->content_en) }}</textarea>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="content_dv">Content (Dhivehi)</label>
                        <textarea name="content_dv" id="content_dv" rows="8"
                                  class="form-control @error('content_dv') is-invalid @enderror">{{ old('content_dv', $post->content_dv) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="category">Category</label>
                        <input type="text" name="category" id="category" class="form-control @error('category') is-invalid @enderror"
                               value="{{ old('category', $post->category) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="published_at">Published Date</label>
                        <input type="datetime-local" name="published_at" id="published_at"
                               class="form-control @error('published_at') is-invalid @enderror"
                               value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Options</label>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_published" id="is_published" value="1"
                                   class="custom-control-input" {{ old('is_published', $post->is_published) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="is_published">Published</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Featured Image</label>
                <input type="file" name="image" id="image" class="form-control-file @error('image') is-invalid @enderror"
                       accept="image/*">
                @if ($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="" class="img-thumbnail mt-2" style="max-height: 100px;">
                @endif
            </div>
        </div>

        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                {{ $post->exists ? 'Update Post' : 'Create Post' }}
            </button>
            <a href="{{ route('admin.blog.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
