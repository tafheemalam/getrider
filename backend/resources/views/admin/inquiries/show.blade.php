@extends('layouts.admin')
@section('title', 'Inquiry from '.$inquiry->name)
@section('content')
<a href="{{ route('admin.inquiries.index') }}" class="mb-4 inline-block text-sm text-brand-700 hover:underline">← All inquiries</a>
<div class="grid gap-6 lg:grid-cols-3">
    <x-admin.card class="lg:col-span-2" title="{{ $inquiry->subject }}">
        <dl class="mb-5 grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-slate-500">Name</dt><dd class="font-medium">{{ $inquiry->name }}</dd></div>
            <div><dt class="text-slate-500">Phone</dt><dd class="font-medium">{{ $inquiry->phone }}</dd></div>
            <div><dt class="text-slate-500">Email</dt><dd class="font-medium">@if($inquiry->email)<a class="text-brand-700 hover:underline" href="mailto:{{ $inquiry->email }}">{{ $inquiry->email }}</a>@else — @endif</dd></div>
            <div><dt class="text-slate-500">Received</dt><dd class="font-medium">{{ $inquiry->created_at->format('d M Y, h:i A') }}</dd></div>
        </dl>
        <div class="whitespace-pre-line rounded-xl bg-slate-50 p-4 text-sm leading-relaxed text-slate-800">{{ $inquiry->message }}</div>
        <div class="mt-5 flex flex-wrap gap-2">
            <x-admin.button variant="accent" :href="'https://wa.me/'.$inquiry->whatsappNumber()" target="_blank" rel="noopener">Reply on WhatsApp</x-admin.button>
            <x-admin.button variant="secondary" :href="'tel:'.\App\Support\Phone::e164($inquiry->phone)">Call customer</x-admin.button>
            @if($inquiry->email)<x-admin.button variant="secondary" :href="'mailto:'.$inquiry->email.'?subject='.rawurlencode('Re: '.$inquiry->subject)">Reply by email</x-admin.button>@endif
        </div>
    </x-admin.card>

    <div class="space-y-6">
        <x-admin.card title="Status">
            <form method="POST" action="{{ route('admin.inquiries.update', $inquiry) }}" class="space-y-4">
                @csrf @method('PUT')
                <div class="space-y-2">
                    @foreach($statuses as $key => $label)
                        <label class="flex items-center gap-2 text-sm"><input type="radio" name="status" value="{{ $key }}" @checked(old('status', $inquiry->status) === $key) class="text-brand-600 focus:ring-brand-500"> {{ $label }}</label>
                    @endforeach
                </div>
                <x-admin.textarea name="admin_notes" label="Internal notes" :value="$inquiry->admin_notes" rows="4" maxlength="3000" />
                <x-admin.button class="w-full">Save</x-admin.button>
                @if($inquiry->status_changed_at)<p class="text-xs text-slate-500">Status last changed {{ $inquiry->status_changed_at->diffForHumans() }}.</p>@endif
            </form>
        </x-admin.card>
        <x-admin.card>
            <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" data-confirm="Delete this inquiry permanently?">
                @csrf @method('DELETE')
                <x-admin.button variant="danger" class="w-full">Delete inquiry</x-admin.button>
            </form>
        </x-admin.card>
    </div>
</div>
@endsection
