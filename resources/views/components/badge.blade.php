@props(['type' => 'gray', 'text'])

@php
    $colorClass = 'bg-gray-100 text-gray-800';
    
    switch ($type) {
        case 'success':
            $colorClass = 'bg-emerald-100 text-emerald-800';
            break;
        case 'warning':
            $colorClass = 'bg-yellow-100 text-yellow-800';
            break;
        case 'danger':
            $colorClass = 'bg-red-100 text-red-800';
            break;
        case 'info':
            $colorClass = 'bg-blue-100 text-blue-800';
            break;
        case 'gray':
        default:
            $colorClass = 'bg-gray-100 text-gray-800';
            break;
    }
@endphp

<span class="px-2.5 py-1 inline-flex text-xs leading-5 font-bold rounded-full {{ $colorClass }}">
    {{ $text }}
</span>
