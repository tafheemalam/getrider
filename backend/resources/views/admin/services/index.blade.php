@extends('layouts.admin')
@section('title', 'Services')
@section('content')
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-sm text-slate-600">Services appear on the website in this order. Hidden services are kept but not shown.</p>
    <x-admin.button :href="route('admin.services.create')">+ Add service</x-admin.button>
</div>

@if($services->isEmpty())
    <x-admin.card><p class="text-sm text-slate-500">No services yet.</p></x-admin.card>
@else
<div class="space-y-3">
    @foreach($services as $service)
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
            <div class="flex items-center gap-1 sm:flex-col">
                <form method="POST" action="{{ route('admin.services.move', $service) }}">@csrf @method('PATCH')<input type="hidden" name="direction" value="up">
                    <button class="rounded p-1 text-slate-500 hover:bg-slate-100 disabled:opacity-30" @disabled($loop->first) aria-label="Move up">▲</button></form>
                <form method="POST" action="{{ route('admin.services.move', $service) }}">@csrf @method('PATCH')<input type="hidden" name="direction" value="down">
                    <button class="rounded p-1 text-slate-500 hover:bg-slate-100 disabled:opacity-30" @disabled($loop->last) aria-label="Move down">▼</button></form>
            </div>
            <div class="flex h-16 w-24 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-brand-50 text-xs font-semibold text-brand-700">
                @if($service->image)<img src="{{ \App\Support\Media::url($service->image) }}" alt="" class="h-full w-full object-cover">@else{{ config('getrider.icons.'.$service->icon, 'No image') }}@endif
            </div>
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-slate-900">{{ $service->title }}
                    @unless($service->is_active)<span class="ml-2 rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold text-slate-600">Hidden</span>@endunless
                </p>
                <p class="line-clamp-2 text-sm text-slate-500">{{ $service->short_description }}</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.services.toggle', $service) }}">@csrf @method('PATCH')
                    <x-admin.button variant="secondary">{{ $service->is_active ? 'Hide' : 'Show' }}</x-admin.button></form>
                <x-admin.button variant="secondary" :href="route('admin.services.edit', $service)">Edit</x-admin.button>
                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" data-confirm="Delete “{{ $service->title }}”? This cannot be undone.">@csrf @method('DELETE')
                    <x-admin.button variant="danger">Delete</x-admin.button></form>
            </div>
        </div>
    @endforeach
</div>
@endif
@endsection
