@extends('admin.layout')

@section('title', 'Contact Messages')
@section('page_title', 'Contact Messages')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">All Contact Messages</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Status</th>
                    <th>Received</th>
                    <th style="width: 120px">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr class="{{ !$message->is_read ? 'font-weight-bold' : '' }}">
                        <td>
                            <a href="{{ route('admin.contacts.show', $message) }}">
                                {{ $message->name }}
                            </a>
                        </td>
                        <td>{{ $message->email }}</td>
                        <td>{{ Str::limit($message->subject, 40) }}</td>
                        <td>
                            @if ($message->is_read)
                                <span class="badge badge-success">Read</span>
                            @else
                                <span class="badge badge-danger">Unread</span>
                            @endif
                        </td>
                        <td>{{ $message->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.contacts.show', $message) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.contacts.destroy', $message) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Delete this message?')">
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
                        <td colspan="6" class="text-center text-muted py-4">No messages found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($messages->hasPages())
        <div class="card-footer">
            {{ $messages->links() }}
        </div>
    @endif
</div>
@endsection
