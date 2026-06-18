<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: Arial, sans-serif; background: #f8fafc; padding: 40px; }
        .card { background: white; border-radius: 12px; padding: 32px; max-width: 480px; margin: 0 auto; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        h2 { color: #1e293b; margin-bottom: 4px; }
        p { color: #64748b; font-size: 14px; }
        .amount { font-size: 28px; font-weight: bold; color: #2563eb; margin: 16px 0; }
        .qr { margin: 24px auto; }
        .note { font-size: 12px; color: #94a3b8; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Payment Request</h2>
        <p>Hi {{ $sellerName }}, scan the QR code below to confirm your payment.</p>
        <div class="amount">Rp {{ number_format($total, 0, ',', '.') }}</div>
        <div class="qr">
            <img src="{{ $message->embedData(base64_decode($qrCodePng), 'qrcode.png', 'image/png') }}" width="250" height="250">    
        </div>
        <p>Point your camera at the QR code to open the payment confirmation page.</p>
        <p class="note">This QR code expires in 10 minutes. Do not share it with anyone.</p>
    </div>
</body>
</html>