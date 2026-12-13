@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'id' => null,
])

<div>
    <label for="{{ $id ?? $name }}" class="mb-1.5 block text-sm font-medium text-gray-700">
        {{ $label }}
    </label>

    <input
        id="{{ $id ?? $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ old($name, $value) }}"
        {{ $attributes->merge(['class' => 'block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500/30']) }}
    >

    @error($name)
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>
