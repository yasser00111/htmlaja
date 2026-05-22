@props(['label', 'name', 'type' => 'text', 'placeholder' => '', 'required' => false, 'prefix' => null, 'help' => null])
<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1.5">
        {{ $label }} @if($required)<span class="text-red-500">*</span>@endif
    </label>
    <div class="relative">
        @if($prefix)
        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm font-medium">{{ $prefix }}</span>
        @endif
        <input
            type="{{ $type }}"
            id="{{ $name }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            value="{{ old($name) }}"
            {{ $required ? 'required' : '' }}
            {{ $attributes->merge(['class' => 'w-full ' . ($prefix ? 'pl-12 ' : 'pl-3 ') . 'pr-3 py-2.5 border border-gray-300 dark:border-gray-600 rounded-xl text-sm bg-white dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all ' . ($errors->has($name) ? 'border-red-500 bg-red-50' : '')]) }}
        >
    </div>
    @if($help && !$errors->has($name))
    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $help }}</p>
    @endif
    @error($name)
    <p class="mt-1 text-xs text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i>{{ $message }}</p>
    @enderror
</div>
