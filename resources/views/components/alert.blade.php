@props(['type' => 'info', 'message'])

@php
    $colorClass = match($type) {
        'success' => 'bg-green-100 border-green-500 text-green-700',
        'error' => 'bg-red-100 border-red-500 text-red-700',
        'warning' => 'bg-yellow-100 border-yellow-500 text-yellow-700',
        default => 'bg-blue-100 border-blue-500 text-blue-700',
    };
@endphp

<div x-data="{ show: true }" x-show="show" class="border-l-4 p-4 mb-6 rounded shadow-sm {{ $colorClass }} flex justify-between items-center" role="alert">
    <p>{{ $message }}</p>
    <button @click="show = false" class="text-current opacity-75 hover:opacity-100 focus:outline-none">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
        </svg>
    </button>
</div>
