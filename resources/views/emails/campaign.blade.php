<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $campaign->subject }}</title>
</head>
<body style="margin:0;background:#eef6f1;color:#1d2b24;font-family:Arial,sans-serif;">
    <div style="display:none;max-height:0;overflow:hidden;">{{ $campaign->preview_text }}</div>
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#eef6f1;padding:28px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="620" cellspacing="0" cellpadding="0" style="width:620px;max-width:100%;background:#ffffff;border-radius:8px;border-top:4px solid #E5A823;overflow:hidden;">
                    @if($campaign->imageUrl())
                    <tr>
                        <td>
                            <img src="{{ $campaign->imageUrl() }}" alt="" width="620" style="width:100%;display:block;border:0;">
                        </td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 18px;color:#198754;font-size:14px;">{{ $campaign->from_name }}</p>
                            <h1 style="margin:0 0 18px;font-size:28px;line-height:1.25;color:#0b1e16;">{{ $campaign->subject }}</h1>
                            <div style="font-size:16px;line-height:1.7;color:#374151;">
                                {!! str_contains($campaign->body ?? '', '<') ? $campaign->body : nl2br(e($campaign->body ?? '')) !!}
                            </div>

                            @if($campaign->button_label && $campaign->clickUrl($recipient->tracking_token))
                            <p style="margin:28px 0;">
                                <a href="{{ $campaign->clickUrl($recipient->tracking_token) }}" style="display:inline-block;background:#0F5132;color:#ffffff;text-decoration:none;padding:13px 22px;border-radius:4px;font-weight:bold;">{{ $campaign->button_label }}</a>
                            </p>
                            @endif

                            <p style="margin:28px 0 0;color:#6b7280;font-size:13px;line-height:1.6;">
                                You are receiving this because you subscribed to THSIN updates.
                                <a href="{{ route('newsletter.unsubscribe', $recipient->subscriber?->unsubscribe_token ?? $recipient->tracking_token) }}" style="color:#6b7280;">Unsubscribe</a>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <img src="{{ route('email-campaigns.open', $recipient->tracking_token) }}" alt="" width="1" height="1" style="display:none;">
</body>
</html>
