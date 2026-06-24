@extends('admin.layout')

@section('title', 'Message from ' . $contact->name)
@section('page_title', 'Contact Message')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{ $contact->subject }}</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-3">From</dt>
                    <dd class="col-sm-9">{{ $contact->name }}</dd>

                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">
                        <a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a>
                    </dd>

                    <dt class="col-sm-3">Subject</dt>
                    <dd class="col-sm-9">{{ $contact->subject }}</dd>

                    <dt class="col-sm-3">Received</dt>
                    <dd class="col-sm-9">{{ $contact->created_at->format('M d, Y H:i') }}</dd>

                    <dt class="col-sm-3">Status</dt>
                    <dd class="col-sm-9">
                        @if ($contact->is_read)
                            <span class="badge badge-success">Read</span>
                        @else
                            <span class="badge badge-danger">Unread</span>
                        @endif
                    </dd>
                </dl>

                <hr>

                <h5>Message</h5>
                <div class="p-3 bg-light rounded">
                    {!! nl2br(e($contact->message)) !!}
                </div>
            </div>
            <div class="card-footer">
                <a href="mailto:{{ $contact->email }}?subject=Re: {{ urlencode($contact->subject) }}" class="btn btn-primary">
                    <i class="fas fa-reply"></i> Reply via Email
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-danger">
            <div class="card-header">
                <h3 class="card-title">Delete Message</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">Permanently remove this contact message from the system.</p>
                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                      onsubmit="return confirm('Delete this message permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block">
                        <i class="fas fa-trash"></i> Delete Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
