@extends('admin.layout')

@section('title', 'Blog Posts')
@section('page_title', 'Blog Posts')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Blog Posts</h3>
        <div class="card-tools">
            <a href="{{ route('admin.blog.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Post
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Published</th>
                    <th>Date</th>
                    <th style="width: 150px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="" class="img-thumbnail" style="max-height: 50px;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $post->title_en }}</td>
                        <td>{{ $post->category ?? '—' }}</td>
                        <td>
                            @if ($post->is_published)
                                <span class="badge badge-success">Published</span>
                            @else
                                <span class="badge badge-secondary">Draft</span>
                            @endif
                        </td>
                        <td>{{ $post->published_at?->format('M d, Y') ?? $post->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.blog.edit', $post) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this post?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">No blog posts found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($posts->hasPages())
        <div class="card-footer">
            {{ $posts->links() }}
        </div>
    @endif
</div>
@endsection
