@extends('layouts.admin-guest')
@section('title', 'Forgot your password?')
@section('subtitle', 'Enter your admin email and we will send you a reset link.')
@section('content')
<form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4">
    @csrf
    <x-admin.input name="email" type="email" label="Email" required autofocus />
    <x-admin.button class="w-full">Email reset link</x-admin.button>
    <p class="text-center text-sm"><a href="{{ route('admin.login') }}" class="text-brand-700 hover:underline">Back to login</a></p>
</form>
@endsection
