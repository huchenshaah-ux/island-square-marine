@extends('admin.layout')

@section('title', 'Timeline')
@section('page_title', 'Timeline Events')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Timeline Events</h3>
        <div class="card-tools">
            <a href="{{ route('admin.timeline.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Event
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Year</th>
                    <th>Title</th>
                    <th>Sort Order</th>
                    <th>Active</th>
                    <th style="width: 150px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($events as $event)
                    <tr>
                        <td>
                            @if ($event->image)
                                <img src="{{ asset('storage/' . $event->image) }}" alt="" class="img-thumbnail" style="max-height: 50px;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $event->year }}</td>
                        <td>{{ $event->title_en }}</td>
                        <td>{{ $event->sort_order }}</td>
                        <td>
                            @if ($event->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.timeline.edit', $event) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.timeline.destroy', $event) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this event?')">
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
                        <td colspan="6" class="text-center text-muted py-4">No timeline events found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($events->hasPages())
        <div class="card-footer">
            {{ $events->links() }}
        </div>
    @endif
</div>
@endsection
