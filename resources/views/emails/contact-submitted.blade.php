<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact Form: {{ $contact->subject }}</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; line-height: 1.6; color: #333; margin: 0; padding: 0; background: #f4f7fa; }
        .email-wrapper { max-width: 600px; margin: 0 auto; padding: 20px; }
        .email-header { background: #0a3d62; color: #fff; padding: 30px; text-align: center; border-radius: 8px 8px 0 0; }
        .email-header h1 { margin: 0; font-size: 22px; }
        .email-header p { margin: 8px 0 0; opacity: 0.85; font-size: 14px; }
        .email-body { background: #fff; padding: 30px; border: 1px solid #e0e6ed; border-top: none; }
        .subject-line { background: #f0f4f8; border-left: 4px solid #c8956c; padding: 15px 20px; margin: 15px 0 25px; font-size: 18px; font-weight: 600; color: #0a3d62; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .info-table td { padding: 8px 0; vertical-align: top; }
        .info-table td:first-child { color: #666; width: 30%; font-size: 14px; }
        .info-table td:last-child { font-weight: 500; }
        .message-box { background: #f8f9fa; border: 1px solid #e0e6ed; border-radius: 6px; padding: 20px; white-space: pre-line; margin-top: 10px; }
        .email-footer { background: #f8f9fa; padding: 20px 30px; text-align: center; font-size: 12px; color: #888; border: 1px solid #e0e6ed; border-top: none; border-radius: 0 0 8px 8px; }
        .btn { display: inline-block; background: #0a3d62; color: #fff; text-decoration: none; padding: 12px 24px; border-radius: 4px; margin-top: 20px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="email-header">
            <h1>Island Square Boat Builders</h1>
            <p>New Contact Form Submission</p>
        </div>

        <div class="email-body">
            <p>A new message has been received through the contact form.</p>

            <div class="subject-line">{{ $contact->subject }}</div>

            <table class="info-table">
                <tr>
                    <td>Name</td>
                    <td>{{ $contact->name }}</td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></td>
                </tr>
                <tr>
                    <td>Submitted</td>
                    <td>{{ $contact->created_at->format('M d, Y \a\t h:i A') }}</td>
                </tr>
            </table>

            <h3 style="color: #0a3d62; font-size: 16px; margin-bottom: 5px;">Message</h3>
            <div class="message-box">{{ $contact->message }}</div>

            <a href="{{ url('/admin/contacts/' . $contact->id) }}" class="btn">View in Admin Panel</a>
        </div>

        <div class="email-footer">
            <p>This is an automated notification from Island Square Boat Builders.<br>
            &copy; {{ date('Y') }} Island Square Boat Builders. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
