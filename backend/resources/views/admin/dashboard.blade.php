@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
@if($maintenance)
    <div class="mb-6 rounded-xl border border-amber-300 bg-amber-50 p-4 text-sm text-amber-900">
        <strong>Maintenance mode is ON.</strong> Visitors see a “back soon” page.
        <a href="{{ route('admin.settings.edit', 'config') }}" class="font-semibold underline">Turn it off</a>
    </div>
@endif

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    @foreach([
        ['Total inquiries', $stats['inquiries'], route('admin.inquiries.index'), 'text-brand-700', null],
        ['New inquiries', $stats['new'], route('admin.inquiries.index', ['status' => 'new']), 'text-accent-600', $stats['contacted'].' contacted · '.$stats['resolved'].' resolved'],
        ['Services', $stats['services'], route('admin.services.index'), 'text-brand-700', $stats['active_services'].' shown on website'],
        ['Testimonials', $stats['testimonials'], route('admin.testimonials.index'), 'text-brand-700', $stats['active_testimonials'].' shown on website'],
    ] as [$label, $value, $link, $color, $sub])
        <a href="{{ $link }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-3xl font-bold {{ $color }}">{{ number_format($value) }}</p>
            @if($sub)<p class="mt-1 text-xs text-slate-500">{{ $sub }}</p>@endif
        </a>
    @endforeach
</div>

<x-admin.card title="Recent inquiries" class="mt-6">
    @if($recent->isEmpty())
        <p class="text-sm text-slate-500">No inquiries yet. Messages sent through the website contact form will appear here.</p>
    @else
        <div class="-mx-5 overflow-x-auto sm:-mx-6">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-5 py-3 sm:px-6">Name</th><th class="px-3 py-3">Phone</th><th class="px-3 py-3">Subject</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Received</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($recent as $inquiry)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium sm:px-6"><a class="hover:underline" href="{{ route('admin.inquiries.show', $inquiry) }}">{{ $inquiry->name }}</a></td>
                            <td class="px-3 py-3 whitespace-nowrap">{{ $inquiry->phone }}</td>
                            <td class="px-3 py-3">{{ \Illuminate\Support\Str::limit($inquiry->subject, 40) }}</td>
                            <td class="px-3 py-3"><x-admin.status-badge :status="$inquiry->status" /></td>
                            <td class="px-3 py-3 whitespace-nowrap text-slate-500">{{ $inquiry->created_at->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <a href="{{ route('admin.inquiries.index') }}" class="mt-4 inline-block text-sm font-semibold text-brand-700 hover:underline">View all inquiries →</a>
    @endif
</x-admin.card>

<div class="mt-6 grid gap-4 md:grid-cols-3">
    <a href="{{ route('admin.sections.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-brand-300"><p class="font-semibold">Edit homepage</p><p class="mt-1 text-sm text-slate-500">Hero, About, How It Works, CTA and more.</p></a>
    <a href="{{ route('admin.settings.edit', 'general') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-brand-300"><p class="font-semibold">Contact details & logo</p><p class="mt-1 text-sm text-slate-500">Phone, WhatsApp, address, logo, favicon.</p></a>
    <a href="{{ route('admin.seo.edit') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:border-brand-300"><p class="font-semibold">SEO settings</p><p class="mt-1 text-sm text-slate-500">Google title, description and sharing image.</p></a>
</div>
@endsection
