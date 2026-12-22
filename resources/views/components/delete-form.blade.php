@props(['action', 'label' => 'Delete'])

<form method="POST" action="{{ $action }}" class="inline" onsubmit="return confirm('Delete this record?')">
    @csrf
    @method('DELETE')
    <button class="cursor-pointer text-sm font-semibold text-red-600 hover:text-red-800 hover:underline" type="submit">{{ $label }}</button>
</form>
