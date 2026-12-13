@extends('layouts.admin')
@section('title', 'Testimonials')
@section('content')
<div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <p class="text-sm text-slate-600">Only enabled testimonials appear on the website. The section is hidden automatically when none are enabled. Please publish genuine customer feedback only.</p>
    <x-admin.button :href="route('admin.testimonials.create')" class="shrink-0">+ Add testimonial</x-admin.button>
</div>
<div class="space-y-3">
    @forelse($testimonials as $t)
        <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:flex-row sm:items-center">
            <div class="min-w-0 flex-1">
                <p class="font-semibold text-slate-900">{{ $t->name }}
                    <span class="ml-2 rounded-full px-2 py-0.5 text-xs font-semibold {{ $t->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">{{ $t->is_active ? 'Enabled' : 'Disabled' }}</span>
                </p>
                @if($t->designation)<p class="text-xs text-slate-500">{{ $t->designation }}</p>@endif
                <p class="mt-1 line-clamp-2 text-sm text-slate-600">“{{ $t->message }}”</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.testimonials.toggle', $t) }}">@csrf @method('PATCH')
                    <x-admin.button variant="secondary">{{ $t->is_active ? 'Disable' : 'Enable' }}</x-admin.button></form>
                <x-admin.button variant="secondary" :href="route('admin.testimonials.edit', $t)">Edit</x-admin.button>
                <form method="POST" action="{{ route('admin.testimonials.destroy', $t) }}" data-confirm="Delete this testimonial?">@csrf @method('DELETE')
                    <x-admin.button variant="danger">Delete</x-admin.button></form>
            </div>
        </div>
    @empty
        <x-admin.card><p class="text-sm text-slate-500">No testimonials yet.</p></x-admin.card>
    @endforelse
</div>
<div class="mt-6">{{ $testimonials->links() }}</div>
@endsection
