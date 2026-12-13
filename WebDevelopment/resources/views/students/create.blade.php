
@extends('layouts.app')

@section('title', 'Add Student')

@section('content')
    <div class="mx-auto w-full max-w-3xl rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <h1 class="mb-6 text-2xl font-semibold text-gray-900">Add Student</h1>

        <form action="{{ route('students.store') }}" method="POST" class="space-y-4">
            @include('students._form')
        </form>
    </div>
@endsection