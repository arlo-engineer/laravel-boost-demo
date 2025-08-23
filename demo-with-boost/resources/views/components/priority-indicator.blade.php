@props(['priority'])

@php
$config = match($priority) {
    'low' => ['icon' => '↓', 'class' => 'text-green-600', 'label' => '低'],
    'medium' => ['icon' => '→', 'class' => 'text-yellow-600', 'label' => '中'],
    'high' => ['icon' => '↑', 'class' => 'text-orange-600', 'label' => '高'],
    'urgent' => ['icon' => '‼️', 'class' => 'text-red-600', 'label' => '緊急'],
    default => ['icon' => '?', 'class' => 'text-gray-600', 'label' => $priority]
};
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 text-sm font-medium ' . $config['class']]) }}>
    <span class="text-base">{{ $config['icon'] }}</span>
    {{ $config['label'] }}
</span>