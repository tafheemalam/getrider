<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    @include('partials.favicons')
    <title>@yield('code') · {{ config('app.name') }}</title>
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;background:#f8fafc;color:#0f172a;padding:24px;text-align:center}
        .code{font-size:4rem;font-weight:800;color:#0b1f4b;margin:0}.brand{color:#fb6c1e}
        p{color:#475569;max-width:460px;line-height:1.6}
        .logo{display:flex;align-items:center;justify-content:center;gap:10px;margin:0 auto 8px;font:700 1.5rem Poppins,system-ui,sans-serif;color:#0a0a0a}
        a{display:inline-block;margin-top:12px;padding:12px 22px;border-radius:999px;background:#fb6c1e;color:#fff;text-decoration:none;font-weight:600}
    </style>
</head>
<body>
<div>
    <p class="logo"><img src="/images/logo-mark.svg" alt="" width="40" height="40"><span>Get Rider</span></p>
    <p class="code">@yield('code')</p>
    <p>@yield('message')</p>
    <a href="{{ url('/') }}">Back to home</a>
</div>
</body>
</html>
