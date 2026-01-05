<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest SOS Alert</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .alert-box { background: #fee2e2; border-left: 4px solid #dc2626; padding: 20px; margin: 20px 0; }
        .header { color: #dc2626; font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .info-section { background: #f3f4f6; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .label { font-weight: bold; color: #555; }
        .message-box { background: #fffbeb; border-left: 4px solid #f59e0b; padding: 15px; margin: 15px 0; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">🚨 EMERGENCY SOS ALERT</div>

        <p>You are receiving this emergency alert from <strong>{{ $name }}</strong> via WanderLink's Guest SOS service.</p>

        <div class="alert-box">
            <strong>URGENT:</strong> This person has triggered an emergency SOS alert and needs immediate assistance.
        </div>

        <div class="info-section">
            <p><span class="label">Name:</span> {{ $name }}</p>
            <p><span class="label">Phone:</span> {{ $phone }}</p>
            <p><span class="label">Email:</span> {{ $email }}</p>
            <p><span class="label">Time:</span> {{ $timestamp }}</p>
        </div>

        @if($message)
        <div class="message-box">
            <p><span class="label">Message:</span></p>
            <p>{{ $message }}</p>
        </div>
        @endif

        <p><strong>Please contact them immediately using the phone number provided above.</strong></p>

        <div class="footer">
            <p>This is an automated emergency alert from WanderLink Guest SOS.</p>
            <p>IP Address: {{ $ipAddress }}</p>
            <p>Alert sent: {{ date('Y-m-d H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
