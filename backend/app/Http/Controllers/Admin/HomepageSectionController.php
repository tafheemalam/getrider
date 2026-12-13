<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HomepageSectionRequest;
use App\Models\HomepageSection;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HomepageSectionController extends Controller
{
    public function index(): View
    {
        return view('admin.sections.index', [
            'sections' => HomepageSection::orderBy('sort_order')->get(),
        ]);
    }

    public function edit(HomepageSection $section): View
    {
        return view('admin.sections.edit', [
            'section' => $section,
            'icons' => config('getrider.icons'),
        ]);
    }

    public function update(HomepageSectionRequest $request, HomepageSection $section, ImageUploader $uploader): RedirectResponse
    {
        $data = collect($request->validated())
            ->only(array_merge(HomepageSection::FIELDS[$section->key] ?? [], ['image_alt', 'is_active']))
            ->except('image')
            ->all();

        if (! $section->uses('items')) {
            unset($data['items']);
        }

        if (in_array($section->key, HomepageSection::REQUIRED, true)) {
            $data['is_active'] = true;
        }

        if ($section->uses('image')) {
            if ($request->hasFile('image')) {
                $data['image'] = $uploader->replace($request->file('image'), $section->image, 'sections');
            } elseif ($request->boolean('remove_image')) {
                $uploader->delete($section->image);
                $data['image'] = null;
            }
        }

        $section->update($data);

        return redirect()->route('admin.sections.edit', $section)
            ->with('success', "“{$section->name}” section saved. Changes are live on the website.");
    }
}
