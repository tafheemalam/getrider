@extends('layouts.admin-guest')
@section('title', 'Admin login')
@section('subtitle', 'Sign in to manage your website.')
@section('content')
<form method="POST" action="{{ route('admin.login.store') }}" class="space-y-4">
    @csrf
    <x-admin.input name="email" type="email" label="Email" required autofocus autocomplete="username" />
    <x-admin.input name="password" type="password" label="Password" required autocomplete="current-password" />
    <div class="flex items-center justify-between text-sm">
        <label class="inline-flex items-center gap-2"><input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500"> Remember me</label>
        <a href="{{ route('admin.password.request') }}" class="font-medium text-brand-700 hover:underline">Forgot password?</a>
    </div>
    <x-admin.button class="w-full">Log in</x-admin.button>
</form>
@endsection
