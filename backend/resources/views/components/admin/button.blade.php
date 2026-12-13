@props(['variant' => 'primary', 'href' => null])
@php($classes = [
    'primary' => 'bg-brand-600 text-white hover:bg-brand-700 focus-visible:ring-brand-500',
    'secondary' => 'border border-slate-300 bg-white text-slate-700 hover:bg-slate-50 focus-visible:ring-brand-500',
    'danger' => 'bg-red-600 text-white hover:bg-red-700 focus-visible:ring-red-500',
    'accent' => 'bg-accent-500 text-white hover:bg-accent-600 focus-visible:ring-accent-500',
][$variant].' inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold shadow-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 disabled:opacity-60')
@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $classes]) }}>{{ $slot }}</button>
@endif
