<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Critical Alert</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; background-color: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 20px auto; background: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { background: linear-gradient(135deg, #dc2626 0%, #991b1b 100%); color: #ffffff; padding: 30px 20px; text-align: center; }
        .header h1 { margin: 0; font-size: 24px; font-weight: 600; }
        .header .icon { font-size: 48px; margin-bottom: 10px; }
        .content { padding: 30px; }
        .alert-box { background: #fef2f2; border-left: 4px solid #dc2626; padding: 15px; margin: 20px 0; border-radius: 4px; }
        .alert-box h2 { color: #dc2626; margin: 0 0 10px 0; font-size: 18px; }
        .alert-details { background: #f9fafb; padding: 15px; border-radius: 4px; margin: 20px 0; }
        .alert-details p { margin: 8px 0; }
        .alert-details strong { color: #1f2937; }
        .action-button { display: inline-block; background: #dc2626; color: #ffffff; padding: 12px 30px; text-decoration: none; border-radius: 6px; margin: 20px 0; font-weight: 600; }
        .action-button:hover { background: #b91c1c; }
        .footer { background: #f9fafb; padding: 20px; text-align: center; color: #6b7280; font-size: 14px; border-top: 1px solid #e5e7eb; }
        .footer p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="icon">🚨</div>
            <h1>Critical Alert</h1>
        </div>
        
        <div class="content">
            <div class="alert-box">
                <h2>{{ $alert->title }}</h2>
                <p>{{ $alert->message }}</p>
            </div>

            <div class="alert-details">
                <p><strong>Alert Type:</strong> {{ ucfirst($alert->type ?? 'General') }}</p>
                <p><strong>Severity:</strong> <span style="color: #dc2626; font-weight: bold;">CRITICAL</span></p>
                <p><strong>Created:</strong> {{ $alert->created_at->format('M d, Y h:i A') }}</p>
                @if($alert->client)
                <p><strong>Related Client:</strong> {{ $alert->client->name }}</p>
                @endif
            </div>

            <p style="color: #6b7280; margin: 20px 0;">
                This alert requires immediate attention. Please review and take appropriate action as soon as possible.
            </p>

            <div style="text-align: center;">
                <a href="{{ config('app.url') }}/alerts" class="action-button">
                    View Alert Details
                </a>
            </div>
        </div>

        <div class="footer">
            <p>You're receiving this because you have critical alerts enabled.</p>
            <p>{{ config('app.name') }} - Client Trust & Relationship Risk Monitor</p>
            <p>&copy; {{ date('Y') }} All rights reserved.</p>
        </div>
    </div>
</body>
</html>
