@props(['name', 'label', 'type' => 'text', 'value' => null, 'wrapper' => ''])

<div class="{{ $wrapper }}">
    <label class="mb-1.5 block text-sm font-medium text-gray-700" for="{{ $name }}">{{ $label }}</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" @if ($errors->has($name)) aria-invalid="true" aria-describedby="{{ $name }}-error" @endif {{ $attributes }}>
    @error($name)
        <span class="mt-1 block text-sm text-red-600" id="{{ $name }}-error">{{ $message }}</span>
    @enderror
</div>
