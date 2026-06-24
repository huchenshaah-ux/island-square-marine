<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>New Quotation Request - {{ $quotation->reference }}</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f4f7fa; }
        .email-wrapper { max-width: 600px; margin: 0 auto; padding: 20px; }
        .email-header { background: #0a3d62; color: #fff; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .email-header h1 { margin: 0; font-size: 22px; }
        .email-header p { margin: 8px 0 0; opacity: 0.85; font-size: 14px; }
        .email-body { background: #fff; padding: 30px; border: 1px solid #e0e6ed; border-top: none; }
        .reference-badge { display: inline-block; background: #c8956c; color: #fff; padding: 6px 16px; border-radius: 4px; font-weight: bold; font-size: 16px; margin: 15px 0; }
        .section-title { color: #0a3d62; font-size: 16px; font-weight: 600; border-bottom: 2px solid #c8956c; padding-bottom: 8px; margin: 25px 0 15px; }
        .info-table { width: 100%; border-collapse: collapse; }
        .info-table td { padding: 8px 0; vertical-align: top; }
        .info-table td:first-child { color: #666; width: 40%; font-size: 14px; }
        .info-table td:last-child { font-weight: 500; }
        .email-footer { background: #f8f9fa; padding: 20px 30px; text-align: center; font-size: 12px; color: #888; border: 1px solid #e0e6ed; border-top: none; border-radius: 0 0 8px 8px; }
        .btn { display: inline-block; background: #0a3d62; color: #fff; text-decoration: none; padding: 12px 24px; border-radius: 4px; margin-top: 20px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-header">
            <h1>Island Square Boat Builders</h1>
            <p>New Quotation Request Received</p>
        </div>

        <div class="email-body">
            <p>A new quotation request has been submitted through the website.</p>

            <div class="reference-badge">{{ $quotation->reference }}</div>

            <h3 class="section-title">Contact Information</h3>
            <table class="info-table">
                <tr>
                    <td>Full Name</td>
                    <td>{{ $quotation->full_name }}</td>
                </tr>
                @if($quotation->company_name)
                    <tr>
                        <td>Company</td>
                        <td>{{ $quotation->company_name }}</td>
                    </tr>
                @endif
                <tr>
                    <td>Email</td>
                    <td><a href="mailto:{{ $quotation->email }}">{{ $quotation->email }}</a></td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td>{{ $quotation->phone }}</td>
                </tr>
                <tr>
                    <td>Location</td>
                    <td>{{ $quotation->location }}</td>
                </tr>
            </table>

            <h3 class="section-title">Vessel Details</h3>
            <table class="info-table">
                <tr>
                    <td>Boat Type</td>
                    <td>{{ $quotation->boat_type }}</td>
                </tr>
                <tr>
                    <td>Material</td>
                    <td>{{ ucfirst($quotation->material) }}</td>
                </tr>
                @if($quotation->length)
                    <tr>
                        <td>Length</td>
                        <td>{{ $quotation->length }} m</td>
                    </tr>
                @endif
                @if($quotation->width)
                    <tr>
                        <td>Width / Beam</td>
                        <td>{{ $quotation->width }} m</td>
                    </tr>
                @endif
                @if($quotation->passenger_capacity)
                    <tr>
                        <td>Passenger Capacity</td>
                        <td>{{ $quotation->passenger_capacity }}</td>
                    </tr>
                @endif
                @if($quotation->intended_use)
                    <tr>
                        <td>Intended Use</td>
                        <td>{{ $quotation->intended_use }}</td>
                    </tr>
                @endif
                @if($quotation->budget)
                    <tr>
                        <td>Estimated Budget</td>
                        <td>{{ $quotation->budget }}</td>
                    </tr>
                @endif
                @if($quotation->engine_requirements)
                    <tr>
                        <td>Engine Requirements</td>
                        <td>{{ $quotation->engine_requirements }}</td>
                    </tr>
                @endif
            </table>

            @if($quotation->description)
                <h3 class="section-title">Project Description</h3>
                <p style="white-space: pre-line;">{{ $quotation->description }}</p>
            @endif

            @if($quotation->attachments && count($quotation->attachments) > 0)
                <h3 class="section-title">Attachments ({{ count($quotation->attachments) }})</h3>
                <ul>
                    @foreach($quotation->attachments as $attachment)
                        <li>{{ basename($attachment) }}</li>
                    @endforeach
                </ul>
            @endif

            <p style="margin-top: 25px;">
                <strong>Submitted:</strong> {{ $quotation->created_at->format('M d, Y \a\t h:i A') }}
            </p>

            <a href="{{ url('/admin/quotations/' . $quotation->id) }}" class="btn">View in Admin Panel</a>
        </div>

        <div class="email-footer">
            <p>This is an automated notification from Island Square Boat Builders.<br>
            &copy; {{ date('Y') }} Island Square Boat Builders. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
