<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('store.name'))</title>
</head>
<body style="margin:0;padding:0;background:#f3f7f4;font-family:Arial,Helvetica,sans-serif;color:#1c2822;">

    {{-- Preview text shown next to the subject in the inbox --}}
    <div style="display:none;max-height:0;overflow:hidden;opacity:0;">@yield('preheader')</div>

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f3f7f4;padding:24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="width:100%;max-width:600px;">

                    <tr>
                        <td style="background:#138a4f;border-radius:16px 16px 0 0;padding:24px 28px;color:#ffffff;">
                            <div style="font-size:22px;font-weight:bold;">🛒 {{ config('store.name') }}</div>
                            <div style="font-size:12px;letter-spacing:1px;text-transform:uppercase;opacity:.85;margin-top:2px;">{{ config('store.tagline') }}</div>
                        </td>
                    </tr>

                    <tr>
                        <td style="background:#ffffff;border:1px solid #e3ece6;border-top:0;border-radius:0 0 16px 16px;padding:28px;">
                            @yield('content')
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:20px 10px;font-size:12px;line-height:1.7;color:#6b7a72;">
                            <strong style="color:#1c2822;">{{ config('store.name') }}</strong><br>
                            {{ config('store.address') }}<br>
                            @if (config('store.phone')) Phone: {{ config('store.phone') }} &nbsp;|&nbsp; @endif
                            <a href="mailto:{{ config('store.email') }}" style="color:#138a4f;">{{ config('store.email') }}</a><br>
                            &copy; {{ date('Y') }} {{ config('store.name') }}. All Rights Reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>