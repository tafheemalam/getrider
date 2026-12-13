@props(['status'])
@php($classes = ['new' => 'bg-accent-100 text-accent-700', 'contacted' => 'bg-sky-100 text-sky-700', 'resolved' => 'bg-emerald-100 text-emerald-700'][$status] ?? 'bg-slate-100 text-slate-700')
<span {{ $attributes->merge(['class' => "inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold $classes"]) }}>{{ config("getrider.inquiry_statuses.$status", ucfirst($status)) }}</span>
