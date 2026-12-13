{{-- Favicons & app icons (generated from public/images/logo-mark.svg). A favicon uploaded in Admin → Settings → General takes priority. --}}
@php($customFavicon = \App\Support\Branding::customFavicon())
@if($customFavicon)
    <link rel="icon" href="{{ $customFavicon }}">
@else
    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
@endif
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">
