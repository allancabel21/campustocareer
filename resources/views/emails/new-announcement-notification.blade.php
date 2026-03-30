<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Announcement</title>
</head>
<body style="font-family: Arial, sans-serif; color: #1f2937; background: #f9fafb; padding: 20px;">
    <div style="max-width: 640px; margin: 0 auto; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
        <div style="background: #2563eb; color: #ffffff; padding: 20px;">
            <h2 style="margin: 0;">New Announcement</h2>
        </div>
        <div style="padding: 20px;">
            <p style="margin-top: 0;">Hello,</p>
            <p>A new announcement has been posted on the Alumni Portal.</p>
            <h3 style="margin: 12px 0; color: #111827;">{{ $announcement['title'] ?? 'New Announcement' }}</h3>
            <p style="white-space: pre-wrap; line-height: 1.6;">{{ $announcement['content'] ?? '' }}</p>
            @if(!empty($announcement['type']))
                <p><strong>Type:</strong> {{ ucfirst($announcement['type']) }}</p>
            @endif
            @if(!empty($announcement['priority']))
                <p><strong>Priority:</strong> {{ ucfirst($announcement['priority']) }}</p>
            @endif
            <p style="margin-top: 24px;">View more in the portal.</p>
        </div>
        <div style="padding: 16px; background: #f3f4f6; color: #6b7280; text-align: center; font-size: 12px;">
            This is an automated notification. Please do not reply.
        </div>
    </div>
</body>
</html>






