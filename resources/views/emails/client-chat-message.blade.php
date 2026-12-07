<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Client Chat Message</title>
</head>
<body style="font-family: Arial, sans-serif; color: #18181b; background-color: #fbf7f0; padding: 24px;">
    <div style="max-width: 560px; margin: 0 auto; background: #ffffff; border: 1px solid #e7e5e4; border-radius: 16px; padding: 24px;">
        <h2 style="margin-top: 0; color: #b4533c;">New Message from Dog Rehoming Client</h2>
        <p style="font-size: 14px; line-height: 1.5;">
            <strong>From:</strong> {{ $chatMessage->sender_name }} ({{ $chatMessage->sender_email }})<br>
            @if ($chatMessage->subject)
                <strong>Subject:</strong> {{ $chatMessage->subject }}<br>
            @endif
            <strong>Sent At:</strong> {{ ($chatMessage->created_at ?? now())->format('M d, Y H:i') }}
        </p>
        <div style="margin-top: 16px; padding: 16px; background: #fbf7f0; border-radius: 12px; border: 1px solid #e7e5e4; font-size: 14px; line-height: 1.6; white-space: pre-line;">{{ $chatMessage->message }}</div>
        <p style="margin-top: 16px; font-size: 12px; color: #71717a;">
            Reply directly to this email to respond to {{ $chatMessage->sender_name }}.
        </p>
    </div>
</body>
</html>
