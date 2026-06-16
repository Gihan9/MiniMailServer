@props(['type' => 'gray'])

@php
$colors = [
    'gray' => 'bg-gray-200 text-gray-800',
    'green' => 'bg-green-200 text-green-800',
    'red' => 'bg-red-200 text-red-800',
    'yellow' => 'bg-yellow-200 text-yellow-800',
];
@endphp

<span class="px-2 py-1 text-xs rounded {{ $colors[$type] }}">
    {{ $slot }}
</span>