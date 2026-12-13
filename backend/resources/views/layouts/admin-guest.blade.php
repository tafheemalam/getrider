<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') · GetRider Admin</title>
    @include('partials.favicons')
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full items-center justify-center bg-gradient-to-br from-brand-900 via-brand-800 to-brand-700 p-4 antialiased">
    <div class="w-full max-w-md">
        <p class="mb-6 flex items-center justify-center gap-3">
            <img src="/images/logo-mark.svg" alt="" class="h-12 w-12" width="48" height="48">
            <span class="font-logo text-3xl font-bold text-white">Get Rider</span>
        </p>
        <div class="rounded-2xl bg-white p-8 shadow-2xl">
            <h1 class="mb-1 text-xl font-bold text-slate-900">@yield('title')</h1>
            @hasSection('subtitle')<p class="mb-6 text-sm text-slate-500">@yield('subtitle')</p>@endif
            @if (session('status'))
                <div class="mb-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('status') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>
