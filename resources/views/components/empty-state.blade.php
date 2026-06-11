@props(['icon' => null, 'title', 'message', 'actionUrl' => null, 'actionLabel' => null])

<div class="bg-white rounded-lg border border-gray-200 border-dashed p-12 text-center my-6">
    <div class="mx-auto w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mb-4 text-gray-400">
        @if($icon)
            {!! $icon !!}
        @else
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
        @endif
    </div>
    <h3 class="text-xl font-bold text-gray-800 mb-2">{{ $title }}</h3>
    <p class="text-gray-500 max-w-md mx-auto mb-6">{{ $message }}</p>
    
    @if($actionUrl && $actionLabel)
        <a href="{{ $actionUrl }}" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 transition-colors">
            {{ $actionLabel }}
        </a>
    @endif
</div>
