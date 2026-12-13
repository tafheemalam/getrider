@props(['name', 'label', 'value' => null, 'rows' => 4, 'help' => null, 'required' => false, 'maxlength' => null])
@php($id = 'f_'.str_replace(['[', ']', '.'], '_', $name))
<div>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }} @if($required)<span class="text-red-500">*</span>@endif</label>
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" @if($required) required @endif
              @if($maxlength) maxlength="{{ $maxlength }}" data-counter @endif
              {{ $attributes->merge(['class' => 'w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500']) }}>{{ old($name, $value) }}</textarea>
    @if($help)<p class="mt-1 text-xs text-slate-500">{{ $help }}</p>@endif
    @error($name)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
