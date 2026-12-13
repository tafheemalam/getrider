@props(['name', 'label' => 'Icon', 'value' => null, 'icons' => []])
@php($id = 'f_'.str_replace(['[', ']', '.'], '_', $name))
<div>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }}</label>
    <select id="{{ $id }}" name="{{ $name }}" {{ $attributes->merge(['class' => 'w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500']) }}>
        <option value="">— None —</option>
        @foreach($icons as $key => $iconLabel)
            <option value="{{ $key }}" @selected(old($name, $value) === $key)>{{ $iconLabel }}</option>
        @endforeach
    </select>
</div>
