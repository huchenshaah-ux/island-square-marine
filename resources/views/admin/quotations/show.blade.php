@extends('admin.layout')

@section('title', 'Quotation ' . $quotation->reference)
@section('page_title', 'Quotation Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Reference: {{ $quotation->reference }}</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.quotations.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>
            </div>
            <div class="card-body">
                <dl class="row">
                    <dt class="col-sm-4">Full Name</dt>
                    <dd class="col-sm-8">{{ $quotation->full_name }}</dd>

                    <dt class="col-sm-4">Company</dt>
                    <dd class="col-sm-8">{{ $quotation->company_name ?? '—' }}</dd>

                    <dt class="col-sm-4">Email</dt>
                    <dd class="col-sm-8"><a href="mailto:{{ $quotation->email }}">{{ $quotation->email }}</a></dd>

                    <dt class="col-sm-4">Phone</dt>
                    <dd class="col-sm-8">{{ $quotation->phone }}</dd>

                    <dt class="col-sm-4">Location</dt>
                    <dd class="col-sm-8">{{ $quotation->location }}</dd>

                    <dt class="col-sm-4">Boat Type</dt>
                    <dd class="col-sm-8">{{ $quotation->boat_type }}</dd>

                    <dt class="col-sm-4">Material</dt>
                    <dd class="col-sm-8">{{ $quotation->material }}</dd>

                    <dt class="col-sm-4">Length</dt>
                    <dd class="col-sm-8">{{ $quotation->length ?? '—' }}</dd>

                    <dt class="col-sm-4">Width</dt>
                    <dd class="col-sm-8">{{ $quotation->width ?? '—' }}</dd>

                    <dt class="col-sm-4">Passenger Capacity</dt>
                    <dd class="col-sm-8">{{ $quotation->passenger_capacity ?? '—' }}</dd>

                    <dt class="col-sm-4">Engine Requirements</dt>
                    <dd class="col-sm-8">{{ $quotation->engine_requirements ?? '—' }}</dd>

                    <dt class="col-sm-4">Intended Use</dt>
                    <dd class="col-sm-8">{{ $quotation->intended_use ?? '—' }}</dd>

                    <dt class="col-sm-4">Budget</dt>
                    <dd class="col-sm-8">{{ $quotation->budget ?? '—' }}</dd>

                    <dt class="col-sm-4">Description</dt>
                    <dd class="col-sm-8">{{ $quotation->description ?? '—' }}</dd>

                    <dt class="col-sm-4">Submitted</dt>
                    <dd class="col-sm-8">{{ $quotation->created_at->format('M d, Y H:i') }}</dd>
                </dl>

                @if ($quotation->attachments && count($quotation->attachments))
                    <hr>
                    <h5>Attachments</h5>
                    <ul class="list-unstyled">
                        @foreach ($quotation->attachments as $attachment)
                            <li>
                                <a href="{{ asset('storage/' . $attachment) }}" target="_blank">
                                    <i class="fas fa-paperclip"></i> {{ basename($attachment) }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Update Status</h3>
            </div>
            <form action="{{ route('admin.quotations.update', $quotation) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card-body">
                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
                            @foreach (\App\Models\Quotation::statuses() as $key => $label)
                                <option value="{{ $key }}" {{ old('status', $quotation->status) === $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="admin_notes">Admin Notes</label>
                        <textarea name="admin_notes" id="admin_notes" rows="6"
                                  class="form-control @error('admin_notes') is-invalid @enderror">{{ old('admin_notes', $quotation->admin_notes) }}</textarea>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary btn-block">Update Quotation</button>
                </div>
            </form>
        </div>

        <div class="card card-danger">
            <div class="card-body">
                <form action="{{ route('admin.quotations.destroy', $quotation) }}" method="POST"
                      onsubmit="return confirm('Delete this quotation permanently?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block">
                        <i class="fas fa-trash"></i> Delete Quotation
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
