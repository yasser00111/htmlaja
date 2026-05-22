@props(['title', 'subtitle' => null, 'breadcrumbs' => []])
<div class="mb-6">
    @if(count($breadcrumbs))
    <nav class="flex mb-3" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm text-gray-500 dark:text-gray-400">
            @foreach($breadcrumbs as $crumb)
            <li class="flex items-center">
                @if(!$loop->last)
                    <a href="{{ $crumb['url'] }}" class="hover:text-primary-600 dark:hover:text-primary-400 transition-colors">{{ $crumb['label'] }}</a>
                    <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                @else
                    <span class="text-gray-700 dark:text-gray-300 font-medium">{{ $crumb['label'] }}</span>
                @endif
            </li>
            @endforeach
        </ol>
    </nav>
    @endif
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $title }}</h2>
    @if($subtitle)<p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $subtitle }}</p>@endif
</div>
