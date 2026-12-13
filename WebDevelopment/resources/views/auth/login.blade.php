
@extends('layouts.app')

@section('title', 'Login')

@section('content')

<div class="mx-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="text-center text-2xl font-semibold text-gray-900">Login</h1>

    @if ($errors->any())
        <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ url('/login') }}" method="POST" class="mt-6 space-y-4">
        @csrf

        <x-form-input name="email" label="Email" type="email" :value="old('email')" required />
        <x-form-input name="password" label="Password" type="password" required />

        <button type="submit" class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
            Login
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Don't have an account?
        <a href="{{ url('/register') }}" class="font-medium text-blue-700 underline-offset-4 hover:text-blue-800 hover:underline">Register</a>
    </p>
</div>

@endsection