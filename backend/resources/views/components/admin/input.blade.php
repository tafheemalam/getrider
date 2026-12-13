@props(['name', 'label', 'value' => null, 'type' => 'text', 'help' => null, 'required' => false, 'maxlength' => null, 'bag' => 'default'])
@php($id = 'f_'.str_replace(['[', ']', '.'], '_', $name))
<div>
    <label for="{{ $id }}" class="mb-1 block text-sm font-medium text-slate-700">{{ $label }} @if($required)<span class="text-red-500">*</span>@endif</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
           @if($required) required @endif @if($maxlength) maxlength="{{ $maxlength }}" data-counter @endif
           {{ $attributes->merge(['class' => 'w-full rounded-lg border-slate-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500 '.($errors->getBag($bag)->has($name) ? 'border-red-400' : '')]) }}>
    @if($help)<p class="mt-1 text-xs text-slate-500">{{ $help }}</p>@endif
    @error($name, $bag)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
</div>
