@csrf

<div>
    <x-input-label for="title" :value="__('Course Title')" />
    <x-text-input id="title" class="block mt-1 w-full" type="text" name="title" :value="old('title', $course->title ?? '')" required autofocus />
    <x-input-error class="mt-2" :messages="$errors->get('title')" />
</div>

<div class="mt-4">
    <x-input-label for="code" :value="__('Course Code')" />
    <x-text-input id="code" class="block mt-1 w-full" type="text" name="code" :value="old('code', $course->code ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('code')" />
</div>

<div class="mt-4">
    <x-input-label for="instructor" :value="__('Instructor Name')" />
    <x-text-input id="instructor" class="block mt-1 w-full" type="text" name="instructor" :value="old('instructor', $course->instructor ?? '')" required />
    <x-input-error class="mt-2" :messages="$errors->get('instructor')" />
</div>

<div class="mt-4">
    <x-input-label for="credits" :value="__('Credit Hours')" />
    <x-text-input id="credits" class="block mt-1 w-full" type="number" name="credits" :value="old('credits', $course->credits ?? '')" required min="1" />
    <x-input-error class="mt-2" :messages="$errors->get('credits')" />
</div>

<div class="mt-4">
    <x-input-label for="description" :value="__('Description (Optional)')" />
    <textarea id="description" name="description" class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full">{{ old('description', $course->description ?? '') }}</textarea>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>

<div class="flex items-center justify-end mt-4">
    <x-primary-button>
        {{ $buttonText ?? 'Save Course' }}
    </x-primary-button>
</div>