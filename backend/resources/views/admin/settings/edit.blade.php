@extends('layouts.admin')
@section('title', $definition['title'])
@section('content')
<form method="POST" action="{{ route('admin.settings.update', $group) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <x-admin.card>
        <div class="grid gap-5 md:grid-cols-2">
            @foreach($definition['fields'] as $key => $field)
                @php($value = $values[$key] ?? null)
                @switch($field['type'])
                    @case('text')
                        <div class="md:col-span-2"><x-admin.textarea :name="$key" :label="$field['label']" :value="$value" rows="3" /></div>
                        @break
                    @case('boolean')
                        <div class="md:col-span-2"><x-admin.toggle :name="$key" :label="$field['label']" :checked="filter_var($value, FILTER_VALIDATE_BOOLEAN)" /></div>
                        @break
                    @case('image')
                        <div class="md:col-span-2"><x-admin.image-input :name="$key" :label="$field['label']" :current="$value" /></div>
                        @break
                    @case('favicon')
                        <div class="md:col-span-2"><x-admin.image-input :name="$key" :label="$field['label']" :current="$value" accept="image/png,image/x-icon,.ico" help="Square PNG (at least 48×48) or ICO, up to 512 KB." /></div>
                        @break
                    @default
                        <div class="{{ $field['type'] === 'url' && $key === 'maps_embed_url' ? 'md:col-span-2' : '' }}">
                            <x-admin.input :name="$key" :label="$field['label']" :value="$value" :type="['email' => 'email', 'url' => 'url', 'tel' => 'tel'][$field['type']] ?? 'text'" :required="str_contains(is_array($field['rules']) ? implode('|', $field['rules']) : $field['rules'], 'required|')" />
                        </div>
                @endswitch
            @endforeach
        </div>

        @if($group === 'config')
            <div class="mt-6 rounded-lg bg-slate-50 p-4 text-xs text-slate-600">
                <p><strong>Email delivery</strong> (SMTP server, username, password) is configured securely in the server's <code>.env</code> file — see the README. Use the toggle above to choose whether new inquiries are emailed to you.</p>
                @if(!empty($values['maps_embed_url']))
                    <p class="mt-3 font-semibold">Map preview</p>
                    <iframe src="{{ $values['maps_embed_url'] }}" class="mt-2 h-48 w-full rounded-lg border-0" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map preview"></iframe>
                @endif
            </div>
        @endif

        <div class="mt-6 flex justify-end"><x-admin.button>Save changes</x-admin.button></div>
    </x-admin.card>
</form>
@endsection
