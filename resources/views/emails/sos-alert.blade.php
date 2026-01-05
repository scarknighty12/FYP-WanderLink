<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SOS Alert</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 0 auto; padding: 20px; }
        .alert-box { background: #fee2e2; border-left: 4px solid #dc2626; padding: 20px; margin: 20px 0; }
        .header { color: #dc2626; font-size: 24px; font-weight: bold; margin-bottom: 10px; }
        .info-section { background: #f3f4f6; padding: 15px; border-radius: 8px; margin: 15px 0; }
        .label { font-weight: bold; color: #555; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #e5e7eb; font-size: 12px; color: #777; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">🚨 EMERGENCY SOS ALERT</div>

        <p>Dear <strong>{{ $recipientName }}</strong>,</p>

        <div class="alert-box">
            <strong>URGENT:</strong> You are receiving this emergency alert because you are listed as an emergency contact for <strong>{{ $senderName }}</strong> on WanderLink.
        </div>

        <div class="info-section">
            <p><span class="label">From:</span> {{ $senderName }}</p>
            <p><span class="label">Contact:</span> {{ $senderContact }}</p>
            <p><span class="label">Time:</span> {{ $timestamp }}</p>
        </div>

        <p><strong>Please try to contact them immediately to ensure their safety.</strong></p>

        <div class="footer">
            <p>This is an automated emergency alert from WanderLink.</p>
            <p>Alert sent: {{ date('Y-m-d H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
