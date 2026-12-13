<div data-repeater-item class="rounded-xl border border-slate-200 bg-slate-50 p-4">
    <div class="mb-3 flex items-center justify-between">
        <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">Item</span>
        <div class="flex gap-1">
            <button type="button" data-repeater-up class="rounded p-1 text-slate-500 hover:bg-white" title="Move up" aria-label="Move up">↑</button>
            <button type="button" data-repeater-down class="rounded p-1 text-slate-500 hover:bg-white" title="Move down" aria-label="Move down">↓</button>
            <button type="button" data-repeater-remove class="rounded p-1 text-red-600 hover:bg-white" title="Remove" aria-label="Remove">✕</button>
        </div>
    </div>
    <div class="grid gap-3 md:grid-cols-3">
        <div>
            <label class="mb-1 block text-xs font-medium text-slate-600">Icon</label>
            <select name="items[{{ $i }}][icon]" class="w-full rounded-lg border-slate-300 text-sm">
                <option value="">— None —</option>
                @foreach(config('getrider.icons') as $key => $iconLabel)
                    <option value="{{ $key }}" @selected(($item['icon'] ?? null) === $key)>{{ $iconLabel }}</option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="mb-1 block text-xs font-medium text-slate-600">Title</label>
            <input name="items[{{ $i }}][title]" value="{{ $item['title'] ?? '' }}" maxlength="120" class="w-full rounded-lg border-slate-300 text-sm">
        </div>
        <div class="md:col-span-3">
            <label class="mb-1 block text-xs font-medium text-slate-600">Description</label>
            <textarea name="items[{{ $i }}][description]" rows="2" maxlength="500" class="w-full rounded-lg border-slate-300 text-sm">{{ $item['description'] ?? '' }}</textarea>
        </div>
    </div>
</div>
