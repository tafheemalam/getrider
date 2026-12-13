<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Generic editor for the setting groups defined in config/getrider.php
 * (general, social, footer, config).
 */
class SettingsController extends Controller
{
    public function edit(string $group): View
    {
        $definition = $this->group($group);

        return view('admin.settings.edit', [
            'group' => $group,
            'definition' => $definition,
            'values' => SiteSetting::allValues(),
        ]);
    }

    public function update(Request $request, string $group, ImageUploader $uploader): RedirectResponse
    {
        $definition = $this->group($group);
        $fields = $definition['fields'];

        $rules = [];
        foreach ($fields as $key => $field) {
            $rules[$key] = match ($field['type']) {
                'image' => ['nullable', 'image', 'mimes:'.config('getrider.uploads.image_mimes'), 'max:'.config('getrider.uploads.image_max_kb')],
                'favicon' => ['nullable', 'file', 'mimes:'.config('getrider.uploads.favicon_mimes'), 'max:'.config('getrider.uploads.favicon_max_kb')],
                default => $field['rules'],
            };
        }

        // Unchecked checkboxes are not submitted: treat them as "off".
        foreach ($fields as $key => $field) {
            if ($field['type'] === 'boolean') {
                $request->merge([$key => $request->boolean($key) ? 1 : 0]);
            }
        }

        $validated = $request->validate($rules, [], collect($fields)->map(fn ($f) => strtolower(strtok($f['label'], '(')))->all());
        $current = SiteSetting::allValues();

        foreach ($fields as $key => $field) {
            $value = $validated[$key] ?? null;

            if (in_array($field['type'], ['image', 'favicon'], true)) {
                if ($request->hasFile($key)) {
                    // Favicons keep their original format (ICO/PNG); logos are optimised.
                    $value = $uploader->replace($request->file($key), $current[$key] ?? null, 'branding', $field['type'] === 'image');
                } elseif ($request->boolean("remove_{$key}")) {
                    $uploader->delete($current[$key] ?? null);
                    $value = null;
                } else {
                    continue; // keep the existing file
                }
            }

            if ($field['type'] === 'boolean') {
                $value = $value ? '1' : '0';
            }

            SiteSetting::put($key, $value, $group, $field['type']);
        }

        return back()->with('success', $definition['title'].' saved. Changes are live on the website.');
    }

    private function group(string $group): array
    {
        $definition = config("getrider.settings.{$group}");
        abort_unless($definition, 404);

        return $definition;
    }
}
