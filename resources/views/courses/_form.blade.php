<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <x-form-input name="name" label="Course name" :value="$course->name" maxlength="255" required wrapper="sm:col-span-2" />
    <x-form-textarea name="description" label="Description" :value="$course->description" rows="4" maxlength="2000" wrapper="sm:col-span-2" />
    <x-form-input name="duration" label="Duration in weeks" type="number" :value="$course->duration" min="1" max="65535" step="1" required />
    <x-form-input name="fee" label="Fee" type="number" :value="$course->fee" min="0" max="99999999.99" step="0.01" inputmode="decimal" required />
    <div>
        <label class="mb-1.5 block text-sm font-medium text-gray-700" for="difficulty">Difficulty</label>
        <select class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 shadow-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200" id="difficulty" name="difficulty" required @if ($errors->has('difficulty')) aria-invalid="true" aria-describedby="difficulty-error" @endif>
            <option value="">Choose a level</option>
            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty')<span class="mt-1 block text-sm text-red-600" id="difficulty-error">{{ $message }}</span>@enderror
    </div>
    <div>
        <input type="hidden" name="is_active" value="0">
        <label class="flex min-h-10 cursor-pointer items-start gap-2 rounded-md border border-gray-200 bg-gray-50 p-3 text-sm text-gray-700" for="is_active"><input class="mt-0.5 h-4 w-4 accent-blue-600" id="is_active" name="is_active" type="checkbox" value="1" @checked(old('is_active', $course->is_active))> <span><strong class="block font-semibold">Course is active</strong><small class="mt-0.5 block text-gray-500">Active courses are currently offered.</small></span></label>
        @error('is_active')<span class="mt-1 block text-sm text-red-600">{{ $message }}</span>@enderror
    </div>
</div>
