<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <title>{{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <style>
        body {
            background-color: #F1F5F9;
            font-family: Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
        }
        .wrapper { background-color: #F1F5F9; }
        .inner-body {
            background-color: #ffffff;
            border-radius: 8px;
            border: 1px solid #E2E8F0;
            overflow: hidden;
        }
        .accent-bar {
            height: 3px;
            background-color: #1E40AF;
        }
        .content-cell {
            padding: 36px 40px;
            color: #334155;
            font-size: 15px;
            line-height: 1.75;
        }
        .divider {
            height: 1px;
            background-color: #F1F5F9;
            margin: 0 40px;
        }
        .subcopy-cell {
            padding: 20px 40px 32px;
            font-size: 12px;
            color: #94A3B8;
            line-height: 1.6;
        }
        .button {
            background-color: #1D4ED8 !important;
            border-radius: 6px !important;
        }
        .footer {
            color: #94A3B8;
            font-size: 11px;
            text-align: center;
            padding: 20px 0 8px;
            line-height: 1.7;
        }
        .footer a { color: #94A3B8; text-decoration: underline; }

        @media only screen and (max-width: 600px) {
            .inner-body { width: 100% !important; }
            .content-cell { padding: 28px 24px !important; }
            .subcopy-cell { padding: 16px 24px 28px !important; }
            .divider { margin: 0 24px; }
        }
        @media only screen and (max-width: 500px) {
            .button { width: 100% !important; text-align: center !important; }
        }
    </style>
    {!! $head ?? '' !!}
</head>
<body>

<table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="center" style="padding: 32px 16px;">
<table class="content" width="560" cellpadding="0" cellspacing="0" role="presentation">

    {!! $header ?? '' !!}

    <!-- Email Body -->
    <tr>
    <td class="body" width="100%" cellpadding="0" cellspacing="0">
    <table class="inner-body" align="center" width="560" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Accent top bar -->
        <tr><td class="accent-bar"></td></tr>
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                {!! Illuminate\Mail\Markdown::parse($slot) !!}
            </td>
        </tr>
        <!-- Divider + subcopy -->
        @if (!empty($subcopy))
        <tr><td><div class="divider"></div></td></tr>
        <tr>
            <td class="subcopy-cell">
                {!! $subcopy !!}
            </td>
        </tr>
        @endif
    </table>
    </td>
    </tr>

    {!! $footer ?? '' !!}

</table>
</td>
</tr>
</table>

</body>
</html>
