@extends('layouts.admin')
@section('title', 'Edit: '.$section->name)
@section('content')
@php($items = old('items', $section->items ?? []))
<a href="{{ route('admin.sections.index') }}" class="mb-4 inline-block text-sm text-brand-700 hover:underline">← All sections</a>
<form method="POST" action="{{ route('admin.sections.update', $section) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')
    <x-admin.card title="Content">
        <div class="space-y-5">
            @if($section->uses('eyebrow'))
                <x-admin.input name="eyebrow" label="Small label above the heading" :value="$section->eyebrow" maxlength="120" />
            @endif
            @if($section->uses('heading'))
                <x-admin.input name="heading" label="Heading" :value="$section->heading" maxlength="200" :required="$section->key === 'hero'" />
            @endif
            @if($section->uses('content'))
                <x-admin.textarea name="content" label="Text" :value="$section->content" rows="5" maxlength="5000" help="Leave a blank line between paragraphs." />
            @endif
            @if($section->uses('primary_button_label') || $section->uses('secondary_button_label'))
                <div class="grid gap-5 md:grid-cols-2">
                    <x-admin.input name="primary_button_label" label="WhatsApp button label" :value="$section->primary_button_label" maxlength="60" help="Opens WhatsApp with your booking message." />
                    <x-admin.input name="secondary_button_label" label="Call button label" :value="$section->secondary_button_label" maxlength="60" help="Calls your phone number." />
                </div>
            @endif
        </div>
    </x-admin.card>

    @if($section->uses('image'))
        <x-admin.card title="Image" description="{{ $section->key === 'hero' ? 'Shown beside the hero heading. If empty, a built-in rider illustration is used.' : 'Optional image for this section.' }}">
            <div class="space-y-5">
                <x-admin.image-input name="image" label="Image" :current="$section->image" />
                <x-admin.input name="image_alt" label="Image description (alt text, for Google and screen readers)" :value="$section->image_alt" maxlength="200" />
            </div>
        </x-admin.card>
    @endif

    @if($section->uses('items'))
        <x-admin.card title="{{ ['how_it_works' => 'Steps', 'why_choose_us' => 'Benefits', 'about' => 'Highlights'][$section->key] ?? 'Items' }}" description="Add, remove or reorder the cards shown in this section.">
            <div data-repeater class="space-y-4">
                <div data-repeater-list class="space-y-4">
                    @foreach($items as $i => $item)
                        @include('admin.sections._item', ['i' => $i, 'item' => $item])
                    @endforeach
                </div>
                <template data-repeater-template>
                    @include('admin.sections._item', ['i' => '__INDEX__', 'item' => []])
                </template>
                <x-admin.button type="button" variant="secondary" data-repeater-add>+ Add item</x-admin.button>
            </div>
        </x-admin.card>
    @endif

    <x-admin.card>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            @if(in_array($section->key, \App\Models\HomepageSection::REQUIRED, true))
                <input type="hidden" name="is_active" value="1">
                <p class="text-sm text-slate-500">This section is always shown.</p>
            @else
                <x-admin.toggle name="is_active" label="Show this section on the website" :checked="$section->is_active" />
            @endif
            <x-admin.button>Save section</x-admin.button>
        </div>
    </x-admin.card>
</form>
@endsection
