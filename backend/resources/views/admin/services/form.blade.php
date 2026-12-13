@extends('layouts.admin')
@section('title', $service->exists ? 'Edit service' : 'Add service')
@section('content')
<a href="{{ route('admin.services.index') }}" class="mb-4 inline-block text-sm text-brand-700 hover:underline">← All services</a>
<form method="POST" enctype="multipart/form-data"
      action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" class="space-y-6">
    @csrf
    @if($service->exists) @method('PUT') @endif

    <x-admin.card title="Service details">
        <div class="grid gap-5 md:grid-cols-2">
            <div class="md:col-span-2"><x-admin.input name="title" label="Title" :value="$service->title" required maxlength="120" /></div>
            <div class="md:col-span-2"><x-admin.textarea name="short_description" label="Short description (shown on the card)" :value="$service->short_description" rows="2" required maxlength="300" /></div>
            <div class="md:col-span-2"><x-admin.textarea name="description" label="Full description (shown in “Learn more”)" :value="$service->description" rows="4" maxlength="3000" /></div>
            <div class="md:col-span-2"><x-admin.textarea name="features_text" label="Key points (one per line)" :value="implode(PHP_EOL, $service->features ?? [])" rows="4" help="e.g. Restaurant orders ⏎ Homemade food" /></div>
            <x-admin.icon-select name="icon" :value="$service->icon" :icons="$icons" />
            <x-admin.input name="sort_order" type="number" label="Display order" :value="$service->sort_order" min="0" max="9999" help="Lower numbers appear first." />
        </div>
    </x-admin.card>

    <x-admin.card title="Image" description="Optional. If no image is uploaded, the icon is shown on the card.">
        <div class="space-y-5">
            <x-admin.image-input name="image" label="Service image" :current="$service->image" />
            <x-admin.input name="image_alt" label="Image description (alt text)" :value="$service->image_alt" maxlength="200" />
        </div>
    </x-admin.card>

    <x-admin.card title="Booking button">
        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.input name="button_label" label="Button label" :value="$service->button_label" maxlength="40" help="Leave empty to hide the booking button on this card." />
            <div class="md:col-span-2"><x-admin.textarea name="whatsapp_message" label="WhatsApp message for this service" :value="$service->whatsapp_message" rows="2" maxlength="500" help="Leave empty to use the default booking message." /></div>
        </div>
    </x-admin.card>

    <x-admin.card>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-admin.toggle name="is_active" label="Show on website" :checked="$service->is_active" />
            <x-admin.button>{{ $service->exists ? 'Save changes' : 'Add service' }}</x-admin.button>
        </div>
    </x-admin.card>
</form>
@endsection
