@php
    $companyName = \App\Models\SiteSetting::get('company_name', 'GetRider');
    $newInquiries = \App\Models\ContactInquiry::where('status', 'new')->count();
    $nav = [
        ['Dashboard', 'admin.dashboard', [], 'admin.dashboard', 'M3 12l2-2 7-7 7 7 2 2M5 10v10h5v-6h4v6h5V10'],
        ['Inquiries', 'admin.inquiries.index', [], 'admin.inquiries.*', 'M3 8l9 6 9-6M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z'],
        ['Homepage', 'admin.sections.index', [], 'admin.sections.*', 'M4 5h16v4H4zM4 13h7v6H4zM15 13h5v6h-5z'],
        ['Services', 'admin.services.index', [], 'admin.services.*', 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'],
        ['Testimonials', 'admin.testimonials.index', [], 'admin.testimonials.*', 'M8 10h8M8 14h5M21 12c0 4.4-4 8-9 8a9.9 9.9 0 01-4-.8L3 20l1.3-3.9A7.4 7.4 0 013 12c0-4.4 4-8 9-8s9 3.6 9 8z'],
        ['SEO', 'admin.seo.edit', [], 'admin.seo.*', 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z'],
    ];
    $settingsNav = [
        ['General', 'general'], ['Social Media', 'social'], ['Footer', 'footer'], ['Configuration', 'config'],
    ];
@endphp
<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') · {{ $companyName }} Admin</title>
    @include('partials.favicons')
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full text-slate-800 antialiased">
<div class="min-h-full">
    {{-- Sidebar --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-64 -translate-x-full bg-brand-900 text-slate-200 transition-transform lg:translate-x-0">
        <div class="flex h-16 items-center gap-2 px-6 border-b border-white/10">
            <img src="/images/logo-mark.svg" alt="" class="h-8 w-8" width="32" height="32">
            <span class="font-logo text-xl font-bold text-white">Get Rider</span>
            <span class="rounded bg-white/10 px-2 py-0.5 text-xs">Admin</span>
        </div>
        <nav class="space-y-1 p-4 text-sm" aria-label="Admin">
            @foreach($nav as [$label, $route, $params, $pattern, $icon])
                <a href="{{ route($route, $params) }}"
                   class="flex items-center gap-3 rounded-lg px-3 py-2 {{ request()->routeIs($pattern) ? 'bg-white/10 text-white font-semibold' : 'hover:bg-white/5' }}">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                    <span class="flex-1">{{ $label }}</span>
                    @if($label === 'Inquiries' && $newInquiries)
                        <span class="rounded-full bg-accent-500 px-2 text-xs font-bold text-white">{{ $newInquiries }}</span>
                    @endif
                </a>
            @endforeach
            <p class="px-3 pt-5 pb-1 text-xs uppercase tracking-wider text-slate-400">Settings</p>
            @foreach($settingsNav as [$label, $group])
                <a href="{{ route('admin.settings.edit', $group) }}"
                   class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.settings.*') && request()->route('group') === $group ? 'bg-white/10 text-white font-semibold' : 'hover:bg-white/5' }}">{{ $label }}</a>
            @endforeach
            <a href="{{ route('admin.profile.edit') }}"
               class="block rounded-lg px-3 py-2 {{ request()->routeIs('admin.profile.*') ? 'bg-white/10 text-white font-semibold' : 'hover:bg-white/5' }}">My Account</a>
        </nav>
    </aside>
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

    <div class="lg:pl-64">
        <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6">
            <button type="button" id="sidebar-toggle" class="rounded-lg p-2 hover:bg-slate-100 lg:hidden" aria-label="Open menu">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <h1 class="flex-1 truncate text-lg font-semibold">@yield('title', 'Dashboard')</h1>
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden text-sm font-medium text-brand-700 hover:underline sm:inline">View website ↗</a>
            <span class="hidden text-sm text-slate-500 md:inline">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button class="rounded-lg border border-slate-200 px-3 py-1.5 text-sm hover:bg-slate-100">Log out</button>
            </form>
        </header>

        <main class="mx-auto max-w-6xl p-4 sm:p-6 lg:p-8">
            <x-admin.flash />
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
