<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SeoSetting;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoController extends Controller
{
    public const ROBOTS = ['index, follow', 'noindex, follow', 'index, nofollow', 'noindex, nofollow'];

    public function edit(string $page = 'home'): View
    {
        abort_unless(array_key_exists($page, SeoSetting::PAGES), 404);

        return view('admin.seo.edit', [
            'page' => $page,
            'pages' => SeoSetting::PAGES,
            'seo' => SeoSetting::forPage($page),
        ]);
    }

    public function update(Request $request, ImageUploader $uploader, string $page = 'home'): RedirectResponse
    {
        abort_unless(array_key_exists($page, SeoSetting::PAGES), 404);

        $data = $request->validate([
            'meta_title' => ['required', 'string', 'max:70'],
            'meta_description' => ['required', 'string', 'max:170'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'og_title' => ['nullable', 'string', 'max:95'],
            'og_description' => ['nullable', 'string', 'max:200'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.config('getrider.uploads.image_max_kb')],
            'remove_og_image' => ['nullable', 'boolean'],
            'canonical_url' => ['nullable', 'url:https,http', 'max:255'],
            'robots' => ['required', \Illuminate\Validation\Rule::in(self::ROBOTS)],
        ]);

        $seo = SeoSetting::forPage($page);
        unset($data['og_image'], $data['remove_og_image']);

        if ($request->hasFile('og_image')) {
            // Social networks prefer JPG/PNG, so OG images keep their format (no WebP re-encode).
            $data['og_image'] = $uploader->replace($request->file('og_image'), $seo->og_image, 'seo', optimize: false);
        } elseif ($request->boolean('remove_og_image')) {
            $uploader->delete($seo->og_image);
            $data['og_image'] = null;
        }

        $seo->fill($data)->save();

        return back()->with('success', 'SEO settings saved.');
    }
}
