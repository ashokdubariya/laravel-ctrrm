@extends('emails.layout')

@section('title', 'Daily Digest')
@section('header', 'Daily Digest')

@section('content')
    <p>Good morning!</p>
    
    <p>Here's your daily summary of client relationship activities:</p>

    @if(isset($stats))
        <!-- Critical Alerts -->
        @if($stats['critical_alerts'] > 0)
        <div class="warning-box">
            <p style="margin: 0;"><strong>{{ $stats['critical_alerts'] }} Critical Alert(s)</strong> require immediate attention</p>
        </div>
        @endif

        <!-- Commitments Due Today -->
        @if($stats['commitments_due_today'] > 0)
        <div class="info-box">
            <p style="margin: 0;"><strong>{{ $stats['commitments_due_today'] }} Commitment(s)</strong> are due today</p>
        </div>
        @endif

        <!-- Health Score Drops -->
        @if($stats['health_drops'] > 0)
        <div class="warning-box">
            <p style="margin: 0;"><strong>{{ $stats['health_drops'] }} Client(s)</strong> experienced health score drops</p>
        </div>
        @endif

        <!-- At-Risk Clients -->
        @if($stats['at_risk_clients'] > 0)
        <div class="warning-box">
            <p style="margin: 0;"><strong>{{ $stats['at_risk_clients'] }} Client(s)</strong> are currently at risk</p>
        </div>
        @endif

        <!-- Overall Summary -->
        <h2 style="margin-top: 30px;">Quick Stats</h2>
        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            <tr style="background: #f9fafb;">
                <td style="padding: 10px; border: 1px solid #e5e7eb;">Active Clients</td>
                <td style="padding: 10px; border: 1px solid #e5e7eb; text-align: right;"><strong>{{ $stats['total_clients'] ?? 0 }}</strong></td>
            </tr>
            <tr>
                <td style="padding: 10px; border: 1px solid #e5e7eb;">Pending Commitments</td>
                <td style="padding: 10px; border: 1px solid #e5e7eb; text-align: right;"><strong>{{ $stats['pending_commitments'] ?? 0 }}</strong></td>
            </tr>
            <tr style="background: #f9fafb;">
                <td style="padding: 10px; border: 1px solid #e5e7eb;">Recent Interactions</td>
                <td style="padding: 10px; border: 1px solid #e5e7eb; text-align: right;"><strong>{{ $stats['recent_interactions'] ?? 0 }}</strong></td>
            </tr>
        </table>
    @else
        <div class="success-box">
            <p style="margin: 0;">All systems running smoothly. No critical alerts at this time.</p>
        </div>
    @endif

    <div style="text-align: center; margin-top: 30px;">
        <a href="{{ config('app.url') }}/dashboard" class="button">
            View Full Dashboard
        </a>
    </div>

    <p style="color: #6b7280; margin-top: 30px;">
        This is an automated daily digest. To manage your email preferences, visit your account settings.
    </p>
@endsection

@section('footer')
    <p style="font-size: 12px; color: #9ca3af;">
        To unsubscribe from daily digests, please update your notification preferences in the app settings.
    </p>
@endsection
