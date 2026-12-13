<!DOCTYPE html>
<html lang="en-PK">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    @if($seo['keywords'])
    <meta name="keywords" content="{{ $seo['keywords'] }}">
    @endif
    <meta name="robots" content="{{ app()->isProduction() ? $seo['robots'] : 'noindex, nofollow' }}">
    <link rel="canonical" href="{{ $seo['canonical'] }}">
    <meta name="theme-color" content="#0b1f4b">
    <meta name="geo.region" content="PK-SD">
    <meta name="geo.placename" content="Karachi">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_PK">
    <meta property="og:site_name" content="{{ $payload['site']['company_name'] }}">
    <meta property="og:title" content="{{ $seo['og_title'] }}">
    <meta property="og:description" content="{{ $seo['og_description'] }}">
    <meta property="og:url" content="{{ $seo['canonical'] }}">
    <meta property="og:image" content="{{ $seo['og_image'] }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['og_title'] }}">
    <meta name="twitter:description" content="{{ $seo['og_description'] }}">
    <meta name="twitter:image" content="{{ $seo['og_image'] }}">

    @include('partials.favicons')

    @foreach($seo['json_ld'] as $schema)
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @endforeach

    @if($assets)
        @foreach($assets['css'] as $css)
        <link rel="stylesheet" href="{{ $css }}">
        @endforeach
        @foreach($assets['preload'] as $file)
        <link rel="modulepreload" href="{{ $file }}">
        @endforeach
    @endif
</head>
<body>
    @if($previewingMaintenance)
        <div style="background:#b45309;color:#fff;text-align:center;padding:6px;font:14px system-ui">
            Maintenance mode is ON — only logged-in admins can see this page.
        </div>
    @endif

    <div id="root">
        {{-- Server-rendered fallback for crawlers and visitors without JavaScript. Replaced by React on load. --}}
        @php($hero = $payload['sections']['hero'] ?? [])
        <main style="max-width:860px;margin:0 auto;padding:48px 20px;font-family:system-ui,sans-serif;color:#0f172a">
            <h1>{{ $hero['heading'] ?? $payload['site']['company_name'] }}</h1>
            <p>{{ $hero['content'] ?? '' }}</p>
            <p>
                <a href="tel:{{ $payload['site']['phone_link'] }}">Call {{ $payload['site']['phone'] }}</a> ·
                <a href="https://wa.me/{{ $payload['site']['whatsapp_number'] }}?text={{ rawurlencode($payload['site']['whatsapp_message']) }}">Book a rider on WhatsApp</a>
            </p>
            @if(!empty($payload['sections']['about']['heading']))
                <h2>{{ $payload['sections']['about']['heading'] }}</h2>
                <p>{{ $payload['sections']['about']['content'] }}</p>
            @endif
            <h2>{{ $payload['sections']['services']['heading'] ?? 'Our Services' }}</h2>
            <ul>
                @foreach($payload['services'] as $service)
                    <li><strong>{{ $service['title'] }}</strong> — {{ $service['short_description'] }}</li>
                @endforeach
            </ul>
            <p>{{ $payload['site']['company_name'] }} · {{ $payload['site']['address'] }}</p>
        </main>
    </div>

    <script>window.__GETRIDER__ = {{ Js::from($payload) }};</script>

    @if($assets)
        @foreach($assets['js'] as $js)
        <script type="module" src="{{ $js }}"></script>
        @endforeach
    @elseif(config('app.debug'))
        <div style="position:fixed;bottom:0;left:0;right:0;background:#fef3c7;padding:10px;font:14px system-ui;text-align:center">
            Frontend build not found. Run <code>npm run build</code> in <code>frontend/</code>, or open the Vite dev server (http://localhost:5173).
        </div>
    @endif
</body>
</html>
