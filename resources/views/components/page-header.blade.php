@props(['title', 'subtitle' => null, 'backUrl' => null])

<div class="mb-6 pb-4 border-b border-gray-200">
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            @if($backUrl)
                <a href="{{ $backUrl }}" class="mr-4 text-gray-400 hover:text-blue-600 transition-colors p-1 rounded-full hover:bg-blue-50">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                </a>
            @endif
            <div>
                <h1 class="text-2xl font-bold text-gray-800">{{ $title }}</h1>
                @if($subtitle)
                    <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
        
        <div>
            {{ $slot }}
        </div>
    </div>
</div>
