@extends('admin.layout')

@section('title', 'Testimonials')
@section('page_title', 'Testimonials')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Testimonials</h3>
        <div class="card-tools">
            <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Testimonial
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Company</th>
                    <th>Rating</th>
                    <th>Sort Order</th>
                    <th>Active</th>
                    <th style="width: 150px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($testimonials as $testimonial)
                    <tr>
                        <td>
                            @if ($testimonial->photo)
                                <img src="{{ asset('storage/' . $testimonial->photo) }}" alt="" class="img-thumbnail rounded-circle" style="max-height: 50px;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $testimonial->name_en }}</td>
                        <td>{{ $testimonial->company ?? '—' }}</td>
                        <td>
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star {{ $i <= $testimonial->rating ? 'text-warning' : 'text-muted' }}"></i>
                            @endfor
                        </td>
                        <td>{{ $testimonial->sort_order }}</td>
                        <td>
                            @if ($testimonial->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this testimonial?')">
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
                        <td colspan="7" class="text-center text-muted py-4">No testimonials found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($testimonials->hasPages())
        <div class="card-footer">
            {{ $testimonials->links() }}
        </div>
    @endif
</div>
@endsection
