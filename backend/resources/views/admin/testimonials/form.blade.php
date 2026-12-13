@extends('layouts.admin')
@section('title', $testimonial->exists ? 'Edit testimonial' : 'Add testimonial')
@section('content')
<a href="{{ route('admin.testimonials.index') }}" class="mb-4 inline-block text-sm text-brand-700 hover:underline">← All testimonials</a>
<form method="POST" enctype="multipart/form-data"
      action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" class="space-y-6">
    @csrf
    @if($testimonial->exists) @method('PUT') @endif
    <x-admin.card>
        <div class="grid gap-5 md:grid-cols-2">
            <x-admin.input name="name" label="Customer name" :value="$testimonial->name" required maxlength="100" />
            <x-admin.input name="designation" label="Description (e.g. Home chef, Clifton)" :value="$testimonial->designation" maxlength="120" />
            <div class="md:col-span-2"><x-admin.textarea name="message" label="Testimonial" :value="$testimonial->message" rows="4" required maxlength="1000" /></div>
            <div>
                <label for="f_rating" class="mb-1 block text-sm font-medium text-slate-700">Rating</label>
                <select id="f_rating" name="rating" class="w-full rounded-lg border-slate-300 text-sm shadow-sm">
                    <option value="">No rating</option>
                    @foreach([5,4,3,2,1] as $r)<option value="{{ $r }}" @selected((int) old('rating', $testimonial->rating) === $r)>{{ str_repeat('★', $r) }} ({{ $r }})</option>@endforeach
                </select>
            </div>
            <x-admin.input name="sort_order" type="number" label="Display order" :value="$testimonial->sort_order ?? 0" min="0" max="9999" />
            <div class="md:col-span-2"><x-admin.image-input name="photo" label="Photo (optional)" :current="$testimonial->photo" /></div>
        </div>
    </x-admin.card>
    <x-admin.card>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <x-admin.toggle name="is_active" label="Show on website" :checked="$testimonial->is_active" />
            <x-admin.button>{{ $testimonial->exists ? 'Save changes' : 'Add testimonial' }}</x-admin.button>
        </div>
    </x-admin.card>
</form>
@endsection
