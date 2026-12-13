@props(['name', 'label', 'current' => null, 'help' => null, 'accept' => 'image/jpeg,image/png,image/webp', 'removeName' => null])
@php($id = 'f_'.$name)
<div>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        <div class="flex h-28 w-40 shrink-0 items-center justify-center overflow-hidden rounded-lg border border-dashed border-slate-300 bg-slate-50">
            <img data-preview-for="{{ $id }}" src="{{ $current ? \App\Support\Media::url($current) : '' }}" alt="" class="{{ $current ? '' : 'hidden' }} max-h-full max-w-full object-contain">
            @unless($current)<span data-placeholder-for="{{ $id }}" class="text-xs text-slate-400">No image</span>@endunless
        </div>
        <div class="flex-1 space-y-2">
            <input id="{{ $id }}" type="file" name="{{ $name }}" accept="{{ $accept }}" data-image-input
                   class="block w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-brand-700 hover:file:bg-brand-100">
            <p class="text-xs text-slate-500">{{ $help ?? 'JPG, PNG or WebP, up to '.(config('getrider.uploads.image_max_kb') / 1024).' MB. Large images are resized and optimised automatically.' }}</p>
            @if($current)
                <label class="inline-flex items-center gap-2 text-sm text-red-600">
                    <input type="checkbox" name="{{ $removeName ?? 'remove_'.$name }}" value="1" class="rounded border-slate-300 text-red-600 focus:ring-red-500"> Remove current image
                </label>
            @endif
            @error($name)<p class="text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
    </div>
</div>
