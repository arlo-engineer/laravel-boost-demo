@props(['task'])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow-sm border border-gray-200 p-4 hover:shadow-md transition-shadow duration-200']) }}>
    <div class="flex items-start justify-between mb-3">
        <div class="flex-1">
            <h3 class="text-lg font-medium text-gray-900 mb-1">
                <a href="{{ route('tasks.show', $task) }}" class="hover:text-blue-600 transition-colors">
                    {{ $task->title }}
                </a>
            </h3>
            @if($task->description)
                <p class="text-gray-600 text-sm line-clamp-2">{{ $task->description }}</p>
            @endif
        </div>
        
        <div class="flex flex-col items-end gap-2 ml-4">
            <x-status-badge :status="$task->status" />
            <x-priority-indicator :priority="$task->priority" />
        </div>
    </div>

    <div class="flex items-center justify-between text-sm text-gray-500 pt-3 border-t border-gray-100">
        <div class="flex items-center gap-4">
            @if($task->assignedTo)
                <span>担当: <span class="font-medium">{{ $task->assignedTo->name }}</span></span>
            @endif
            <span>チーム: <span class="font-medium">{{ $task->team->name }}</span></span>
        </div>
        
        <div class="flex items-center gap-2">
            @if($task->due_date)
                <span class="{{ $task->due_date < now() && $task->status !== 'completed' ? 'text-red-600 font-medium' : '' }}">
                    期限: {{ $task->due_date->format('m/d') }}
                </span>
            @endif
            <span>{{ $task->created_at->diffForHumans() }}</span>
        </div>
    </div>
</div>