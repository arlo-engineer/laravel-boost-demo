@props(['type' => 'info'])

@php
$config = match($type) {
    'success' => [
        'bg' => 'bg-green-50',
        'border' => 'border-green-200',
        'text' => 'text-green-800',
        'icon' => '✓'
    ],
    'error' => [
        'bg' => 'bg-red-50', 
        'border' => 'border-red-200',
        'text' => 'text-red-800',
        'icon' => '✕'
    ],
    'warning' => [
        'bg' => 'bg-yellow-50',
        'border' => 'border-yellow-200', 
        'text' => 'text-yellow-800',
        'icon' => '⚠'
    ],
    default => [
        'bg' => 'bg-blue-50',
        'border' => 'border-blue-200',
        'text' => 'text-blue-800', 
        'icon' => 'ℹ'
    ]
};
@endphp

<div {{ $attributes->merge(['class' => 'rounded-md p-4 border ' . $config['bg'] . ' ' . $config['border']]) }}>
    <div class="flex items-center">
        <div class="flex-shrink-0">
            <span class="text-lg {{ $config['text'] }}">{{ $config['icon'] }}</span>
        </div>
        <div class="ml-3">
            <div class="text-sm font-medium {{ $config['text'] }}">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>