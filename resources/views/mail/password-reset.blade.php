<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ __('notifications.password_reset.subject', ['app' => config('app.name')]) }}</title>
</head>
<body style="margin:0;padding:0;background-color:#0a0a0a;font-family:'Segoe UI',Tahoma,Arial,sans-serif;color:#fafafa;line-height:1.6;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#0a0a0a;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:480px;background-color:#171717;border:1px solid #262626;border-radius:12px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 28px 20px;text-align:center;border-bottom:1px solid #262626;">
                            <div style="display:inline-block;width:40px;height:40px;background-color:#16a34a;border-radius:8px;line-height:40px;font-size:18px;font-weight:700;color:#ffffff;margin-bottom:12px;">ف</div>
                            <div style="font-size:18px;font-weight:600;color:#fafafa;">{{ config('app.name') }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px;">
                            <p style="margin:0 0 16px;font-size:16px;color:#fafafa;">
                                {{ __('notifications.password_reset.greeting', ['name' => $user->name]) }}
                            </p>
                            <p style="margin:0 0 24px;font-size:14px;color:#a3a3a3;">
                                {{ __('notifications.password_reset.intro', ['app' => config('app.name')]) }}
                            </p>
                            <table role="presentation" cellspacing="0" cellpadding="0" style="margin:0 auto 24px;">
                                <tr>
                                    <td style="border-radius:8px;background-color:#16a34a;">
                                        <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" style="display:inline-block;padding:12px 24px;font-size:14px;font-weight:600;color:#ffffff;text-decoration:none;">
                                            {{ __('notifications.password_reset.action') }}
                                        </a>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:0 0 16px;font-size:13px;color:#737373;">
                                {{ __('notifications.password_reset.expire', ['count' => $expireMinutes]) }}
                            </p>
                            <p style="margin:0 0 16px;font-size:13px;color:#737373;">
                                {{ __('notifications.password_reset.ignore') }}
                            </p>
                            <p style="margin:0;font-size:12px;color:#525252;word-break:break-all;">
                                {{ $url }}
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 28px 24px;border-top:1px solid #262626;text-align:center;font-size:12px;color:#525252;">
                            {{ __('notifications.password_reset.footer', ['app' => config('app.name')]) }}
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
