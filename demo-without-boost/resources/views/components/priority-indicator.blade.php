@props(['priority'])

@php
$icon = match($priority) {
    'low' => 'chevron-down',
    'medium' => 'minus',
    'high' => 'chevron-up',
    'urgent' => 'exclamation',
    default => 'minus'
};

$classes = match($priority) {
    'low' => 'text-green-500',
    'medium' => 'text-yellow-500',
    'high' => 'text-orange-500',
    'urgent' => 'text-red-500',
    default => 'text-gray-500'
};

$label = match($priority) {
    'low' => '低',
    'medium' => '中',
    'high' => '高',
    'urgent' => '緊急',
    default => $priority
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center space-x-1"]) }}>
    <svg class="w-4 h-4 {{ $classes }}" fill="currentColor" viewBox="0 0 20 20">
        @if($icon === 'chevron-down')
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        @elseif($icon === 'minus')
            <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd" />
        @elseif($icon === 'chevron-up')
            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd" />
        @elseif($icon === 'exclamation')
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
        @endif
    </svg>
    <span class="{{ $classes }} text-sm font-medium">{{ $label }}</span>
</span>