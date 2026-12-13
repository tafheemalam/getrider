<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    @include('partials.favicons')
    <title>{{ $companyName }} — Back soon</title>
    <style>
        body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;background:#0b1f4b;color:#fff;padding:24px}
        .card{max-width:520px;text-align:center}
        h1{font-size:2rem;margin:0 0 12px}.brand{color:#fb6c1e}
        .logo{display:flex;align-items:center;justify-content:center;gap:12px;font-family:Poppins,system-ui,sans-serif}
        p{color:#cbd5e1;line-height:1.6}
        a{display:inline-block;margin:8px;padding:12px 22px;border-radius:999px;text-decoration:none;font-weight:600}
        .wa{background:#25d366;color:#06301a}.call{background:#fb6c1e;color:#fff}
    </style>
</head>
<body>
<div class="card">
    <h1 class="logo"><img src="/images/logo-mark.svg" alt="" width="48" height="48"><span>Get Rider</span></h1>
    <p>{{ $message }}</p>
    <a class="wa" href="{{ $whatsapp }}" rel="noopener">WhatsApp us</a>
    <a class="call" href="tel:{{ $phoneLink }}">Call {{ $phone }}</a>
</div>
</body>
</html>
