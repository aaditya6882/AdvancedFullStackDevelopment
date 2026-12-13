
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="mx-auto w-full max-w-md rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <h1 class="text-center text-2xl font-semibold text-gray-900">Register</h1>

    @if ($errors->any())
        <div class="mt-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
            @foreach ($errors->all() as $error)
                <p class="mb-1 last:mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ url('/register') }}" method="POST" class="mt-6 space-y-4">
        @csrf

        <x-form-input name="name" label="Name" :value="old('name')" required />
        <x-form-input name="email" label="Email" type="email" :value="old('email')" required />
        <x-form-input name="password" label="Password" type="password" required />
        <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

        <button type="submit" class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">
            Register
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-600">
        Already have an account?
        <a href="{{ url('/login') }}" class="font-medium text-blue-700 underline-offset-4 hover:text-blue-800 hover:underline">Login</a>
    </p>
</div>

@endsection
