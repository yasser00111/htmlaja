@props(['title', 'value', 'icon', 'color' => 'blue', 'subtitle' => null, 'trend' => null])
@php
$colors = [
    'blue'   => 'from-blue-500 to-blue-600',
    'green'  => 'from-green-500 to-green-600',
    'yellow' => 'from-yellow-500 to-yellow-600',
    'red'    => 'from-red-500 to-red-600',
    'purple' => 'from-purple-500 to-purple-600',
    'indigo' => 'from-indigo-500 to-indigo-600',
];
$bg = $colors[$color] ?? $colors['blue'];
@endphp
<div class="bg-white dark:bg-gray-800 rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $title }}</p>
            <p class="text-3xl font-bold text-gray-900 dark:text-white mt-1">{{ $value }}</p>
            @if($subtitle)<p class="text-xs text-gray-400 dark:text-gray-500 mt-1">{{ $subtitle }}</p>@endif
            @if($trend)<p class="text-xs font-medium mt-1 {{ str_contains($trend,'+') ? 'text-green-500' : 'text-red-500' }}">{{ $trend }}</p>@endif
        </div>
        <div class="w-12 h-12 bg-gradient-to-br {{ $bg }} rounded-xl flex items-center justify-center shadow-lg">
            <i class="{{ $icon }} text-white text-lg"></i>
        </div>
    </div>
</div>
