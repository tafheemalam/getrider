@extends('layouts.admin')
@section('title', 'Homepage')
@section('content')
<p class="mb-5 text-sm text-slate-600">The homepage shows these sections from top to bottom. Click a section to edit its text, images and buttons. Services and testimonials themselves are managed in their own menus.</p>
<div class="space-y-3">
    @foreach($sections as $section)
        <a href="{{ route('admin.sections.edit', $section) }}" class="flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-brand-300 hover:shadow-md">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 font-bold text-brand-700">{{ $loop->iteration }}</span>
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-slate-900">{{ $section->name }}</p>
                <p class="truncate text-sm text-slate-500">{{ $section->heading ?: '—' }}</p>
            </div>
            @unless($section->is_active)<span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Hidden</span>@endunless
            <span class="text-sm font-semibold text-brand-700">Edit →</span>
        </a>
    @endforeach
</div>
@endsection
