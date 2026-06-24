@extends('admin.layout')

@section('title', 'Services')
@section('page_title', 'Services')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Services</h3>
        <div class="card-tools">
            <a href="{{ route('admin.services.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Add Service
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Title</th>
                    <th>Icon</th>
                    <th>Sort Order</th>
                    <th>Active</th>
                    <th style="width: 150px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($services as $service)
                    <tr>
                        <td>
                            @if ($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" alt="" class="img-thumbnail" style="max-height: 50px;">
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                        <td>{{ $service->title_en }}</td>
                        <td>
                            @if ($service->icon)
                                <i class="{{ $service->icon }}"></i> {{ $service->icon }}
                            @else
                                —
                            @endif
                        </td>
                        <td>{{ $service->sort_order }}</td>
                        <td>
                            @if ($service->is_active)
                                <span class="badge badge-success">Active</span>
                            @else
                                <span class="badge badge-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.services.destroy', $service) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this service?')">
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
                        <td colspan="6" class="text-center text-muted py-4">No services found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($services->hasPages())
        <div class="card-footer">
            {{ $services->links() }}
        </div>
    @endif
</div>
@endsection
