@extends('admin.layout')

@section('title', 'Quotations')
@section('page_title', 'Quotations')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Quotation Requests</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Reference</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Boat Type</th>
                    <th>Status</th>
                    <th>Submitted</th>
                    <th style="width: 120px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($quotations as $quotation)
                    <tr>
                        <td>
                            <a href="{{ route('admin.quotations.show', $quotation) }}">
                                {{ $quotation->reference }}
                            </a>
                        </td>
                        <td>{{ $quotation->full_name }}</td>
                        <td>{{ $quotation->email }}</td>
                        <td>{{ $quotation->boat_type }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => 'warning',
                                    'reviewing' => 'info',
                                    'quoted' => 'primary',
                                    'accepted' => 'success',
                                    'declined' => 'danger',
                                ];
                            @endphp
                            <span class="badge badge-{{ $statusColors[$quotation->status] ?? 'secondary' }}">
                                {{ ucfirst($quotation->status) }}
                            </span>
                        </td>
                        <td>{{ $quotation->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.quotations.show', $quotation) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.quotations.destroy', $quotation) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this quotation?')">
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
                        <td colspan="7" class="text-center text-muted py-4">No quotations found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($quotations->hasPages())
        <div class="card-footer">
            {{ $quotations->links() }}
        </div>
    @endif
</div>
@endsection
