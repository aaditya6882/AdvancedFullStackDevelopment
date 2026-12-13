
@csrf

<x-form-input name="name" label="Full name" :value="$student->name ?? ''" />

<x-form-input name="email" label="Email" type="email" :value="$student->email ?? ''" />

<x-form-input name="phone" label="Phone" :value="$student->phone ?? ''" />

<x-form-textarea name="address" label="Address" :value="$student->address ?? ''" rows="2" />

<x-form-input
    name="date_of_birth"
    label="Date of birth"
    type="date"
    :value="isset($student) && $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : ''"
/>

<div class="flex flex-col gap-2 sm:flex-row">
    <button type="submit" class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
        Save
    </button>

    <a href="{{ route('students.index') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 transition-colors hover:bg-gray-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 sm:w-auto">
        Cancel
    </a>
</div>