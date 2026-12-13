
@csrf

<x-form-input name="name" label="Course name" :value="$course->name ?? ''" />

<x-form-textarea name="description" label="Description" :value="$course->description ?? ''" rows="3" />

<div class="grid grid-cols-1 gap-4 md:grid-cols-3">
    <x-form-input name="duration" label="Duration (weeks)" type="number" :value="$course->duration ?? ''" min="1" max="104" />

    <x-form-input name="fee" label="Fee" type="number" :value="$course->fee ?? ''" step="0.01" min="0" max="999999.99" />

    <x-form-select name="difficulty" label="Difficulty">
            <option value="">-- Select --</option>

            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option
                    value="{{ $level }}"
                    @selected(old('difficulty', $course->difficulty ?? '') === $level)
                >
                    {{ $level }}
                </option>
            @endforeach
    </x-form-select>
</div>

<div class="flex items-center gap-2">
    <input
        type="checkbox"
        id="is_active"
        name="is_active"
        value="1"
        class="size-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
        @checked(old('is_active', $course->is_active ?? true))
    >
    <label class="text-sm font-medium text-gray-700" for="is_active">
        Currently offered (active)
    </label>
</div>

<div class="flex flex-col gap-2 sm:flex-row">
    <button type="submit" class="inline-flex min-h-11 w-full cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 font-medium text-white transition-colors hover:bg-blue-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600 sm:w-auto">
        Save
    </button>

    <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 w-full items-center justify-center rounded-md bg-gray-200 px-4 py-2 font-medium text-gray-800 transition-colors hover:bg-gray-300 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-gray-500 sm:w-auto">
        Cancel
    </a>
</div>