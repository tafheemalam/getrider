@extends('layouts.admin')
@section('title', 'SEO Settings')
@section('content')
<form method="POST" action="{{ route('admin.seo.update', $page) }}" enctype="multipart/form-data" class="space-y-6">
    @csrf @method('PUT')
    <x-admin.card title="Search engines ({{ $pages[$page] }})" description="How the page appears in Google results. Write naturally for people — avoid repeating keywords.">
        <div class="space-y-5">
            <x-admin.input name="meta_title" label="Meta title" :value="$seo->meta_title" required maxlength="70" help="Ideally 50–60 characters." />
            <x-admin.textarea name="meta_description" label="Meta description" :value="$seo->meta_description" rows="3" required maxlength="170" help="Ideally 140–160 characters." />
            <x-admin.textarea name="meta_keywords" label="Meta keywords (comma separated)" :value="$seo->meta_keywords" rows="3" maxlength="500" help="Optional. Google ignores this tag, but some other engines may use it." />
            <div class="grid gap-5 md:grid-cols-2">
                <x-admin.input name="canonical_url" type="url" label="Canonical URL (optional)" :value="$seo->canonical_url" help="Leave empty to use the website address automatically." />
                <div>
                    <label for="f_robots" class="mb-1 block text-sm font-medium text-slate-700">Search engine indexing</label>
                    <select id="f_robots" name="robots" class="w-full rounded-lg border-slate-300 text-sm shadow-sm">
                        @foreach(\App\Http\Controllers\Admin\SeoController::ROBOTS as $option)
                            <option value="{{ $option }}" @selected(old('robots', $seo->robots ?? 'index, follow') === $option)>{{ $option }}{{ $option === 'index, follow' ? ' (recommended)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 p-4">
                <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Google preview</p>
                <p class="truncate text-lg text-[#1a0dab]" data-preview-text="f_meta_title">{{ $seo->meta_title }}</p>
                <p class="text-sm text-[#006621]">{{ $seo->canonical_url ?: url('/') }}</p>
                <p class="line-clamp-2 text-sm text-slate-600" data-preview-text="f_meta_description">{{ $seo->meta_description }}</p>
            </div>
        </div>
    </x-admin.card>

    <x-admin.card title="Social sharing (Open Graph)" description="Used when the website link is shared on WhatsApp, Facebook, etc. Leave empty to reuse the meta title/description.">
        <div class="space-y-5">
            <x-admin.input name="og_title" label="Share title" :value="$seo->og_title" maxlength="95" />
            <x-admin.textarea name="og_description" label="Share description" :value="$seo->og_description" rows="2" maxlength="200" />
            <x-admin.image-input name="og_image" label="Share image" :current="$seo->og_image" help="JPG or PNG, ideally 1200×630 px, up to 2 MB." />
        </div>
    </x-admin.card>

    <div class="flex justify-end"><x-admin.button>Save SEO settings</x-admin.button></div>
</form>
@endsection
