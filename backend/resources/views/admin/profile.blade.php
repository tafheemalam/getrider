@extends('layouts.admin')
@section('title', 'My Account')
@section('content')
<div class="grid gap-6 lg:grid-cols-2">
    <x-admin.card title="Profile" description="Your name and login email.">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
            @csrf @method('PUT')
            <x-admin.input name="name" label="Name" :value="$user->name" required />
            <x-admin.input name="email" type="email" label="Email" :value="$user->email" required help="Password reset links are sent to this address." />
            <p class="text-xs text-slate-500">Role: {{ $user->roleLabel() }} · Last login: {{ $user->last_login_at?->diffForHumans() ?? '—' }}</p>
            <x-admin.button>Save profile</x-admin.button>
        </form>
    </x-admin.card>

    <x-admin.card title="Change password" description="At least 8 characters, including letters and numbers. Other devices will be signed out.">
        <form method="POST" action="{{ route('admin.profile.password') }}" class="space-y-4">
            @csrf @method('PUT')
            <x-admin.input name="current_password" type="password" label="Current password" required autocomplete="current-password" bag="password" />
            <x-admin.input name="password" type="password" label="New password" required autocomplete="new-password" bag="password" />
            <x-admin.input name="password_confirmation" type="password" label="Confirm new password" required autocomplete="new-password" bag="password" />
            <x-admin.button>Change password</x-admin.button>
        </form>
    </x-admin.card>
</div>
@endsection
