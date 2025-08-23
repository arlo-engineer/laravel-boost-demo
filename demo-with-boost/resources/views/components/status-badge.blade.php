@props(['status'])

@php
$classes = match($status) {
    'pending' => 'bg-yellow-100 text-yellow-800',
    'in_progress' => 'bg-blue-100 text-blue-800', 
    'review' => 'bg-purple-100 text-purple-800',
    'completed' => 'bg-green-100 text-green-800',
    default => 'bg-gray-100 text-gray-800'
};

$label = match($status) {
    'pending' => '保留中',
    'in_progress' => '進行中',
    'review' => 'レビュー中',
    'completed' => '完了',
    default => $status
};
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex px-2 py-1 text-xs font-medium rounded-full ' . $classes]) }}>
    {{ $label }}
</span>