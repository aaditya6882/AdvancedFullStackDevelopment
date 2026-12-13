
@extends('layouts.app')

@section('title', $student->name)

@section('content')

<section class="mx-auto w-full max-w-4xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
    <header class="mb-6">
        <p class="text-sm font-medium text-gray-500">Student details</p>
        <h1 class="mt-1 text-2xl font-semibold text-gray-900">{{ $student->name }}</h1>
    </header>

    <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Email</dt>
            <dd class="mt-1 font-semibold text-gray-900">{{ $student->email }}</dd>
        </div>

        <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Phone</dt>
            <dd class="mt-1 font-semibold text-gray-900">{{ $student->phone }}</dd>
        </div>

        <div class="rounded-lg border border-gray-100 bg-gray-50 p-4 md:col-span-2">
            <dt class="text-sm font-medium text-gray-500">Address</dt>
            <dd class="mt-1 font-semibold text-gray-900">{{ $student->address }}</dd>
        </div>

        <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Date of birth</dt>
            <dd class="mt-1 font-semibold text-gray-900">
                {{ $student->date_of_birth->format('d M Y') }}
            </dd>
        </div>

        <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Created</dt>
            <dd class="mt-1 font-medium text-gray-900">{{ $student->created_at }}</dd>
        </div>

        <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
            <dt class="text-sm font-medium text-gray-500">Updated</dt>
            <dd class="mt-1 font-medium text-gray-900">{{ $student->updated_at }}</dd>
        </div>
    </dl>

    <div class="mt-6 flex flex-col gap-2 sm:flex-row">
        <a href="{{ route('students.edit', $student) }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
            Edit
        </a>

        <a href="{{ route('students.index') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 transition-colors hover:bg-gray-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 sm:w-auto">
            Back
        </a>
    </div>
</section>

@endsection