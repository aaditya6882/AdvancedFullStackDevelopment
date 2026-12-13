
@extends('layouts.app')

@section('title', $course->name)

@section('content')
    <section class="mx-auto w-full max-w-4xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <header class="mb-6">
            <p class="text-sm font-medium text-gray-500">Course details</p>
            <h1 class="mt-1 text-2xl font-semibold text-gray-900">{{ $course->name }}</h1>
        </header>

        <dl class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4 md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 text-gray-900">{{ $course->description }}</dd>
            </div>

            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
            </div>

            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
            </div>

            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Difficulty</dt>
                <dd class="mt-1 font-semibold text-gray-900">{{ $course->difficulty }}</dd>
            </div>

            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1">
                    <span class="inline-flex rounded-full px-2.5 py-1 text-sm font-medium {{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </div>

            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Created</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $course->created_at }}</dd>
            </div>

            <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                <dt class="text-sm font-medium text-gray-500">Updated</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $course->updated_at }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-col gap-2 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
                Edit
            </a>

            <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 transition-colors hover:bg-gray-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 sm:w-auto">
                Back
            </a>
        </div>
    </section>
@endsection