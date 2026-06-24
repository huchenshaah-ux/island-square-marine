@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $stats['projects'] }}</h3>
                <p>Projects</p>
            </div>
            <div class="icon">
                <i class="fas fa-ship"></i>
            </div>
            <a href="{{ route('admin.projects.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['services'] }}</h3>
                <p>Services</p>
            </div>
            <div class="icon">
                <i class="fas fa-tools"></i>
            </div>
            <a href="{{ route('admin.services.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['quotations'] }}</h3>
                <p>Pending Quotations</p>
            </div>
            <div class="icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <a href="{{ route('admin.quotations.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>

    <div class="col-lg-3 col-6">
        <div class="small-box bg-danger">
            <div class="inner">
                <h3>{{ $stats['messages'] }}</h3>
                <p>Unread Messages</p>
            </div>
            <div class="icon">
                <i class="fas fa-envelope"></i>
            </div>
            <a href="{{ route('admin.contacts.index') }}" class="small-box-footer">
                More info <i class="fas fa-arrow-circle-right"></i>
            </a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-3 col-6">
        <div class="info-box">
            <span class="info-box-icon bg-primary"><i class="fas fa-newspaper"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Blog Posts</span>
                <span class="info-box-number">{{ $stats['posts'] }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Quotations</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.quotations.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Reference</th>
                            <th>Name</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentQuotations as $quotation)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.quotations.show', $quotation) }}">
                                        {{ $quotation->reference }}
                                    </a>
                                </td>
                                <td>{{ $quotation->full_name }}</td>
                                <td>
                                    <span class="badge badge-{{ $quotation->status === 'pending' ? 'warning' : ($quotation->status === 'accepted' ? 'success' : 'secondary') }}">
                                        {{ ucfirst($quotation->status) }}
                                    </span>
                                </td>
                                <td>{{ $quotation->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No quotations yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Messages</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Subject</th>
                            <th>Read</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentMessages as $message)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.contacts.show', $message) }}">
                                        {{ $message->name }}
                                    </a>
                                </td>
                                <td>{{ Str::limit($message->subject, 30) }}</td>
                                <td>
                                    @if ($message->is_read)
                                        <span class="badge badge-success">Read</span>
                                    @else
                                        <span class="badge badge-danger">Unread</span>
                                    @endif
                                </td>
                                <td>{{ $message->created_at->format('M d, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted">No messages yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
