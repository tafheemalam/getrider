@extends('layouts.admin-guest')
@section('title', 'Choose a new password')
@section('subtitle', 'At least 8 characters, including letters and numbers.')
@section('content')
<form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">
    <x-admin.input name="email" type="email" label="Email" :value="$email" required />
    <x-admin.input name="password" type="password" label="New password" required autocomplete="new-password" />
    <x-admin.input name="password_confirmation" type="password" label="Confirm new password" required autocomplete="new-password" />
    <x-admin.button class="w-full">Reset password</x-admin.button>
</form>
@endsection
