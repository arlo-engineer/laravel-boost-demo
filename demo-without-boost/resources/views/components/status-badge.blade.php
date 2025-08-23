@props(['status'])

@php
$classes = match($status) {
    'pending' => 'bg-yellow-100 text-yellow-800 border-yellow-300',
    'in_progress' => 'bg-blue-100 text-blue-800 border-blue-300',
    'review' => 'bg-purple-100 text-purple-800 border-purple-300',
    'completed' => 'bg-green-100 text-green-800 border-green-300',
    default => 'bg-gray-100 text-gray-800 border-gray-300'
};

$label = match($status) {
    'pending' => '保留中',
    'in_progress' => '進行中',
    'review' => 'レビュー中',
    'completed' => '完了',
    default => $status
};
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border $classes"]) }}>
    {{ $label }}
</span>